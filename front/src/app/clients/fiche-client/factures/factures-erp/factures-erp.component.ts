import {AsyncPipe, CommonModule} from '@angular/common';
import {Component, Input, OnDestroy, OnInit, ViewEncapsulation} from '@angular/core';
import {AgGridAngular} from 'ag-grid-angular';
import {SearchBarComponent} from '../../../../shared/components/search-bar/search-bar.component';
import {ColDef, GridApi, GridOptions, GridReadyEvent} from 'ag-grid-community';
import {localeTextFr} from '../../../../utils/translation/localTextFr';
import {CustomBtnAgGridComponent} from '../../../../shared/components/custom-btn-ag-grid/custom-btn-ag-grid.component';
import {FacturesErpService} from './services/factures-erp.service';
import {FactureService} from '../services/facture.service';
import {ReactiveFormsModule} from '@angular/forms';
import {MatOption} from '@angular/material/core';
import {MatFormField, MatLabel} from '@angular/material/form-field';
import {MatSelect} from '@angular/material/select';
import {Observable, Subscription} from 'rxjs';
import {LoaderLogoComponent} from '../../../../shared/components/loader-logo/loader-logo.component';


@Component({
    selector: 'app-factures-erp',
    standalone: true,
    imports: [
        AgGridAngular,
        SearchBarComponent,
        ReactiveFormsModule,
        AsyncPipe,
        MatFormField,
        MatLabel,
        LoaderLogoComponent,
        MatSelect,
        MatOption,
        CommonModule,
    ],
    templateUrl: './factures-erp.component.html',
    styleUrl: './factures-erp.component.sass',
    encapsulation: ViewEncapsulation.None,

})
export class FacturesErpComponent implements OnInit, OnDestroy {


    listeDesAbonnements$: Observable<any[]> = this.facErpService.listeAbonnementsEtude$

    @Input() client !: any
    IdClient!: number
    subscribtionFactErp !: Subscription

    constructor(private facErpService: FacturesErpService, private factService: FactureService) {


        this.context = {
            componentParent: this
        }
    }

    loadingErpListe = this.facErpService.loadingErpFacturesListe
    context !: any

    rowData!: any[]
    defaultColDef: ColDef = {
        sortable: true,
        filter: true,
        resizable: true,
    }

    paginationPageSize: number = 20;
    localeTextFr = localeTextFr

    gridFacturesErp!: GridApi;

    gridOptions: GridOptions = {
        autoSizeStrategy: {
            type: 'fitGridWidth'
        },
        detailRowAutoHeight: true,
        suppressCellFocus: true,

    }

    colDefs: ColDef[] = [
        {
            field: "created_at", headerName: "Création", lockPosition: "left", sortable: true, sort: "desc",
            cellRenderer: (params: any) => {
                return this.facErpService.formatageDate(params.data.created_at)
            },
             getQuickFilterText: (params) => this.facErpService.formatageDate(params.value),
        },
        {
            field: "type", headerName: "Type", lockPosition: "left"
        },
        {
            field: "numero", headerName: "Numéro", lockPosition: "left",
        },
        {
            field: "montant", headerName: "Montant HT/TTC", lockPosition: "left",
            valueGetter: (params: any) => {
                const montantHT = params.data.montant_ht || 5;
                const montantTTC = params.data.montant_ttc || 5;
                return `${montantHT}€ / ${montantTTC}€`;
            }

        },
        {
            field: "credits", headerName: "Crédits reçus", lockPosition: "left"
        },
        {
            field: "consommation", headerName: "Consommation", lockPosition: "left"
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

        this.facErpService.getFacturesErp(this.client.etude.id)
        this.facErpService.getAbonnementsEtude(this.client.etude.id)
        this.addDataToAgGrid()
        this.getIdClient()
    }

    ngOnDestroy() {
        this.subscribtionFactErp!.unsubscribe()
    }

    onGridReady(params: GridReadyEvent) {
        this.gridFacturesErp = params.api
    }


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
        this.subscribtionFactErp = this.facErpService.listeFacturesErpEtude$.subscribe(tableauFactures => {
            this.rowData = []
            tableauFactures.forEach((facture: any) => {
                let nbCredits = 0
                if (facture.prestation) {
                    nbCredits = facture.prestation.nb_credits
                } else if (facture.offre) {
                    nbCredits = facture.offre.nbCredit
                }
                this.rowData.push({
                    id: facture.id,
                    created_at: facture.created_at,
                    type: facture.type,
                    numero: facture.numero,
                    montant_ht: facture.montantHT,
                    montant_ttc: facture.montantTTC,
                    credits: nbCredits,
                    consommation: facture.consommation ?? 0,
                    paye: facture.paye,
                })
            })
        })
    }

    downloadFacture(etudeId: number, factureId: number) {
        var data = {etudeId, factureId}
        this.factService.downloadFacture(data)
    }

    showContrat(etudeId: number, abonnementId: number) {
        this.facErpService.getListUrlContrat(etudeId, abonnementId)
    }

    /**
     * Met à jour le texte de filtrage rapide dans la grille basée sur l'événement déclenché.
     *
     * @param {any} event - L'événement contenant le nouveau texte de filtrage à appliquer à la grille.
     * @return {number} Ne retourne aucune valeur.
     */
    onFilterTextBoxChanged(event: any) {
        this.gridFacturesErp.setGridOption('quickFilterText', event);
    }

    getIdClient() {
        switch (this.client.plateforme) {
            case 'NOT':
                this.IdClient = this.client.etude.id ?? 0
                return this.IdClient

            case 'EP':
                this.IdClient = 0
                return this.IdClient

            case 'NR':
                this.IdClient = 0
                return this.IdClient

            default:
                this.IdClient = 0
                return this.IdClient
        }
    }
}
