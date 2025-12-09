import {Component, Input, OnInit} from '@angular/core';
import {AgGridAngular} from "ag-grid-angular";
import {RefreshComponentComponent} from "../../../shared/components/refresh-component/refresh-component.component";
import {SearchBarComponent} from "../../../shared/components/search-bar/search-bar.component";
import {MatDialog} from "@angular/material/dialog";
import {CommonModule} from "@angular/common";
import {ReactiveFormsModule} from "@angular/forms";
import {localeTextFr} from "../../../utils/translation/localTextFr";
import {
    ColDef,
    ColGroupDef,
    GridApi,
    GridOptions,
    GridReadyEvent, SizeColumnsToContentStrategy,
    SizeColumnsToFitGridStrategy, SizeColumnsToFitProvidedWidthStrategy
} from "ag-grid-community";
import {HistoLogsService} from "./services/histo-logs.service";
import {LoaderLogoComponent} from "../../../shared/components/loader-logo/loader-logo.component";
import {LoginService} from "../../../login/services/login-service.service";

@Component({
    selector: 'app-histo-logs',
    standalone: true,
    imports: [
        AgGridAngular,
        LoaderLogoComponent,
        RefreshComponentComponent,
        SearchBarComponent,
        ReactiveFormsModule,
        CommonModule,
    ],
    templateUrl: './histo-logs.component.html',
    styleUrl: './histo-logs.component.sass'
})
export class HistoLogsComponent implements OnInit {
    @Input() client!: any;

    context!: any
    rowData!: any[]
    IdClient!: number
    UserConnected!: any
    loadingLogsListe = this.histoLogsService.loadingLogsListe

    constructor(private histoLogsService: HistoLogsService, private dialog: MatDialog,
                private loginService: LoginService) {
        this.context = {
            componentParent: this
        }
    }

    colDefs: (ColDef | ColGroupDef)[] = [
        {
            field: "dateModif",
            headerName: "Date", 
            sortable:true,
             sort: "desc",

            filter: 'agDateColumnFilter',
            minWidth: 140,
            cellRenderer: (value: any) => {
                return `
                    <span class='date-modif'>${this.formatageDate(value.value)}</span>
                    `
            },
        },
        {
            field: "modification", headerName: "Modification",
            minWidth: 240,
            cellRenderer: (value: any) => {
                return `
                    <span class='modification'>${value.value}</span>
                    `
            },
        },
        {
            field: "avant", headerName: "Avant",
            minWidth: 200,
            cellRenderer: (value: any) => {
                return `<span class='avant'>${value.value ? value.value : ''}</span>`
            }
        },

        {
            field: "apres", headerName: "Après",
            minWidth: 200,
            cellRenderer: (value: any) => {
                return `<span class='apres'>${value.value ? value.value : ''}</span>`
            }
        },
        {
            headerName: "Utilisateur",
            minWidth: 200,
            cellRenderer: (params: any) => {
                const nom = params.data.nom || '';
                const prenom = params.data.prenom || '';
                return `<span class='logs-user'>${prenom} ${nom}</span>`;
            }
        }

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

    paginationPageSize: number = 20;
    localeTextFr = localeTextFr
    gridHistoriqueLogs!: GridApi;
    gridOptions: GridOptions = {
        autoSizeStrategy: this.autoSizeStrategy,
        suppressCellFocus: true
    }

    onGridReady(params: GridReadyEvent) {
        this.gridHistoriqueLogs = params.api;
        this.gridHistoriqueLogs.sizeColumnsToFit();
        params.api.sizeColumnsToFit();
    }


    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
    }

    onFilterTextBoxChanged(event: any) {
        this.gridHistoriqueLogs.setGridOption('quickFilterText', event);
    }


    ngOnInit() {
        this.getIdClient()
        this.UserConnected = this.loginService._userConnected$.getValue();
        this.histoLogsService.getModifications(this.client.plateforme, this.client.etude.id)
        this.addDataToAgGrid()
    }


    formatageDate(date: Date) {
        return new Date(date).toLocaleDateString()
    }

    getIdClient() {
        this.IdClient = this.client.id ?? 0
    }

    addDataToAgGrid() {
        this.histoLogsService.histoLogsListe$.subscribe(logs => {
            this.rowData = []
            for (const [key, value] of Object.entries(logs)) {
                this.rowData.push({
                    id: value.id ?? null,
                    user_id: value.user?.username ?? null,
                    nom: value.user?.nom?? null,
                    prenom: value.user?.prenom ?? null,
                    modification: value.modification ?? null,
                    avant: value.avant ?? null,
                    apres: value.apres ?? null,
                    client_id: value.client_id ?? null,
                    dateModif: value.dateModif ? new Date(value.dateModif) : null,
                    plateforme_client: this.client.plateforme ?? null,
                })
            }
        })

    }

    refreshListLogs() {
        this.histoLogsService.getModifications(this.client.plateforme, this.client.etude.id)
    }

}
