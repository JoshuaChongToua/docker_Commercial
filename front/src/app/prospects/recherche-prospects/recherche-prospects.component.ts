import {Component, effect, OnDestroy, OnInit, signal, WritableSignal} from '@angular/core';
import {FormControl, FormsModule, ReactiveFormsModule} from "@angular/forms";
import {MatFormField, MatLabel} from "@angular/material/form-field";
import {RechercheProspectsService} from "./services/recherche-prospects.service";
import {MatOption} from "@angular/material/core";
import {MatSelect} from "@angular/material/select";
import {FichePropsectComponent} from "../fiche-propsect/fiche-propsect.component";
import {AgGridAngular} from "ag-grid-angular";
import {SearchBarComponent} from "../../shared/components/search-bar/search-bar.component";
import {LoaderLogoAgGridComponent} from "../../shared/components/loader-logo-ag-grid/loader-logo-ag-grid.component";
import {localeTextFr} from "../../utils/translation/localTextFr";
import {ColDef, GridApi, GridOptions, GridReadyEvent} from "ag-grid-community";
import {SuiviProspectsService} from "../suivi-prospects/services/suivi-prospects.service";
import {Subscription} from "rxjs";
import {LoaderLogoComponent} from "../../shared/components/loader-logo/loader-logo.component";
import {HistoriqueRecherchesService} from "../../top-bar/historiques-fiches/services/historique-recherches.service";


@Component({
    selector: 'app-recherche-prospects',
    standalone: true,
    imports: [
        FormsModule,
        MatFormField,
        MatLabel,
        ReactiveFormsModule,
        MatOption,
        MatSelect,
        FichePropsectComponent,
        AgGridAngular,
        SearchBarComponent,
        LoaderLogoComponent
    ],
    templateUrl: './recherche-prospects.component.html',
    styleUrl: './recherche-prospects.component.sass'
})
export class RechercheProspectsComponent implements OnInit, OnDestroy {

    constructor(private rechercheProspectsService: RechercheProspectsService, private suiviProspectService: SuiviProspectsService, private historiqueRecherchesService: HistoriqueRecherchesService) {
    }

    historiqueResultatRecherche = this.historiqueRecherchesService._historiqueResultatsRecherches$
    _selectedFiche$ = this.historiqueRecherchesService._selectedFiche$

    view: WritableSignal<'recherche' | 'containerFiche'> = this.rechercheProspectsService.view;
    plateformeControl: FormControl = this.rechercheProspectsService.plateformeControl;
    listeDepartements: WritableSignal<any> = this.rechercheProspectsService.listeDepartements;
    listeActivites: WritableSignal<any> = this.rechercheProspectsService.listeActivites;
    listeStatus: WritableSignal<any> = this.rechercheProspectsService.listeStatus
    filterDepartementsCtrl: FormControl = new FormControl(null);
    rechercheAvanceeProspectsForm = this.rechercheProspectsService.rechercheAvanceeProspectsForm;

    isLoading: WritableSignal<any> = signal(true)
    searchLoading: WritableSignal<boolean> = this.rechercheProspectsService.searchLoading
    customLoadingOverlay = LoaderLogoAgGridComponent;

    localeTextFr = localeTextFr;
    subscriptionListeProspect !: Subscription

    gridProspects!: GridApi<any>;
    paginationPageSize: number = 20;

    displayTab: boolean = false;

    rowData: any[] = []
    defaultColDef: ColDef = {
        sortable: true,
        resizable: true,
    }
    gridOptions: GridOptions = {
        autoSizeStrategy: {
            type: 'fitGridWidth',
        },
        suppressCellFocus: true,
    }
    colDefs: ColDef[] = [
        {
            field: "societe", headerName: "Société", lockPosition: "left", headerTooltip: "Société",
            cellClassRules: {
                'nota': (params) => params.data.plateforme == 'NOT',
                'ep': (params) => params.data.plateforme == 'EP',
                'nr': (params) => params.data.plateforme == 'NR',
                'ns': (params) => params.data.plateforme == 'NS',
            },
            cellRenderer: (params: any) => {
                return `<div class="pastille-prospect">${params.value}</div>`
            }
        },
        {
            field: "adresse_complete", headerName: "Adresse", lockPosition: "left", headerTooltip: "Adresse",
        },
        {
            field: "activite", headerName: "Activité", lockPosition: "left", headerTooltip: "Activité",
            valueFormatter: (params) => {
                if (params.value) {
                    return params.value.nom
                } else {
                    return ''
                }
            }
        },
        {
            field: "logiciel", headerName: "Logiciel", lockPosition: "left", headerTooltip: "Logiciel"
        },
        {
            field: "depuis",
            headerName: "Depuis",
            lockPosition: "left",
            headerTooltip: "depuis",
            valueFormatter: (params) => this.suiviProspectService.formatDate(params.value)
        }
    ]

    ngOnInit(): void {
        this.rechercheProspectsService.getListeDepartements()
        this.rechercheProspectsService.getListeActivites()
        this.rechercheProspectsService.getListeStatus()
        this.handleFilterDepartements()
        this.handleListeProspects()
    }

    handleFilterDepartements() {
        this.filterDepartementsCtrl.valueChanges.subscribe((v) => {
            document.querySelectorAll('.departement-option').forEach((element: Element) => {
                if (element.textContent?.includes(v)) {
                    element.classList.remove('d-none')
                } else {
                    element.classList.add('d-none')
                }
            })
        });
    }

    sendForm() {
        this.rechercheProspectsService.sendRechercheForm()
    }

    onGridReady(params: GridReadyEvent) {
        this.gridProspects = params.api;
    }

    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
    }

    onRowDoubleCLiked(event: any) {
        const idProspect = event.data.id
        this.goToFicheProspect(event)
    }

    onFilterTextBoxChanged(event: any) {
        this.gridProspects.setGridOption('quickFilterText', event);
        this.gridProspects.setGridOption('includeHiddenColumnsInQuickFilter', true);
    }

    addDataToAgGrid(tabProspects: any) {
        this.isLoading.set(true)
        const tabIntermerdiaire: any [] = []
        if (tabProspects && tabProspects.length > 0) {
            tabProspects.map((prospect: any) => {
                tabIntermerdiaire.push({
                    id: prospect.id,
                    plateforme: prospect.plateforme.libelle,
                    societe: prospect.societe,
                    adresse_complete: prospect.adresse + '-' + prospect.cp + '-' + prospect.ville,
                    adresse: prospect.adresse,
                    cp: prospect.cp,
                    ville: prospect.ville,
                    activite: prospect.activite,
                    depuis: prospect.created_at,
                    logiciel: prospect.logiciel ?? 'le logiciel',
                    suivi_statut_prospect: prospect.suiviStatutProspects,
                    statut_prospect: prospect.statut,
                    nom_dirigeant: prospect.nom_dirigeant,
                    prenom_dirigeant: prospect.prenom_dirigeant,
                    masque: prospect.masque,
                    informations_complementaires: prospect.informations_complementaires,
                    email: prospect.email,
                    telephone: prospect.telephone,

                })
            });
            this.displayTab = true

        }
        this.rowData = [...tabIntermerdiaire]

        this.isLoading.set(false)
    }


    goToFicheProspect(event: any) {
        const prospect = event.data
        prospect.type = 'prospect'
        const doublon = this.checkDoublonProspect(prospect.id)
        if (doublon !== -1) {
            this._selectedFiche$.next(this.historiqueResultatRecherche.getValue()[doublon])
        } else {
            this.historiqueResultatRecherche.next(this.historiqueResultatRecherche.getValue().concat(prospect))
            this._selectedFiche$.next(this.historiqueResultatRecherche.getValue()[this.historiqueResultatRecherche?.getValue().length - 1])
        }
        this.rechercheProspectsService.setView("containerFiche")
    }


    checkDoublonProspect(valueToCompare: any) {
        const tableauHistorique = this.historiqueResultatRecherche.getValue()
        let doublon: number = -1;
        tableauHistorique.map((v, index) => {
            if (v.type == 'prospect' && v.id == valueToCompare) {
                doublon = index
            }
        })
        return doublon
    }

    handleListeProspects() {
        this.subscriptionListeProspect = this.rechercheProspectsService.listeProspects$.subscribe((tabProspects: any) => {
            if (tabProspects) {
                this.addDataToAgGrid(tabProspects)
            }
        })
    }

    ngOnDestroy(): void {
        this.subscriptionListeProspect.unsubscribe()
    }
}
