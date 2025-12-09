import {Component, effect, OnInit, WritableSignal} from '@angular/core';
import {AgGridAngular} from "ag-grid-angular";
import {localeTextFr} from "../../../utils/translation/localTextFr";
import {ColDef, ColGroupDef, GridApi, GridOptions, GridReadyEvent} from "ag-grid-community";
import {LoaderLogoComponent} from "../../../shared/components/loader-logo/loader-logo.component";
import {RechercheFactureService} from "../services/recherche-facture.service";
import {CustomBtnAgGridComponent} from "../../../shared/components/custom-btn-ag-grid/custom-btn-ag-grid.component";
import {ToolsService} from "../../../shared/services/tools/tools.service";
import {FactureService} from "../factures/services/facture.service";

@Component({
    selector: 'app-avoirs',
    standalone: true,
    imports: [
        AgGridAngular,
        LoaderLogoComponent
    ],
    templateUrl: './avoirs.component.html',
    styleUrl: './avoirs.component.sass'
})
export class AvoirsComponent implements OnInit {
    protected readonly localeTextFr = localeTextFr;
    loading: WritableSignal<boolean> = this.rechercheFactureService.loading
    loadingViewAvoir: WritableSignal<any> = this.factureService.loadingViewAvoir
    listFactures: WritableSignal<any[]>;
    rowData: any[] = []

    constructor(private rechercheFactureService: RechercheFactureService, private factureService: FactureService, private toolService: ToolsService) {
        this.context = {
            componentParent: this
        }
        this.listFactures = this.rechercheFactureService.listFactures

        effect(() => {
            this.addDataToAgGrid()
        });
    }

    colDefsAvoirs: (ColDef | ColGroupDef)[] = [
        {
            field: "numero",
            headerName: "Numéro de l'avoir",
            lockPosition: "left",
            filter: 'agTextColumnFilter',
            minWidth: 60,
        },
        {
            field: "date", headerName: "Date", lockPosition: "left",sortable: true,
            sort: "desc",
            minWidth: 60, filter: 'agTextColumnFilter',
             valueFormatter: (params: any) => this.formatageDate(params.value)
        },
        {
            field: "montant_ht", headerName: "Montant HT", lockPosition: "left", filter: 'agTextColumnFilter',
        },
        {
            field: "montant_ttc", headerName: "Montant TTC", lockPosition: "left", filter: 'agTextColumnFilter',
        },
        {
            field: "facture_annule", headerName: "Numéro de facture annulée", lockPosition: "left",
            filter: 'agTextColumnFilter',
        },
        {
            field: "actions",
            headerName: "Actions",
            lockPosition: "left",
            filter: false,
            maxWidth: 150,
            cellRendererSelector: params => {
                return {
                    component: CustomBtnAgGridComponent,
                    params: {
                        customAction: 'voir',
                        customName: 'voir',
                        customClass: 'voir'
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

    paginationPageSize: number = 50;
    gridComptabilite!: GridApi;
    gridOptions: GridOptions = {
        autoSizeStrategy: {
            type: "fitGridWidth",
        },
        suppressCellFocus: true
    }
    context!: any


    ngOnInit(): void {
    }

    addDataToAgGrid() {
        this.rowData = []
        for (const facture of this.listFactures()) {
            if (facture.avoir) {
                let numFactureAnnulee: any = this.listFactures().find(avoirNum => avoirNum.avoir?.numero === facture.avoir?.numero)
                this.rowData.push({
                    numero: facture.avoir?.numero,
                    //date: this.formatageDate(facture.avoir?.created_at),
                    date: facture.avoir?.created_at,
                    montant_ht: facture.avoir?.montantHT+ '€',
                    montant_ttc: facture.avoir?.montantTTC+ '€',
                    facture_annule: numFactureAnnulee.numero,
                    actions: facture.avoir?.id,
                    etude: facture.etude
                })
            }
        }
    }


    /**
     * Méthode appelée lorsque la grille est prête à être utilisée. Initialise l'API de la grille pour des opérations ultérieures.
     *
     * @param {GridReadyEvent} params - L'événement contenant les informations relatives à la grille, y compris l'API de la grille.
     * @return {void} Ne retourne aucune valeur.
     */
    onGridReady(params: GridReadyEvent) {
        this.gridComptabilite = params.api;
    }

    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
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

    onView(etudeId: number, avoirId: number): void {
        this.loadingViewAvoir.set({id: avoirId, etat: true});
        if (!etudeId || !avoirId) {
            console.error('ID manquant', { etudeId, avoirId });
            this.loadingViewAvoir.set({id: avoirId, etat: false});
            return;
        }
        const data = { etudeId, avoirId };
        this.rechercheFactureService.voirAvoir(data).subscribe({
            next: (res: Blob) => {
                const file = new Blob([res], { type: 'application/pdf' });
                const fileURL = URL.createObjectURL(file);
                window.open(fileURL, '_blank');
                this.loadingViewAvoir.set({id: avoirId, etat: false});
            },
            error: () => {
                this.toolService.openSnackBar('error', 'Une erreur est survenue. Le fichier n\'est pas disponible');
                this.loadingViewAvoir.set({id: avoirId, etat: false});
            }
        });
    }
}
