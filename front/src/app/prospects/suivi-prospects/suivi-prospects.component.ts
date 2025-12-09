import {Component, effect, OnDestroy, OnInit, signal, WritableSignal} from '@angular/core';
import {SuiviProspectsService} from "./services/suivi-prospects.service";
import {FormControl, ReactiveFormsModule} from "@angular/forms";
import {AsyncPipe, NgClass, NgStyle} from "@angular/common";
import {ColDef, GridApi, GridOptions, GridReadyEvent} from "ag-grid-community";
import {AgGridAngular} from "ag-grid-angular";
import {LoaderLogoAgGridComponent} from "../../shared/components/loader-logo-ag-grid/loader-logo-ag-grid.component";
import {localeTextFr} from "../../utils/translation/localTextFr";
import {Observable, Subscription} from "rxjs";
import {SearchBarComponent} from "../../shared/components/search-bar/search-bar.component";
import {RechercheProspectsService} from "../recherche-prospects/services/recherche-prospects.service";
import {HistoriqueRecherchesService} from "../../top-bar/historiques-fiches/services/historique-recherches.service";

@Component({
    selector: 'app-suivi-prospects',
    standalone: true,
    imports: [
        ReactiveFormsModule,
        NgClass,
        NgStyle,
        AgGridAngular,
        SearchBarComponent,
        AsyncPipe,

    ],
    templateUrl: './suivi-prospects.component.html',
    styleUrl: './suivi-prospects.component.sass'
})
export class SuiviProspectsComponent implements OnInit, OnDestroy {

    constructor(private suiviProspectService: SuiviProspectsService, private historiqueRecherchesService: HistoriqueRecherchesService, private rechercheProspectsService: RechercheProspectsService) {
    }

    historiqueResultatRecherche = this.historiqueRecherchesService._historiqueResultatsRecherches$
    _selectedFiche$ = this.historiqueRecherchesService._selectedFiche$

    ongletSelected: FormControl = this.suiviProspectService.ongletSelected
    compteurStatut: Observable<any> = this.suiviProspectService.compteurStatus$

    rowData: any = []
    subscriptionListeProspect!: Subscription;

    isLoading: WritableSignal<boolean> = this.suiviProspectService.isLoading

    gridProspects!: GridApi<any>;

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

    customLoadingOverlay = LoaderLogoAgGridComponent;
    localeTextFr = localeTextFr;
    paginationPageSize: number = 20;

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
        this.suiviProspectService.getCountProspectsByStatus()
        this.suiviProspectService.getAllProspects()
        this.handleNavONglets()
        this.addDataToAgGrid()
    }

    handleNavONglets() {
        this.ongletSelected.valueChanges.subscribe(() => {
            this.suiviProspectService.getAllProspects()
        })
    }

    onGridReady(params: GridReadyEvent) {
        this.gridProspects = params.api;
    }

    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
    }

    onRowDoubleCLiked($event: any) {
        this.goToFicheProspect($event)
    }

    onFilterTextBoxChanged(event: any) {
        this.gridProspects.setGridOption('quickFilterText', event);
        this.gridProspects.setGridOption('includeHiddenColumnsInQuickFilter', true);
    }

    addDataToAgGrid() {
        this.isLoading.set(true)
        this.subscriptionListeProspect = this.suiviProspectService.listeProspects$.subscribe((tabProspects: any) => {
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
                    })
                });

            }
            this.rowData = [...tabIntermerdiaire]
        })
        this.isLoading.set(false)
    }

    //TODO voir un jour pour refactoriser les 2 fonctions dupliquées en evitant les references circulaires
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

    ngOnDestroy(): void {
        this.subscriptionListeProspect.unsubscribe();
    }

}
