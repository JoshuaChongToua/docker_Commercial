import {Component, OnInit, WritableSignal} from '@angular/core';
import {FormControl, ReactiveFormsModule} from "@angular/forms";
import {RecapitulatifFacturesImpayeesService} from "./services/recapitulatif-factures-impayees.service";
import {localeTextFr} from "../../utils/translation/localTextFr";
import {MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {
    ColDef,
    GridApi,
    GridOptions,
    GridReadyEvent,
    RowSelectionOptions,
    SelectionChangedEvent
} from "ag-grid-community";
import {AgGridAngular} from "ag-grid-angular";
import {SearchBarComponent} from "../../shared/components/search-bar/search-bar.component";
import {Observable} from "rxjs";
import {LoaderLogoComponent} from "../../shared/components/loader-logo/loader-logo.component";
import {CustomBtnAgGridComponent} from "../../shared/components/custom-btn-ag-grid/custom-btn-ag-grid.component";

@Component({
    selector: 'app-recapitulatif-factures-impayees',
    standalone: true,
    imports: [
        ReactiveFormsModule,
        MatFormField,
        MatLabel,
        MatInput,
        AgGridAngular,
        SearchBarComponent,
        LoaderLogoComponent
    ],
    templateUrl: './recapitulatif-factures-impayees.component.html',
    styleUrl: './recapitulatif-factures-impayees.component.sass'
})
export class RecapitulatifFacturesImpayeesComponent implements OnInit {

    context: any;

    constructor(private recapFactImpayeesService: RecapitulatifFacturesImpayeesService) {
        this.context = {
            componentParent: this
        }
    }

    listeFacturesImpayees$: Observable<any> = this.recapFactImpayeesService.listeFacturesImpayees$;
    clientConcerne: WritableSignal<any> = this.recapFactImpayeesService.clientConcerne;
    emailConcerne: WritableSignal<string> = this.recapFactImpayeesService.emailConcerne
    plateformeControl: FormControl = this.recapFactImpayeesService.plateformeControl;
    mailCLientControl: FormControl = this.recapFactImpayeesService.mailClientControl;
    identifiantClientControl: FormControl = this.recapFactImpayeesService.identifiantClientControl;
    loadingSearch: WritableSignal<boolean> = this.recapFactImpayeesService.loadingSearch
    loadingDownloadRecap: WritableSignal<boolean> = this.recapFactImpayeesService.loadingDownloadRecap
    loadingSendMailRecap: WritableSignal<boolean> = this.recapFactImpayeesService.loadingSendMailRecap
    selectionFactures !: any


    rowData!: any[]
    defaultColDef: ColDef = {
        sortable: true,
        filter: true,
        resizable: true,
    }

    paginationPageSize: number = 20;
    localeTextFr = localeTextFr

    gridFacturesImpayees!: GridApi;
    gridOptions: GridOptions = {
        autoSizeStrategy: {
            type: 'fitGridWidth'
        },
        detailRowAutoHeight: true,
        suppressCellFocus: true,

    }

    rowSelection: RowSelectionOptions | "single" | "multiple" = {
        mode: "multiRow",
    };

    colDefs: ColDef[] = [
        {field: "type", headerName: "Type", lockPosition: "left"},
        {field: "num_facture", headerName: "N° facture", lockPosition: "left"},
        {
            field: "date",
            headerName: "Date",
            lockPosition: "left",
            valueFormatter: (params: any) => this.formatageDate(params.value),
            getQuickFilterText: (params) => this.formatageDate(params.value),

        },
        {
            field: "date_echeance",
            sortable:true,
            sort: "asc",
            headerName: "Date échéance",
            lockPosition: "left",


              // comparator pour trier correctement les dates ISO string
            comparator: (valueA: string, valueB: string) => {
                const timeA = new Date(valueA).getTime();
                const timeB = new Date(valueB).getTime();
                return timeA - timeB;

            },
             valueFormatter: (params: any) => this.formatageDate(params.value),
             getQuickFilterText: (params) => this.formatageDate(params.value),
        },
        {field: "montantHT", headerName: "HT", lockPosition: "left"},
        {field: "montantTTC", headerName: "TTC", lockPosition: "left"},
        {field: "moyen_paiement", headerName: "Moyen de paiement", lockPosition: "left"},
        {
            field: "telecharger", headerName: "Télécharger", lockPosition: "left",
            cellRendererSelector: (params) => {
                return {
                    component: CustomBtnAgGridComponent,
                    params: {
                        customAction: 'telechargerFactureImpayee',
                        customName: 'Télécharger',
                        customClass: 'telecharger'
                    }
                }
            },
        }
    ]

    ngOnInit(): void {
        this.addDataToAgGrid()
    }

    onGridReady(params: GridReadyEvent) {
        this.gridFacturesImpayees = params.api;
    }

    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
    }

    onFilterTextBoxChanged(event: any) {
        this.gridFacturesImpayees.setGridOption('quickFilterText', event);
    }

    refreshListeFactures() {

    }

    sendSearch() {
        this.recapFactImpayeesService.searchClient()
    }

    addDataToAgGrid() {
        this.listeFacturesImpayees$.subscribe((tabFactures: any[]) => {
            this.rowData = []
            console.log(tabFactures);
            for (const [key, fact] of Object.entries(tabFactures)) {
                this.rowData.push({
                    type: fact.type,
                    id_fact: fact.id,
                    num_facture: fact.numero,
                    date: fact.created_at,
                    date_echeance: fact.date_echeance,
                    montantHT: fact.montantHT.toFixed(2),
                    montantTTC: fact.montantTTC.toFixed(2),
                    moyen_paiement: fact.moyen_paiement,
                    telecharger: fact.id
                })
            }
        })
    }

    telechargerFactureImpayee(factId: number) {
        const data = {etudeId: this.recapFactImpayeesService.clientConcerne().id, factureId: factId}
        this.recapFactImpayeesService.telechargerFactureImpayee(data)
    }

    telechargerRecapitulatif() {
        this.recapFactImpayeesService.telechargerRecapitulatif(this.selectionFactures, this.recapFactImpayeesService.clientConcerne())
    }


    sendRecapitulatifParMail() {
        this.recapFactImpayeesService.sendMailWithRecapitulatif(this.selectionFactures, this.recapFactImpayeesService.clientConcerne(), this.mailCLientControl.value)
    }


    formatageDate(date: Date) {
        return new Date(date).toLocaleDateString()
    }

    onSelectionChanged($event: SelectionChangedEvent) {
        if (this.gridFacturesImpayees.getSelectedNodes().length > 0) {
            this.selectionFactures = this.gridFacturesImpayees.getSelectedNodes().map((row: any) => row.data)
        } else {
            this.selectionFactures = null
        }
    }

}
