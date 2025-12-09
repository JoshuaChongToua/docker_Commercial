import {Component, Input, OnInit} from '@angular/core';
import {HistoriqueCreditsAjoutesService} from "./services/historique-credits-ajoutes.service";
import {AgGridAngular, AgGridModule} from "ag-grid-angular";
import {ColDef, GridApi, GridReadyEvent} from "ag-grid-community";
import {localeTextFr} from "../../../../utils/translation/localTextFr";
import {AsyncPipe} from "@angular/common";

@Component({
    selector: 'app-historique-credits-ajoutes',
    standalone: true,
    imports: [AgGridModule, AgGridAngular, AsyncPipe],
    templateUrl: './historique-credits-ajoutes.component.html',
    styleUrl: './historique-credits-ajoutes.component.sass'
})
export class HistoriqueCreditsAjoutesComponent implements OnInit {

    @Input() client!: any;
    gridConversations!: GridApi<any>
    protected readonly localeTextFr = localeTextFr;
    rowData = this.histoCreditAjoutesService.historiqueCreditsAjoutes$

    colDefs: ColDef[] = [
        {
            field: "date", headerName: "Date",  sortable:true, sort: "desc", cellRenderer: (params: any) => {
                return new Date(params.value).toLocaleDateString()
            }
        },
        {field: "motif", headerName: "Motif"},
        {field: "quantite", headerName: "Quantite"},
    ];
    paginationPageSize: number = 20;

    constructor(private histoCreditAjoutesService: HistoriqueCreditsAjoutesService) {
    }

    ngOnInit() {
        this.getHistoriqueCreditsAjoutes()
    }

    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
    }

    onGridReady(params: GridReadyEvent) {
        this.gridConversations = params.api;
    }

    getHistoriqueCreditsAjoutes() {
        this.histoCreditAjoutesService.getHistoriqueCreditsAjoutes(this.client.etude.id)
    }


}
