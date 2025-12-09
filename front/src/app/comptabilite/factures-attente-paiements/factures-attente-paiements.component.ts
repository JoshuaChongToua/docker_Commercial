import {Component, effect, OnInit, signal, WritableSignal} from '@angular/core';
import {AgGridAngular} from "ag-grid-angular";
import {LoaderLogoComponent} from "../../shared/components/loader-logo/loader-logo.component";
import {localeTextFr} from "../../utils/translation/localTextFr";
import {
    ColDef,
    ColGroupDef, GridApi, GridOptions, GridReadyEvent, SizeColumnsToContentStrategy,
    SizeColumnsToFitGridStrategy,
    SizeColumnsToFitProvidedWidthStrategy
} from "ag-grid-community";
import {AsyncPipe} from "@angular/common";
import {MatFormField, MatLabel} from "@angular/material/form-field";
import {MatOption} from "@angular/material/core";
import {MatSelect} from "@angular/material/select";
import {SearchBarComponent} from "../../shared/components/search-bar/search-bar.component";
import {Observable, of} from "rxjs";
import {ToolsService} from "../../shared/services/tools/tools.service";
import {FormsModule} from "@angular/forms";
import {FacturesAttentePaiementsService} from "./services/factures-attente-paiements.service";
import {CustomBtnAgGridComponent} from "../../shared/components/custom-btn-ag-grid/custom-btn-ag-grid.component";
import {FactureService} from "../recherche-facture/factures/services/facture.service";

@Component({
  selector: 'app-factures-attente-paiements',
  standalone: true,
    imports: [
        AgGridAngular,
        LoaderLogoComponent,
        AsyncPipe,
        MatFormField,
        MatLabel,
        MatOption,
        MatSelect,
        SearchBarComponent,
        FormsModule,
    ],
  templateUrl: './factures-attente-paiements.component.html',
  styleUrl: './factures-attente-paiements.component.sass'
})
export class FacturesAttentePaiementsComponent implements OnInit {

    protected readonly localeTextFr = localeTextFr;
    loading: WritableSignal<boolean> = signal(false);
    loadingAppliquer: WritableSignal<boolean> = this.factureService.loadingAppliquer
    loadingBtnExport: WritableSignal<boolean> = signal(false);
    listFactures: WritableSignal<any[]> = signal([])
    context!: any;
    selectedKeys: any[] = []
    selectedAction: { label: string; value: string } | null = null;
    rowData: any[] = [];
    constructor(private factureService: FactureService,
                private toolService: ToolsService,
                private factureAttentePaiementsService: FacturesAttentePaiementsService,
    ) {
        this.context = {
            componentParent: this
        }
        this.listFactures = factureAttentePaiementsService.listFactures;
        effect(() => {
            this.addDataToAgGrid()
        });
    }

    actionsDisponibles$: Observable<{ label: string; value: string }[]> = of([
        {label: 'Télécharger', value: 'download'},
        {label: 'Marqué comme payé', value: 'paid'},
        {label: 'Marqué comme impayé', value: 'unpaid'},
    ]);
    colDefsFactures: (ColDef | ColGroupDef)[]  = [
        {
            field: "type",
            headerName: "Type",
            lockPosition: "left",
            filter: 'agTextColumnFilter',
            maxWidth: 100,
        },
        {
            field: "societe",
            headerName: "Société",
            lockPosition: "left",
            filter: 'agTextColumnFilter',
            minWidth:60,
        },
        {
            field: "numero",
            headerName: "N° facture",
            lockPosition: "left",
            filter: 'agTextColumnFilter',
            minWidth:60,
        },
        {
            field: "commande",
            headerName: "N° Commande",
            lockPosition: "left",
            filter: 'agNumberColumnFilter',
            minWidth: 60,
            maxWidth: 140,
            cellRenderer: (params: any) => {
                const commandes = params.data.commandes;
                if (!commandes || !Array.isArray(commandes) || !commandes.length) {
                    return '';
                }
                return commandes.map(c => c.id).join(', ');
            }
        },
        {
            field: "compte",
            headerName: "N° Client",
            lockPosition: "left",
            minWidth:60,
            maxWidth:120,
            filter: 'agNumberColumnFilter',
            cellRendererSelector: params => {
                return {
                    component: CustomBtnAgGridComponent,
                    params: {
                        customAction: 'navigateToFicheClient',
                        customName: 'navigateToFicheClient',
                        customClass: 'navigateToFicheClient',
                        infoFacture: params.data
                    },
                }
            },
        },
        {
            field: "date", headerName: "Date", lockPosition: "left",
            minWidth:60,
            maxWidth:100,
            sortable: true,
            sort: "asc",
            filter: 'agDateColumnFilter',
            valueFormatter: (params: any) => this.formatageDate(params.value)
        },
        {
            field: "montant", headerName: "Montant HT/TTC", lockPosition: "left", minWidth:60,maxWidth:150,filter: 'agTextColumnFilter',
        },
        {
            field: "status", headerName: "Statut", lockPosition: "left", minWidth: 200,
            getQuickFilterText: (params) => params.data.moyen_paiement?? '',
            valueGetter: params => {
                const paye = params.data.paye ?? '';
                const etat = params.data.etat ?? '';
                let status_paiement = '';

                if (etat == 4) {
                    status_paiement = 'Annulée';
                } else if (paye == true) {
                    status_paiement = 'Payée';
                } else {
                    status_paiement = 'Impayée';
                }

                const moyen_paiement = params.data.moyen_paiement?.toUpperCase() ?? '';
                return `${status_paiement} (${moyen_paiement})`;
            },
            cellRenderer: (params: any) => {
                const status = params.data.paye ?? '';
                const etat = params.data.etat ?? '';
                const moyen_paiement = params.data.moyen_paiement?.toUpperCase() ?? '';
                let statusClass = '';
                let status_paiement ='';

                if(status == 1) {
                    status_paiement = 'Payée'
                    statusClass = 'status-success';
                }
                else{
                    status_paiement = 'Impayé'
                    statusClass = 'status-cancel';
                }
                if(etat == 4) {
                    status_paiement = 'Annulée';
                    statusClass = 'status-cancel';
                }

                return `<span class="status ${statusClass}">${status_paiement} | ${moyen_paiement.toLowerCase() }</span>`;
            }
        },
        {
            field: "actions",
            headerName: "Actions",
            lockPosition: "left",
            filter: false,
            cellRendererSelector: params => {
                return {
                    component: CustomBtnAgGridComponent,
                    params: {
                        customAction: 'options',
                        customName: 'options',
                        customClass: 'options',
                        infoFacture: params.data
                    },
                }
            },
        },
    ]

    defaultColDef: ColDef = {
        sortable: true,
        filter: true,
        resizable: true,
    }

    autoSizeStrategy: | SizeColumnsToFitGridStrategy
        | SizeColumnsToFitProvidedWidthStrategy
        | SizeColumnsToContentStrategy = {
        type: "fitGridWidth",
    }

    paginationPageSize: number = 50;
    gridComptabilite!: GridApi;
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
            },
        },
    }

    ngOnInit(): void {
        this.loading.set(true);
        this.getFactureEnAttenteDePaiements()

    }

    getFactureEnAttenteDePaiements() {
        this.factureAttentePaiementsService.getFacturesEnAttenteDePaiements().subscribe({
            next: (res: any) => {
                this.listFactures.set(res)
                this.loading.set(false);
            },
            error: (e: any) => {
                console.error(e);
                this.loading.set(false);
            }
        });
    }

    addDataToAgGrid() {
        this.rowData = []
        for (const facture of this.listFactures()) {
            let nameType = ""
            if (facture.type.toUpperCase() === "PACK") {
                nameType = "Pack Urba"
            } else if (facture.type.toUpperCase() === "ABONNEMENT") {
                nameType = "Abo"
            } else if (facture.type.toUpperCase() === "URBANISME") {
                nameType = "Urba"
            } else {
                nameType = facture.type.toUpperCase()
            }
            this.rowData.push({
                id: facture.id,
                type: nameType,
                societe: facture.etude?.societe,
                numero: facture.numero,
                commandes: facture.recapitulatifImpayes,
                compte: facture.etude?.id,
                date: facture.created_at,
                // date: this.formatageDate(facture.created_at),
                montant: facture.montantHT + '€ / ' + facture.montantTTC + '€',
                depassement: facture.depassement ?? 0,
                status: facture,
                etat: facture.etat,
                paye: facture.paye,
                actions: facture.id,
                avoir: facture.avoir ?? null,
                moyen_paiement: facture.moyen_paiement,
                etude: facture.etude
            })
        }
    }

    onView(etudeId: number, factureId: number): void {
        this.factureService.onView(etudeId,factureId)
    }

    /**
     * Met à jour le statut de paiement d'une ou plusieurs factures.
     *
     * - Si un `factureId` est fourni, la mise à jour porte uniquement sur cette facture.
     * - Sinon, elle s'applique aux factures sélectionnées (`selectedKeys`).
     * - Met à jour localement les données `rowData` avec les nouveaux statuts.
     * - Rafraîchit les données de la grille AG Grid et réinitialise la sélection.
     *
     * @param statut - Nouveau statut de paiement ('payee' ou autre)
     * @param factureId - (Optionnel) ID de la facture ciblée
     */
    changeStatutPaiementFacture(statut: string, factureId?: number ) {
        this.loadingAppliquer.set(true);
        this.factureService.changeStatutPaiementFactures(statut, factureId ? [factureId] : this.selectedKeys).subscribe({
            next: (response: any) => {
                response.factures.forEach((updatedRow: any) => {
                    const existingRow = this.rowData.find(r => r.id === updatedRow.id);
                    if (existingRow) {
                        Object.assign(existingRow, updatedRow);
                        this.gridComptabilite.applyTransaction({ update: [existingRow] });
                    }
                });

                this.gridComptabilite.refreshCells({ force: true });
                this.gridComptabilite.deselectAll();
                this.loadingAppliquer.set(false);
            },
            error: (err) => {
                this.loadingAppliquer.set(false);
                console.error('Erreur lors de la mise à jour du statut', err);
            }
        });
    }

    /**
     * Rétablit une ou plusieurs factures en modifiant leur état.
     *
     * - Si `factureId` est fourni, ne traite que cette facture.
     * - Sinon, traite toutes les factures sélectionnées (`selectedKeys`).
     * - Met à jour localement `rowData` avec les nouvelles données reçues.
     * - Met à jour la grille AG Grid et désélectionne toutes les lignes.
     *
     * @param factureId - (Optionnel) ID de la facture à rétablir
     */
    retablirFacture(factureId: number) {
        this.loadingAppliquer.set(true)
        this.factureService.retablirFactures(factureId ? [factureId] :this.selectedKeys).subscribe({
            next: (updatedRowData: any) => {
                updatedRowData.forEach((updatedRow: any) => {
                    this.gridComptabilite.applyTransaction({ update: [updatedRow] });
                });
                this.gridComptabilite.deselectAll();
                this.loadingAppliquer.set(false);

            },
            error: (err) => {
                this.loadingAppliquer.set(false)
                console.error('Erreur lors de la mise à jour de l\`état de la facture', err);
            }
        });
    }

    /**
     * Annule une facture donnée en mettant à jour son état.
     *
     * @param factureId - ID de la facture à annuler
     */
    annulerFacture(factureId: number) {
        this.loadingAppliquer.set(true)
        this.factureService.annulerFacture(factureId).subscribe({
            next: updatedRowData => {
                this.loadingAppliquer.set(false)
                this.getFactureEnAttenteDePaiements()

            },
            error: (err) => {
                this.loadingAppliquer.set(false)
                console.error('Erreur lors de la mise à jour de l\`état de la facture', err);
            }
        });
    }

    /**
     * Méthode appelée lorsque la grille est prête à être utilisée. Initialise l'API de la grille pour des opérations ultérieures.
     *
     * @param {GridReadyEvent} params - L'événement contenant les informations relatives à la grille, y compris l'API de la grille.
     * @return {void} Ne retourne aucune valeur.
     */
    onGridReady(params: GridReadyEvent) {
        this.gridComptabilite = params.api;
        this.gridComptabilite.sizeColumnsToFit();
        params.api.sizeColumnsToFit();
    }

    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
    }

    /**
     * Filtre les éléments du tableau en fonction de la recherche
     *
     * @param event - Evenement d'écriture dans la barre de recherche
     */
    onFilterTextBoxChanged(event: any) {
        this.gridComptabilite.setGridOption('quickFilterText', event);
    }

    /**
     * Modifie la date pour la mettre au format voulu
     *
     * @param date - Date à formater
     * @returns - Date formatée
     */
    formatageDate(date: Date) {
        return new Date(date).toLocaleDateString()
    }

    appliquer() {
        switch (this.selectedAction?.value) {
            case 'download':
                this.loadingAppliquer.set(true)
                this.factureService.downloadZipFactures(this.selectedKeys)
                this.gridComptabilite.deselectAll()
                break;
            case 'paid':
                this.loadingAppliquer.set(true)
                this.changeStatutPaiementFacture("payee")
                break;
            case 'unpaid':
                this.loadingAppliquer.set(true)
                this.changeStatutPaiementFacture("impayee")
                break;
        }
    }

    exporter() {
        this.loadingBtnExport.set(true);
        const factures = this.listFactures()

        if (!Array.isArray(factures) || factures.length === 0) {
            this.toolService.openSnackBar('error', 'Aucune facture à exporter.');
            return;
        }

        const headers = [
            { key: 'date', label: 'DATE' },
            { key: 'type', label: 'TYPE' },
            { key: 'numero', label: 'NUM FACTURE' },
            { key: 'compte', label: 'COMPTE CLIENT' },
            { key: 'cp', label: 'DEPARTEMENT CLIENT' },
            { key: 'montant_ht', label: 'MONTANT HT' },
            { key: 'montant_ttc', label: 'MONTANT TTC' },
            { key: 'societe', label: 'LIBELLE COMPTE' },
            { key: 'moyen_paiement', label: 'PAIEMENT' }
        ];

        const flatData = factures.map(f => ({
            type: f.type ?? '',
            societe: f.etude?.societe.toUpperCase() ?? '',
            numero: f.numero.toUpperCase() ?? '',
            commande: f.recapitulatifImpayesIds?.join(', ') ?? '',
            compte: f.etude?.id ?? '',
            date: f.created_at ? new Date(f.created_at).toLocaleDateString('fr-FR') : '',
            montant_ht: f.montantHT ?? '',
            montant_ttc: f.montantTTC ?? '',
            paye: f.paye ? 'Oui' : 'Non',
            cp: f.etude?.cp?.substring(0, 2) ?? '',
            moyen_paiement: f.moyen_paiement?.toUpperCase() ?? ''
        }));

        const today = new Date();
        const formattedDate = today.toLocaleDateString('fr-FR').replace(/\//g, '.');
        const fileName = `export-facture_attente_${formattedDate}.csv`;

        this.factureAttentePaiementsService.exportCSV(headers, flatData, fileName);
        this.toolService.openSnackBar('success', 'Export CSV réussi.');
        this.loadingBtnExport.set(false);

    }

    onSelectionChanged(): void {
        const selectedRows = this.gridComptabilite.getSelectedRows();
        this.selectedKeys = selectedRows.map(row => row.id);
    }

}
