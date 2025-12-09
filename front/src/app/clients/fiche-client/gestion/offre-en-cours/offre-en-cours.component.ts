import {Component, Input, OnInit} from '@angular/core';
import {AgGridAngular, AgGridModule} from "ag-grid-angular";
import {ColDef, GridApi, GridReadyEvent, GridOptions} from "ag-grid-community";
import {localeTextFr} from "../../../../utils/translation/localTextFr";
import {OffreEnCoursService} from "./services/offre-en-cours.service";
import {CustomBtnAgGridComponent} from "../../../../shared/components/custom-btn-ag-grid/custom-btn-ag-grid.component";
import {MatDialog} from "@angular/material/dialog";
import {
    ConfirmationDialogComponent
} from "../../../../shared/components/confirmation-dialog/confirmation-dialog.component";
import {AsyncPipe} from "@angular/common";

@Component({
    selector: 'app-offre-en-cours',
    standalone: true,
    imports: [AgGridModule, AgGridAngular, AsyncPipe],
    templateUrl: './offre-en-cours.component.html',
    styleUrl: './offre-en-cours.component.sass'
})
export class OffreEnCoursComponent implements OnInit {

    @Input() client!: any;
    context !: any
    gridConversations!: GridApi<any>
    protected readonly localeTextFr = localeTextFr;
    rowData!: any[];
    listeDesOffres$ = this.offreEnCoursServices.listeOffresEnCoursEtude$;

    constructor(private offreEnCoursServices: OffreEnCoursService, private dialog: MatDialog) {
        this.context = {
            componentParent: this
        }
    }

    ngOnInit() {
        this.initDataAgGrid()
    }

    colDefs: ColDef[] = [
        {field: "type", headerName: "Type"},
        {field: "quantite", headerName: "Quantite"},
        {
            field: "prix_unitaire_ht", headerName: "Prix uHT",
            cellRenderer: (params: any) => {
                return this.formatNumber(params.value)

            }
        },
        {
            field: "debut", headerName: "Début", sortable: true, sort: "desc", cellRenderer: (params: any) => {
                return this.formatageDate(new Date(params.value))
            }
        },
        {
            field: "fin", headerName: "Fin", cellRenderer: (params: any) => {
                return this.formatageDate(new Date(params.value))
            }
        },
        {
            field: "annuler", headerName: "", cellRendererSelector: (params) => {

                if (params.data.offre_nationale) {
                    return {
                        component: CustomBtnAgGridComponent,
                        params: {
                            customAction: 'empty',
                            customName: '',
                            customClass: 'empty'
                        }
                    }
                } else {
                    return {
                        component: CustomBtnAgGridComponent,
                        params: {
                            customAction: 'annuler',
                            customName: 'Annuler',
                            customClass: 'annuler'
                        }
                    }
                }
            }
        }
    ];

    gridOptions: GridOptions = {
        suppressCellFocus: true,
    }

    rowClassRules = {
        "bordered": "data.offre_nationale == true"
    }
    paginationPageSize: number = 20;

    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
    }

    onGridReady(params: GridReadyEvent) {
        this.gridConversations = params.api;
    }

    initDataAgGrid() {
        this.offreEnCoursServices.getOffres(this.client.etude.id)
    }

    formatageDate(value: Date) {
        return value.toLocaleDateString()
    }

    annulerOffreEnCours(offreId: Number) {
        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: "Annulation d'offre",
                message: 'Etes vous certain de vouloir annuler cette offre ?',
                btnOkText: 'Oui annuler',
                btnCancelText: 'Non retour'
            }
        }).afterClosed().subscribe((confirm: boolean) => {
            if (confirm) {
                this.offreEnCoursServices.annulerOffre(offreId, this.client.etude.id)
            }
        })
    }

    formatNumber(nbToFormat: number) {
        return nbToFormat.toFixed(2)
    }
}
