import {Component, Input, OnDestroy, OnInit, signal, WritableSignal} from '@angular/core';
import {AlertesCommentairesRdvService} from "./services/alertes-commentaires-rdv.service";
import {combineLatest, Observable, startWith, Subscription} from "rxjs";
import {
    ColDef,
    GridApi,
    GridOptions,
    GridReadyEvent,
    IsFullWidthRowParams,
} from "ag-grid-community";
import {AgGridAngular} from "ag-grid-angular";
import {localeTextFr} from "../../../utils/translation/localTextFr";
import {
    CardAlerteRdvCommentaireAgGridComponent
} from "./card-alerte-rdv-commentaire-ag-grid/card-alerte-rdv-commentaire-ag-grid.component";
import {SearchBarComponent} from "../../../shared/components/search-bar/search-bar.component";
import {ReactiveFormsModule} from "@angular/forms";
import {
    ConfirmationDialogComponent
} from "../../../shared/components/confirmation-dialog/confirmation-dialog.component";
import {MatDialog} from "@angular/material/dialog";
import {ToolsService} from "../../../shared/services/tools/tools.service";
import {ReportAlerteComponent} from "./report-alerte/report-alerte.component";
import {LoaderLogoAgGridComponent} from "../../../shared/components/loader-logo-ag-grid/loader-logo-ag-grid.component";
import {AlertesService} from "../../../dashboard/alertes/services/alertes.service";
import {ActivatedRoute, Router} from "@angular/router";
import {NgClass} from "@angular/common";
import {
    AjoutAlertesCommentairesRdvComponent
} from "./ajout-alertes-commentaires-rdv/ajout-alertes-commentaires-rdv.component";
import {EditCommentaireComponent} from "./edit-commentaire/edit-commentaire.component";
import {ShowEventComponent} from "../../../dashboard/agenda/show-event/show-event.component";

@Component({
    selector: 'app-alertes-commentaires-rdv',
    standalone: true,
    imports: [
        AgGridAngular,
        SearchBarComponent,
        ReactiveFormsModule,
        NgClass,
    ],
    templateUrl: './alertes-commentaires-rdv.component.html',
    styleUrl: './alertes-commentaires-rdv.component.sass'
})
export class AlertesCommentairesRdvComponent implements OnInit, OnDestroy {

    @Input() contextChargement !: 'global_alertes' | 'global_rdv' | 'client' | 'client_widget' | 'prospect' | 'prospect_widget'
    @Input() client !: any
    @Input() prospect!: any;

    constructor(private alerteRdvCommentairesServices: AlertesCommentairesRdvService, private dialog: MatDialog, private toolsService: ToolsService, private alerteService: AlertesService, private route: ActivatedRoute) {
        this.context = {
            componentParent: this
        }
    }

    context !: any
    allEtudes: WritableSignal<any> = this.alerteRdvCommentairesServices.allEtudes

    listeAlertesCommentairesRdv$: Observable<any> = this.alerteRdvCommentairesServices.showList$
    subscriptionlisteAlertesCommentairesRdv!: Subscription;
    filteredData: any[] = []
    rowData: any[] = []
    isLoading: WritableSignal<any> = signal(true)

    rowHeightCustom = 210
    gridAlertesCommentairesRdv!: GridApi<any>;
    fullWidthCellRenderer: any = CardAlerteRdvCommentaireAgGridComponent

    filterType = this.alerteRdvCommentairesServices.filterType
    filterServices = this.alerteRdvCommentairesServices.filterServices
    filterEcheance = this.alerteRdvCommentairesServices.filterEcheance

    gridOptions: GridOptions = {
        autoSizeStrategy: {
            type: 'fitGridWidth',
        },
        suppressCellFocus: true,
    }

    customLoadingOverlay = LoaderLogoAgGridComponent

    defaultColDef: ColDef = {
        sortable: true,
        resizable: true,
    }
    protected readonly localeTextFr = localeTextFr;
    paginationPageSize: number = 20;

    colDefs: ColDef[] = [
        {
            field: "type", headerName: "Type", lockPosition: "left", headerTooltip: "Type",
        },
        {
            field: "sujet", headerName: "Sujet", lockPosition: "left", headerTooltip: "Sujet",
        },
        {
            field: "date_alerte", headerName: "Date", lockPosition: "left", headerTooltip: "Date alerte",
            getQuickFilterText: (params: any) => {
                return this.alerteRdvCommentairesServices.formatDate(params.value);
            }
        },
        {
            field: "date_creation", headerName: "Création", lockPosition: "left", headerTooltip: "Date création",
            getQuickFilterText: (params: any) => {
                return this.alerteRdvCommentairesServices.formatDate(params.value);
            }
        },
        {
            field: "commentaire",
            headerName: "Commentaire",
            lockPosition: "left",
            headerTooltip: "Commentaire",
        },
        {
            field: "client", headerName: "Client", lockPosition: "left", headerTooltip: "Client",
        },
        {
            field: "cree_par", headerName: "Cree par", lockPosition: "left", headerTooltip: "Crée(e) par"
        },
        {
            field: "categorie", headerName: "Catégorie", lockPosition: "left", headerTooltip: "categorie", hide: true,
            getQuickFilterText: (params: any) => {
                return params.value;
            }
        }
    ]

    ngOnInit(): void {
        this.handleContextChargement()
        if (this.contextChargement == 'global_alertes' || this.contextChargement == 'global_rdv') {
            this.getEtudes()
        }
        this.handleFilters()
    }

    getAllData() {
        if (this.contextChargement == 'global_alertes') {
            this.alerteRdvCommentairesServices.getAllAlertesForOneYear()
        } else if (this.contextChargement == 'global_rdv') {
            this.alerteRdvCommentairesServices.getAllRdvForOneYear()
        } else if (this.contextChargement == 'prospect' || this.contextChargement == 'prospect_widget') {
            this.alerteRdvCommentairesServices.getAlertesCommentairesRdvForProspect(this.prospect.id)
            this.addDataToAgGrid()
        } else {
            this.alerteRdvCommentairesServices.getAlertesCommentairesRdvForClient(this.client.etude.id, this.client.plateforme)
            this.addDataToAgGrid()

        }
    }

    getEtudes() {
        this.alerteRdvCommentairesServices.getAllEtudes().subscribe(
            (etudes: any) => {
                this.allEtudes.set(etudes)
                this.addDataToAgGrid()
            }
        )
    }

    onGridReady(params: GridReadyEvent) {
        this.gridAlertesCommentairesRdv = params.api;
    }

    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
    }

    onRowDoubleCLiked($event: any) {
        const plateformeClient = $event.data.plateforme_client;
        let prospect = false
        const idClient = $event.data.id_client ? $event.data.id_client : $event.data.prospect_id;
        if ($event.data.prospect_id) {
            prospect = true
        }
        this.alerteService.goToFicheClient(plateformeClient, idClient, prospect)
    }

    addDataToAgGrid() {
        this.subscriptionlisteAlertesCommentairesRdv = this.listeAlertesCommentairesRdv$.subscribe((liste: any) => {

            if (liste) {
                this.rowData = []
                for (const [key, value] of Object.entries(liste)) {
                    const itemListe = value as any
                    let client = null
                    if (itemListe.prospect) {
                        client = itemListe.prospect.societe
                    } else {
                        if (this.contextChargement == 'client' || this.contextChargement == 'client_widget') {
                            client = this.client.etude.societe
                        } else {
                            client = this.allEtudes()[itemListe.id_client]
                        }
                    }
                    const plateforme_client = (this.contextChargement == 'client' || this.contextChargement == 'client_widget') ?
                        this.client.plateforme : itemListe.plateforme_client?.libelle ?? 'Prospect'
                    this.rowData.push({
                        id: itemListe.id,
                        type: itemListe.type,
                        sujet: itemListe.sujet,
                        date_alerte: itemListe.date_report ?? itemListe.date_debut,
                        date_initiale: itemListe.date_debut,
                        date_fin: itemListe.date_fin ?? '',
                        email_client: itemListe.email_client ?? '',
                        est_reportee: itemListe.date_report ? true : false,
                        date_creation: itemListe.created_at,
                        commentaire: itemListe.commentaire,
                        client: client ?? '',
                        cree_par: itemListe.user ? itemListe.user.nom + ' ' + itemListe.user.prenom : 'Inconnu',
                        attribue_a: itemListe.attribue_a ?? '',
                        categorie: itemListe.categorie,
                        reporte_par: itemListe.reporte_par,
                        plateforme_client: plateforme_client ?? '',
                        id_client: itemListe.id_client ?? null,
                        jours_restants: itemListe.day_left,
                        etat: itemListe.etat,
                        prospect_id: itemListe.prospect?.id ?? null,
                    })
                }
                this.filteredData = [...this.rowData]
            }
        })
        this.isLoading.set(false)
    }

    handleContextChargement() {
        this.route.queryParamMap.subscribe(params => {
            const type = params.get('type');
            if (type == 'alertes') {
                this.contextChargement = 'global_alertes'
            } else if (type == 'rdv') {
                this.contextChargement = 'global_rdv'
            }
            this.getAllData()
        });
    }

    onFilterTextBoxChanged(event: any) {
        this.gridAlertesCommentairesRdv.setGridOption('quickFilterText', event);
        this.gridAlertesCommentairesRdv.setGridOption('includeHiddenColumnsInQuickFilter', true);
    }

    resetRadio() {
        this.filterEcheance.reset()
    }

    isFullWidthRow: (params: IsFullWidthRowParams) => boolean = (
        params: IsFullWidthRowParams,
    ) => {
        return true;
    };


    handleFilters() {
        combineLatest([
            this.filterType.valueChanges.pipe(startWith(this.filterType.value)),
            this.filterServices.valueChanges.pipe(startWith(this.filterServices.value)),
            this.filterEcheance.valueChanges.pipe(startWith(this.filterEcheance.value))
        ]).subscribe(([typeFilter, serviceFilter, echeanceFilter]) => {
            this.applyFilters(typeFilter, serviceFilter, echeanceFilter);
        });
    }

    applyFilters(typeFilter: any, serviceFilter: any, echeanceFilter: any) {
        let filtered = this.rowData;

        // --- Filtre TYPE ---
        const activeTypes: string[] = [];
        if (typeFilter?.alertes) activeTypes.push('alertes');
        if (typeFilter?.commentaires) activeTypes.push('commentaires');
        if (typeFilter?.rdv) activeTypes.push('rdv');
        if (activeTypes.length > 0) {
            filtered = filtered.filter((e: any) => activeTypes.includes(e.type));
        }

        // --- Filtre SERVICES ---
        const activeServices: string[] = [];
        if (serviceFilter?.commercial) activeServices.push('commercial');
        if (serviceFilter?.assistance) activeServices.push('assistance');
        if (serviceFilter?.comptabilite) activeServices.push('comptabilite');
        if (activeServices.length > 0) {
            filtered = filtered.filter((e: any) => activeServices.includes(e.categorie));
        }

        // --- Filtre ÉCHÉANCE ---
        if (echeanceFilter) {
            const now = new Date();
            const todayUTC = Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate());
            const tomorrowUTC = Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate() + 1);

            switch (echeanceFilter) {
                case 'before':
                    filtered = filtered.filter(value => {
                        if (value.type == 'commentaires') {
                            return false
                        }
                        const date = value.type == 'alertes' ? new Date(value.date_alerte).getTime() : new Date(value.date_initiale).getTime();
                        return date < todayUTC;
                    });
                    break;
                case 'today':

                    filtered = filtered.filter(value => {
                        if (value.type == 'commentaires') {
                            return false
                        }
                        const date = value.type == 'alertes' ? new Date(value.date_alerte).getTime() : new Date(value.date_initiale).getTime();
                        return date >= todayUTC && date < tomorrowUTC;
                    });
                    break;
                case 'after':
                    filtered = filtered.filter(value => {
                        if (value.type == 'commentaires') {
                            return false
                        }
                        const date = value.type == 'alertes' ? new Date(value.date_alerte).getTime() : new Date(value.date_initiale).getTime();
                        return date > tomorrowUTC;
                    }).sort((a, b) => {
                        const dateA = a.type == 'alertes' ? new Date(a.date_alerte).getTime() : new Date(a.date_initiale).getTime();
                        const dateB = b.type == 'alertes' ? new Date(b.date_alerte).getTime() : new Date(b.date_initiale).getTime();
                        return dateA - dateB;
                    });
                    break;
            }
        }

        this.filteredData = filtered;
    }

    marquerAlerteCommeTraitee(alerte: any) {
        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: "Confirmer le traitement de l'alerte",
                message: 'Êtes vous certains de vouloir traiter cette alerte ?',
                btnOkText: 'Traiter',
                btnCancelText: 'Annuler'
            }
        }).afterClosed().subscribe((confirmed: boolean) => {
            if (confirmed) {
                this.alerteRdvCommentairesServices.traitementAlerte(alerte).subscribe({
                    next: () => {
                        this.toolsService.openSnackBar('success', 'la modification a bien été pris en compte')
                        this.rowData = this.rowData.filter((e) => e.id !== alerte.id)
                        this.handleFilters()
                    },
                    error: (e) => {
                        this.toolsService.openSnackBar('error', e.message)
                    }
                })
            }
        })
    }


    openDialogAjout(): void {
        this.dialog.open(AjoutAlertesCommentairesRdvComponent, {
            width: '700px',
            maxHeight: '95vh',
            height: 'auto',
            data: {
                client: this.client,
                prospect: this.prospect,
                contextChargement: this.contextChargement,
            }
        });
    }

    openEditCommentaire(commentaire: any) {
        this.dialog.open(EditCommentaireComponent, {
            data: {
                commentaire,
                contextChargement: this.contextChargement
            },
            width: '600px',
            maxHeight: '95vh'
        })
    }

    openEditRdv(event: any) {
        const data_event = {
            type: event.type,
            root_data: {
                ...event,
                date_debut: event.date_initiale,
                plateforme_client: {libelle: event.plateforme_client},
            },
            contextChargement: this.contextChargement
        }
        this.dialog.open(ShowEventComponent, {
            width: '600px',
            maxHeight: '95vh',
            data: data_event
        })
    }

    reporterAlerte(alerte: any) {
        this.dialog.open(ReportAlerteComponent, {
            data: {
                alerte: alerte,
                contextChargement: this.contextChargement
            },
            maxHeight: '95vh',
            width: '600px',
        })
    }

    ngOnDestroy(): void {
        this.alerteRdvCommentairesServices._showList$.next(null)
        this.subscriptionlisteAlertesCommentairesRdv.unsubscribe()
        this.filterType.reset()
        this.filterServices.reset()
        this.filterEcheance.reset()
    }
}
