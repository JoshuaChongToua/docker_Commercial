import {Component, OnInit} from '@angular/core';
import {localeTextFr} from "../../utils/translation/localTextFr";
import {AgGridAngular} from "ag-grid-angular";
import {RefreshComponentComponent} from "../../shared/components/refresh-component/refresh-component.component";
import {SearchBarComponent} from "../../shared/components/search-bar/search-bar.component";
import {ColDef, GridApi, GridOptions, GridReadyEvent} from "ag-grid-community";
import {AlertesService} from "./services/alertes.service";
import {FormControl, ReactiveFormsModule} from "@angular/forms";
import {LoaderLogoAgGridComponent} from "../../shared/components/loader-logo-ag-grid/loader-logo-ag-grid.component";


@Component({
    selector: 'app-alertes',
    standalone: true,
    imports: [
        AgGridAngular,
        RefreshComponentComponent,
        SearchBarComponent,
        ReactiveFormsModule
    ],
    templateUrl: './alertes.component.html',
    styleUrl: './alertes.component.sass'
})
export class AlertesComponent implements OnInit {

    constructor(private alertesService: AlertesService) {

    }

    searchCtrl: FormControl = this.alertesService.searchControl;
    loadingAlerte = this.alertesService.loadingAlerte
    rowData = this.alertesService.rowData
    defaultColDef: ColDef = {
        sortable: true,
        resizable: true,
    }

    paginationPageSize: number = 20;
    localeTextFr = localeTextFr

    customLoadingOverlay = LoaderLogoAgGridComponent;

    gridAlertes!: GridApi;
    gridOptions: GridOptions = {
        autoSizeStrategy: {
            type: 'fitGridWidth'
        },
        detailRowAutoHeight: true,
        suppressCellFocus: true,
        onRowDoubleClicked: this.onRowDoubleClicked.bind(this)
    }

    colDefs: ColDef[] = [
        {
            field: "plateforme", headerName: "Plateforme", lockPosition: "left",
            cellRenderer: (params: any) => {
                switch (params.value) {
                    case 'NOT':
                        return `<div class="ag-grid-pastille-alerte nota">NOTA RISQUES URBA ${params.data.id_client}</div>`
                    case 'NR':
                        return `<div class="ag-grid-pastille-alerte nr">NATURAL RISKS</div>`
                    case 'EP':
                        return `<div class="ag-grid-pastille-alerte ep">ERE PRO</div>`
                    default:
                        return ''
                }
            },
            getQuickFilterText: (params) => {
                switch (params.value) {
                    case 'NOT':
                        return 'NOTA RISQUES URBA'
                    case 'NR':
                        return 'NATURAL RISKS'
                    case 'EP':
                        return 'ERE PRO'
                    default:
                        return ''
                }
            }

        },
        {field: "societe", headerName: "Société", lockPosition: "left"},
        {
            field: "date_alerte",
            headerName: "Alerte",
            lockPosition: "left", sortable: true,
            sort: "asc",
            valueFormatter: (params: any) => this.formatageDate(params.value),
            getQuickFilterText: (params) => this.formatageDate(params.value),

        },

        {
            field: "commentaire",
            headerName: "Sujet",
            lockPosition: "left",
            autoHeight: true,
            cellStyle: {'white-space': 'normal', 'word-break': 'break-word', 'line-height': '1.5'}
        },
        {
            field: "date_creation",
            headerName: "Création",
            lockPosition: "left",
            valueFormatter: (params: any) => this.formatageDate(params.value),
            getQuickFilterText: (params) => this.formatageDate(params.value),

        },
        {field: "createur", headerName: "Créateur", lockPosition: "left"},
    ]


    ngOnInit() {
        this.refreshListeAlertes()
    }

    onGridReady(params: GridReadyEvent) {
        this.gridAlertes = params.api;
        this.checkPresenceFiltre()
    }

    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
    }

    onFilterTextBoxChanged(event: any) {
        this.gridAlertes.setGridOption('quickFilterText', event);
    }

    onRowDoubleClicked(event: any) {
        const plateforme = event.data.plateforme;
        const id_client = event.data.id_client;
        this.alertesService.goToFicheClient(plateforme, id_client)
    }

    refreshListeAlertes() {
        this.alertesService.getAllDepartementsOfUserConnected()
    }

    formatageDate(date: Date) {
        return new Date(date).toLocaleDateString()
    }

    checkPresenceFiltre() {
        if (this.searchCtrl.value) {
            this.gridAlertes.setGridOption('quickFilterText', this.searchCtrl.value)
        }
    }


}
