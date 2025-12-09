import {Component, OnInit, signal, WritableSignal} from '@angular/core';
import {FormControl, FormGroup, FormsModule, ReactiveFormsModule} from "@angular/forms";
import {MatFormField, MatLabel, MatSuffix} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {formatDate, NgIf} from "@angular/common";
import {ExportFacturesService} from "./services/export-factures.service";
import {MatIcon} from "@angular/material/icon";
import {AgGridAngular} from "ag-grid-angular";

import {
    ColDef, GridApi, GridOptions, GridReadyEvent,
    SizeColumnsToContentStrategy,
    SizeColumnsToFitGridStrategy,
    SizeColumnsToFitProvidedWidthStrategy,
} from "ag-grid-community";
import {localeTextFr} from "../../utils/translation/localTextFr";
import {PluralPipe} from "../../shared/custom_pipes/plural/plural.pipe";
import {SearchBarComponent} from "../../shared/components/search-bar/search-bar.component";
import {SepaService} from "./services/generation-sepa/sepa.service";
import {forkJoin} from "rxjs";


@Component({
    selector: 'app-export-factures',
    standalone: true,
    imports: [
        FormsModule,
        MatFormField,
        MatInput,
        MatLabel,
        ReactiveFormsModule,
        MatIcon,
        MatSuffix,
        NgIf,
        AgGridAngular,
        PluralPipe,
        SearchBarComponent,
    ],
    templateUrl: './export-factures.component.html',
    styleUrl: './export-factures.component.sass'
})
export class ExportFacturesComponent implements OnInit {

    constructor(private exportFacturesService: ExportFacturesService, private sepaService: SepaService) {
    }


    exportFacturesGroup: FormGroup = this.exportFacturesService.exportFacturesForm
    plateformeControl: FormControl = this.exportFacturesService.plateformeControl;
    isFirefox = false;

    loadingSearch: WritableSignal<boolean> = signal(false)
    protected readonly localeTextFr = localeTextFr;

    gridFacturesExport !: GridApi;
    selectedKeys: any[] = []


    colDefs: ColDef[] = [
        {field: "compte", headerName: 'N° Client'},
        {field: "aboId", headerName: 'N° Abo'},
        {field: "societe", headerName: 'Societe'},
        {field: "nom", headerName: 'Nom'},
        {field: "prenom", headerName: 'Prénom'},
        {field: "numFact", headerName: 'N° Facture'},
        {field: "montant", headerName: 'MontantHT/TTC'},
        {field: "dateGen", headerName: 'Génération',sortable: true,
    sort: "desc",
        // comparator pour trier correctement les dates ISO string
                comparator: (valueA: string, valueB: string) => {
                    const timeA = new Date(valueA).getTime();
                    const timeB = new Date(valueB).getTime();
                    return timeA - timeB;
                    // AG Grid gère le sens (asc/desc) tout seul
                },
                valueFormatter: this.exportFacturesService.dateFormatter},

        {field: 'montantTTC', hide: true},
        {field: 'compteBancaire', hide: true},
        {field: 'sens', hide: true},
        {field: 'codeJournal', hide: true},


    ]
    rowData: any = [];

    defaultColDef: ColDef = {
        flex: 1,
        sortable: true,
        filter: true,
        resizable: true,
    };
    autoSizeStrategy: | SizeColumnsToFitGridStrategy
        | SizeColumnsToFitProvidedWidthStrategy
        | SizeColumnsToContentStrategy = {
        type: "fitGridWidth",
    }
    paginationPageSize = 10;
    paginationPageSizeSelector = [10, 20, 50, 100];

    gridOptions: GridOptions = {
        autoSizeStrategy: this.autoSizeStrategy,
        suppressCellFocus: true,
        rowSelection: {
            mode: 'multiRow',
            checkboxes: true,
            headerCheckbox: true,
            selectAll: 'filtered',
            enableClickSelection: false,
            isRowSelectable: rowNode => {
                return true;
            }
        }
    }


    ngOnInit() {
        this.isFirefox = navigator.userAgent.toLowerCase().includes("firefox");
    }


    /**
     * Récupère les lignes sélectionnées dans la grille des factures à exporter.
     *
     * @returns {any[]} Un tableau contenant les données des lignes sélectionnées.
     */
    getSelectedRows() {
        const selectedNodes = this.gridFacturesExport.getSelectedNodes();
        return selectedNodes.map(node => node.data);
    }


    /**
     * Ouvre le sélecteur de date pour un élément d'entrée de type date.
     *
     * @param event L'événement déclenché lors de l'action utilisateur.
     * @param elementId L'identifiant de l'élément d'entrée de date à cibler.
     */
    openCalendar(event: Event, elementId: string) {
        const elem = document.getElementById(elementId) as HTMLInputElement
        elem.showPicker()
    }

    /**
     * Met à jour le texte de filtrage rapide dans la grille basée sur l'événement déclenché.
     *
     * @param {any} event - L'événement contenant le nouveau texte de filtrage à appliquer à la grille.
     * @return {void} Ne retourne aucune valeur.
     */
    onFilterTextBoxChanged(event: any) {
        this.gridFacturesExport.setGridOption('quickFilterText', event);
    }

    /**
     * Envoie le formulaire de recherche des factures, affiche un indicateur de chargement,
     * puis récupère les factures selon les champs sélectionnés via le service `exportFacturesService`.
     * Met à jour la grille avec les résultats obtenus et désactive l'indicateur de chargement à la fin.
     *
     * @remarks
     * Cette méthode est déclenchée lors de la soumission du formulaire d'export des factures.
     * Elle gère l'état de chargement pour l'interface utilisateur et traite la réponse asynchrone.
     */
    sendForm() {
        this.loadingSearch.set(true)

        this.gridFacturesExport.setGridOption('overlayLoadingTemplate', 'En cours de chargement..')
        this.gridFacturesExport.setGridOption('loading', true)
        this.exportFacturesService.getFacturesByFields().subscribe({
            next: (result: any) => {
                this.rowData = this.exportFacturesService.createFactureListNOT(result)
                this.gridFacturesExport.setGridOption('loading', false)
                this.loadingSearch.set(false);
            },

        })


    }

    /**
     * Méthode appelée lorsque la grille est prête.
     * Initialise l'API de la grille pour l'export des factures et ajuste automatiquement la taille des colonnes
     * pour qu'elles s'adaptent à la largeur de la grille.
     *
     * @param params - Les paramètres de l'événement GridReady, contenant l'API de la grille.
     */
    onGridReady(params: GridReadyEvent) {
        this.gridFacturesExport = params.api;
        this.gridFacturesExport.sizeColumnsToFit();
        params.api.sizeColumnsToFit();
    }

    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
    }

    /**
     * Exporte les données sélectionnées au format XML et CSV.
     *
     * Cette méthode vérifie d'abord si des lignes sont sélectionnées via `getSelectedRows()`.
     * Si au moins une ligne est sélectionnée, elle déclenche l'exportation des données
     * en appelant successivement `exportXML()` et `exportCSV()`.
     *
     * @remarks
     * - Aucune exportation n'est effectuée si aucune ligne n'est sélectionnée.
     * - Les méthodes `exportXML` et `exportCSV` doivent être définies dans la classe.
     */
    exportData() {
        if (this.getSelectedRows().length > 0) {
            this.gridFacturesExport.setGridOption('loading', true)
            this.exportXML();
            this.exportCSV();
            this.exportFacturesService.updateSepaFacture(this.getSelectedRows()).subscribe({
                next: (result: any) => {
                    this.sendForm()
                },
                error: (e) => {
                    this.gridFacturesExport.setGridOption('loading', false)
                }
            })
        }

    }

    /**
     * Exporte les factures sélectionnées au format XML SEPA.
     *
     * Cette méthode effectue les opérations suivantes :
     * - Récupère les lignes sélectionnées via `getSelectedRows`.
     * - Détermine le nom de la plateforme associée à la première facture sélectionnée.
     * - Groupe les factures par échéance à l'aide du service `exportFacturesService`.
     * - Génère le contenu XML SEPA via le service `sepaService`.
     * - Déclenche le téléchargement du fichier XML généré.
     *
     * @remarks
     * Le nom du fichier téléchargé est fixé à 'mon-fichier.xml'.
     */
    exportXML() {

        var selectedData = this.getSelectedRows();
        const plateforme = this.exportFacturesService.getPlateformeName(selectedData[0].plateforme);


        selectedData = this.exportFacturesService.groupFacturesByEcheance(selectedData);
        const xmlContent = this.sepaService.generateSepaXml(selectedData, plateforme);

        this.exportFacturesService.downloadXml(xmlContent, 'export-sepa.xml');
    }


    /**
     * Exporte les lignes sélectionnées du tableau des factures au format CSV.
     *
     * - Calcule le total des montants TTC des lignes sélectionnées.
     * - Formate la date du jour pour l'utiliser dans le contenu additionnel.
     * - Configure l'export CSV avec :
     *   - Un nom de fichier prédéfini.
     *   - Un séparateur de colonnes personnalisé.
     *   - Un mapping des en-têtes de colonnes pour l'export.
     *   - Un traitement personnalisé des cellules pour certaines colonnes (ex : formatage de la date, valeurs fixes pour certains champs).
     *   - Ajoute une ligne supplémentaire à la fin du fichier CSV avec le total et des valeurs spécifiques.
     *
     * @remarks
     * Cette méthode utilise la grille `gridFacturesExport` pour effectuer l'exportation.
     * Les colonnes exportées et leur format sont adaptés aux besoins comptables.
     */
    exportCSV() {
        const selectedData = this.getSelectedRows();
        const plateforme = selectedData[0].plateforme;

        const total = selectedData.reduce((sum, row) => sum + (row.montantTTC || 0), 0);

        const today = formatDate(new Date(), 'ddMMYY', 'fr-FR');

        this.gridFacturesExport.exportDataAsCsv({
            onlySelected: true,
            fileName: 'export_sage.csv',
            columnSeparator: ';',
            columnKeys: ['dateGen', 'compteBancaire', 'compte', 'numFact', 'montantTTC', 'codeJournal', 'sens'],
            suppressQuotes: true,
            processHeaderCallback: (params: any) => {
                const headerMapping: { [key: string]: string } = {
                    'dateGen': 'Date',
                    "compteBancaire": 'Compte Général',
                    'compte': 'Tiers',
                    'numFact': 'Libellé',
                    'montantTTC': 'Montant TTC',
                    'codeJournal': 'Code Journal',
                    'sens': 'Sens'
                }
                return headerMapping[params.column.getColId()] || params.column.getColId();
            },
            processCellCallback: (params) => {
                // Modifier les données en fonction de la colonne
                switch (params.column.getColId()) {
                    case 'compteBancaire':
                        return '41100000';
                    case 'compte':
                        return `${plateforme}${params.value}`;
                    case 'codeJournal':
                        return 'LCLR';
                    case 'sens':
                        return 'C';
                    case 'montantTTC':
                        // Formater le prix avec le symbole €
                        return `${params.value}`;
                    case 'dateGen':
                        return `${formatDate(params.value, 'ddMMYY', 'fr-FR')}`

                    default:
                        return params.value;
                }
            },
            appendContent: [
                [
                    {
                        data: {
                            value: `${today}`,

                        },
                    },
                    {
                        data: {
                            value: '51211000'
                        },
                    },
                    {
                        data: {
                            value: ''
                        },
                    },
                    {
                        data: {
                            value: ''
                        },
                    },
                    {
                        data: {
                            value: `${total}`
                        },
                    },
                    {
                        data: {
                            value: 'LCLR'
                        },
                    },
                    {
                        data: {
                            value: 'D'
                        },
                    }
                ],
            ]
        })
    }

    onSelectionChanged(): void {
        const selectedRows = this.gridFacturesExport.getSelectedRows();
        this.selectedKeys = selectedRows.map(row => row.id);
    }

    exportAllEtudesCSV() {
        if (this.plateformeControl.value === "not") {
            this.exportFacturesService.getAllClientsNot().subscribe((etudes: any) => {
                const headers = ['COMPTE TIER', 'ENTREPRISE', 'RESPONSABLE', 'ADRESSE', 'CP', 'VILLE', 'SIREN'];

                const rows = etudes.map((etude: any) => [
                    this.plateformeControl.value.toLocaleUpperCase() + etude.id,
                    etude.societe.toLocaleUpperCase(),
                    etude.responsable,
                    etude.adresse,
                    etude.cp,
                    etude.ville.toLocaleUpperCase(),
                    etude.siren
                ]);

                const csvContent = [headers, ...rows]
                    .map(row => row.map((cell: any) => `"${cell ?? ''}"`).join(';'))
                    .join('\n');

                const blob = new Blob(["\uFEFF" + csvContent], {type: 'text/csv;charset=utf-8;'});
                const url = window.URL.createObjectURL(blob);
                const link = document.createElement("a");
                link.href = url;
                link.setAttribute("download", `export_clients_${this.formatDateToday()}.csv`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            });
        }
    }



    exportAllFacturesAndAvoirsCSV() {
        if (this.plateformeControl.value === "not") {

            const headers = [
                'DATE', 'N PIECE', 'COMPTE GENERAL', 'TIERS',
                'LIBELLE FACTURE', 'MONTANT', 'MODE DE PAIEMENT',
                'CODE JOURNAL', 'SENS'
            ];

            const generateRows = (doc: any, isAvoir: boolean = false) => {
                const sensTTC = isAvoir ? 'C' : 'D';
                const sensTva = isAvoir ? 'D' : 'C';
                const sensHT = isAvoir ? 'D' : 'C';

                return [
                    [
                        doc.date,
                        doc.nPiece,
                        "41100000",
                        this.plateformeControl.value.toLocaleUpperCase() + doc.idClient,
                        doc.numero,
                        doc.montantTTC,
                        doc.moyenPaiement,
                        "VT",
                        sensTTC
                    ],
                    [
                        doc.date,
                        doc.nPiece,
                        "44571700",
                        "",
                        doc.numero,
                        doc.montantTva,
                        "",
                        "VT",
                        sensTva
                    ],
                    [
                        doc.date,
                        doc.nPiece,
                        "70650000",
                        "",
                        doc.numero,
                        doc.montantHT,
                        "",
                        "VT",
                        sensHT
                    ]
                ];
            };

            // Récupérer factures et avoirs en parallèle
            forkJoin({
                factures: this.exportFacturesService.getAllFacturesNot(),
                avoirs: this.exportFacturesService.getAllAvoirsNot()
            }).subscribe(({factures, avoirs}) => {
                const rows: any[] = [];

                (factures as any[]).forEach(f => rows.push(...generateRows(f)));
                (avoirs as any[]).forEach(a => rows.push(...generateRows(a, true)));

                const csvContent = [headers, ...rows]
                    .map(row => row.map((cell: any) => `${cell ?? ''}`).join(';'))
                    .join('\r\n');

                const blob = new Blob(["\uFEFF" + csvContent], {type: 'text/csv;charset=utf-8;'});
                const url = window.URL.createObjectURL(blob);
                const link = document.createElement("a");
                link.href = url;
                link.setAttribute("download", `export_sage_${this.formatDateToday()}.csv`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                this.exportFacturesService.traitementFacturesExported(factures)
                    .subscribe({
                        error: err => console.error("Erreur export factures", err)
                    });

                this.exportFacturesService.traitementAvoirsExported(avoirs)
                    .subscribe({
                        error: err => console.error("Erreur export avoirs", err)
                    });

            });
        }
    }


    formatDateToday() {
        const today = new Date();
        const day = String(today.getDate()).padStart(2, '0');
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const year = today.getFullYear();

        return `${day}.${month}.${year}`;
    }
}
