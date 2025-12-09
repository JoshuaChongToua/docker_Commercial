import {Component, effect, OnInit, WritableSignal} from '@angular/core';
import {AgGridAngular} from "ag-grid-angular";
import {AsyncPipe, NgClass} from "@angular/common";
import {MatFormField, MatLabel} from "@angular/material/form-field";
import {MatOption} from "@angular/material/autocomplete";
import {MatSelect} from "@angular/material/select";
import {SearchBarComponent} from "../../../shared/components/search-bar/search-bar.component";
import {localeTextFr} from "../../../utils/translation/localTextFr";
import {
    ColDef,
    ColGroupDef,
    GridApi,
    GridOptions,
    GridReadyEvent, SizeColumnsToContentStrategy, SizeColumnsToFitGridStrategy, SizeColumnsToFitProvidedWidthStrategy,
} from "ag-grid-community";
import {Observable, of} from "rxjs";
import {FormsModule} from "@angular/forms";
import {LoaderLogoComponent} from "../../../shared/components/loader-logo/loader-logo.component";
import {RechercheFactureService} from "../services/recherche-facture.service";
import {CustomBtnAgGridComponent} from "../../../shared/components/custom-btn-ag-grid/custom-btn-ag-grid.component";
import {FactureService} from "./services/facture.service";

@Component({
    selector: 'app-factures',
    standalone: true,
    imports: [
        AgGridAngular,
        AsyncPipe,
        MatFormField,
        MatLabel,
        MatOption,
        MatSelect,
        SearchBarComponent,
        FormsModule,
        LoaderLogoComponent,
        NgClass
    ],
    templateUrl: './factures.component.html',
    styleUrl: './factures.component.sass',

})
export class FacturesComponent implements OnInit {
    selectedKeys: any[] = []
    selectedAction: { label: string; value: string } | null = null;
    loading: WritableSignal<boolean> = this.rechercheFactureService.loading
    loadingAppliquer: WritableSignal<boolean> = this.factureService.loadingAppliquer
    listFactures: WritableSignal<any[]>;

    rowData: any[] = []
    context!: any


    constructor(private rechercheFactureService: RechercheFactureService, private factureService: FactureService) {
        this.context = {
            componentParent: this
        }
        this.listFactures = rechercheFactureService.listFactures;
        effect(() => {
            this.addDataToAgGrid()
        });
    }


    protected readonly localeTextFr = localeTextFr;

    actionsDisponibles$: Observable<{ label: string; value: string }[]> = of([
        {label: 'Télécharger', value: 'download'},
        {label: 'Marqué comme payée', value: 'paid'},
        {label: 'Marqué comme impayée', value: 'unpaid'},
    ]);

    defaultColDef: ColDef = {
        sortable: true,
        filter: true,
        resizable: true,
    };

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
            }
        }

    };

    colDefsFactures: (ColDef | ColGroupDef)[] = [
        {
            field: "abonnements",
            headerName: "N° Abo",
            lockPosition: "left",
            minWidth: 60,
            maxWidth: 150,
        },
        {
            field: "numero", headerName: "N° facture", lockPosition: "left", minWidth: 60,
        },
        {
            field: "etudeId", headerName: "N° Client", lockPosition: "left", minWidth: 60, maxWidth: 120,
        },
        {
            field: "date", headerName: "Date", lockPosition: "left", minWidth: 60, maxWidth: 120, filter: 'agTextColumnFilter',sortable: true,
          sort: "desc",  valueFormatter: (params: any) => this.formatageDate(params.value),
           getQuickFilterText: (params) => this.formatageDate(params.value),
        },
        {
            field: "montant", headerName: "Montant HT/TTC", lockPosition: "left", filter: 'agTextColumnFilter', maxWidth: 220,
        },
        {
            field: "depassement", headerName: "Surconso", lockPosition: "left", minWidth: 60, maxWidth: 120,
        },
        {
            field: "status", headerName: "Statut", lockPosition: "left", minWidth: 200, filter: 'agTextColumnFilter',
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
                    status_paiement = 'Impayée'
                    statusClass = 'status-cancel';
                }
                if(etat == 4) {
                    status_paiement = 'Annulée';
                    statusClass = 'status-cancel';
                }

                return `<span class="status ${statusClass}">${status_paiement} (${moyen_paiement})</span>`;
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
    ];

    ngOnInit(): void {
    }

    addDataToAgGrid() {
        this.rowData = []
        for (const facture of this.listFactures()) {
            this.rowData.push({
                id: facture.id,
                abonnements: facture.abonnement?.id,
                numero: facture.numero,
                etude: facture.etude,
                etudeId: facture.etude.id,
                //date: this.formatageDate(facture.created_at),
                date: facture.created_at,
                montant: facture.montantHT + '€ / ' + facture.montantTTC + '€',
                depassement: facture.depassement ?? 0,
                status: facture,
                etat: facture.etat,
                paye: facture.paye,
                actions: facture.id,
                avoir: facture.avoir ?? null,
                moyen_paiement: facture.moyen_paiement,
            })
        }
    }

    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
    }

    onView(etudeId: number, factureId: number): void {
        this.factureService.onView(etudeId,factureId)
    }

    formatageDate(date: Date) {
        return new Date(date).toLocaleDateString();
    }

    onFilterTextBoxChanged(event: any) {
        this.gridComptabilite.setGridOption('quickFilterText', event);
    }

    onGridReady(params: GridReadyEvent) {
        this.gridComptabilite = params.api;
        this.gridComptabilite.sizeColumnsToFit();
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
                        existingRow['paye'] = updatedRow.paye;
                        existingRow['etat'] = updatedRow.etat;
                        this.gridComptabilite.applyTransaction({ update: [existingRow] });
                    }
                });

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
                    const existingRow = this.rowData.find(r => r.id === updatedRow.id);
                        if (existingRow) {
                            existingRow['paye'] = updatedRow.paye;
                            existingRow['etat'] = updatedRow.etat;
                            this.gridComptabilite.applyTransaction({update: [existingRow]});
                        }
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
            next: (updatedRowData: any) => {
                this.loadingAppliquer.set(false)
                const existingRow = this.rowData.find(r => r.id === updatedRowData.id);
                if (existingRow) {
                    Object.assign(existingRow, updatedRowData);

                    this.gridComptabilite.applyTransaction({
                        update: [existingRow]
                    });
                    this.rechercheFactureService.getFactures(true)
                }
            },
            error: (err) => {
                this.loadingAppliquer.set(false)
                console.error('Erreur lors de la mise à jour de l\`état de la facture', err);
            }
        });
    }

    appliquer() {
        switch (this.selectedAction?.value) {
            case 'paid':
                this.changeStatutPaiementFacture("payee")
                break;
            case 'unpaid':
                this.changeStatutPaiementFacture("impayee")
                break;
            case 'download':
                this.loadingAppliquer.set(true)
                this.factureService.downloadZipFactures(this.selectedKeys)
                this.gridComptabilite.deselectAll()
                break;
        }
    }

    onSelectionChanged(): void {
        const selectedRows = this.gridComptabilite.getSelectedRows();
        this.selectedKeys = selectedRows.map(row => row.id);
    }


}
