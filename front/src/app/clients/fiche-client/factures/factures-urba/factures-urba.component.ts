import {Component, Input, OnInit} from '@angular/core';
import {SearchBarComponent} from "../../../../shared/components/search-bar/search-bar.component";
import {CommonModule} from '@angular/common';
import {ReactiveFormsModule} from '@angular/forms';
import {AgGridAngular} from 'ag-grid-angular';
import {FactureService} from '../services/facture.service';
import {FacturesUrbaService} from './services/factures-urba.service';
import {ColDef, GridApi, GridOptions, GridReadyEvent} from 'ag-grid-community';
import {CustomBtnAgGridComponent} from '../../../../shared/components/custom-btn-ag-grid/custom-btn-ag-grid.component';
import {localeTextFr} from '../../../../utils/translation/localTextFr';
import {LoaderLogoComponent} from '../../../../shared/components/loader-logo/loader-logo.component';
import { Subscription } from 'rxjs';

@Component({
    selector: 'app-factures-urba',
    standalone: true,
    imports: [
        AgGridAngular,
        SearchBarComponent,
        ReactiveFormsModule,
        LoaderLogoComponent,
        CommonModule,
    ],
    templateUrl: './factures-urba.component.html',
    styleUrl: './factures-urba.component.sass'
})
export class FacturesUrbaComponent implements OnInit {

    @Input() client !: any
    subscribtionFactUrba !: Subscription
   
    constructor(private facUrbaService: FacturesUrbaService, private factService: FactureService) {
        this.context = {
            componentParent: this
        }
    }

    loadingUrbaListe = this.facUrbaService.loadingUrbaFacturesListe
    context !: any

    rowData!: any[]
    defaultColDef: ColDef = {
        sortable: true,
        filter: true,
        resizable: true,
    }

    paginationPageSize: number = 20;
    localeTextFr = localeTextFr

    gridFacturesUrba!: GridApi;

    onFilterTextBoxChanged(event: any) {

        this.gridFacturesUrba.setGridOption('quickFilterText', event);
    }

    gridOptions: GridOptions = {
        autoSizeStrategy: {
            type: 'fitGridWidth'
        },
        detailRowAutoHeight: true,
        suppressCellFocus: true,
        // onCellDoubleClicked: this.onCellDoubleClicked.bind(this),
    }

    colDefs: ColDef[] = [
        {
            field: "created_at", headerName: "Création", lockPosition: "left", sortable: true, sort: "desc",
            cellRenderer: (params: any) => {
                return this.facUrbaService.formatageDate(params.data.created_at)
            },
            getQuickFilterText: (params) => this.facUrbaService.formatageDate(params.value),
        
        },

        {
            field: "numero", headerName: "Numéro", lockPosition: "left",
        },
        {
            field: "type", headerName: "Type", lockPosition: "left"
        },
        {
            field: "montant", headerName: "Montant HT/TTC", lockPosition: "left",
            valueGetter: (params: any) => {

                const montantHT = params.data.montant_ht;
                const montantTTC = params.data.montant_ttc;
                return `${montantHT}€ / ${montantTTC}€`;
            }


        },

        {
            field: "moyen_paiement", headerName: "Moyen de paiement", lockPosition: "left"
        },

        {
            field: "paye", headerName: "Statut", lockPosition: "left",
            cellRenderer: (params: any) => {

                if (params.data.paye == true) {

                    return `Payée`
                } else {
                    return `A régler`
                }

            },
            cellClassRules: {
                'facture-erp-payee': (params: any) => params.data.paye == true,
                'facture-erp-non-payee': (params: any) => params.data.paye == false
            }

        },
        {
            field: "telecharger", headerName: "Actions", lockPosition: "left",
            cellRendererSelector: (params) => {
                return {
                    component: CustomBtnAgGridComponent,
                    params: {
                        customAction: 'downloadFacture',
                        customName: 'Télécharger',
                        customClass: 'telecharger'
                    }
                }
            }
        },
    ]

    ngOnInit(): void {
        this.facUrbaService.getFacturesUrba(this.client.etude.id)

        this.addDataToAgGrid()
    }
    ngOnDestroy() {
        this.subscribtionFactUrba!.unsubscribe()
    }

    onGridReady(params: GridReadyEvent) {

        this.gridFacturesUrba = params.api
    }

    typeUrba = [
        {acro: 'CUa', nom: 'Certificat d\'information'},
        {acro: 'CUb', nom: 'Certificat opérationnel'},
        {acro: 'NRU', nom: 'Note de renseignements d\'urbanisme'},
        {acro: 'DPC', nom: 'Droit de préemption chrono'},
        {acro: 'DIA', nom: 'Déclaration d\'intention d\'aliéner'},
        {acro: 'CHNPS', nom: 'Certificat d’hygiène, de non péril et salubrité'},
        {acro: 'CA', nom: 'Certificat d\'alignement'},
        {acro: 'CN', nom: 'Certificat de numérotage'},
        {acro: 'CC', nom: 'Certificat de carrières'},
        {acro: 'PU', nom: 'Pack Urbanisme'},
    ]

    /**
     * Gère les événements de clic sur la grille AgGrid.
     *
     * @param {any} event - L'événement contenant des informations sur le clic,
     *                      y compris la colonne et sa valeur.
     *
     * @return {void} Ne renvoie aucune valeur.
     * Ajoute des données à la grille AgGrid en s'abonnant à un observable.
     *
     * @return {void} Ne renvoie aucune valeur.
     */
    addDataToAgGrid() {
      this.subscribtionFactUrba =  this.facUrbaService.listeFacturesUrbaEtude$.subscribe(tableauFactures => {
            this.rowData = []
            tableauFactures?.forEach((facture: any) => {
                this.rowData.push({
                    id: facture.id,
                    created_at: facture.created_at,
                    type: facture.type == 'PACK-URBANISME' ? facture.type = 'PACK-URBANISME' : this.typeUrba[facture.urbanismes[0].type - 1].acro,
                    numero: facture.numero,
                    montant_ht: facture.montantHT,
                    montant_ttc: facture.montantTTC,
                    moyen_paiement: facture.moyen_paiement,
                    paye: facture.paye,
                })
            })
        })
    }

    /**
     *
     * @param etudeId
     * @param factureId
     *  Télécharge la facture associée à l'étude et à l'identifiant de facture spécifiés.
     *
     */
    downloadFacture(etudeId: number, factureId: number) {
        var data = {etudeId, factureId}

        this.factService.downloadFacture(data)

    }

    showContratUrbanisme(etudeId: number) {

        this.facUrbaService.getUrlContrat(etudeId)
    }


}
