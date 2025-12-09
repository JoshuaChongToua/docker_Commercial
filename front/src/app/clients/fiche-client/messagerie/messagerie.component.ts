import {Component, effect, Input, OnInit, signal, ViewEncapsulation, WritableSignal} from '@angular/core';
import {MessagerieService} from "./services/messagerie.service";
import {Observable} from "rxjs";
import {AsyncPipe, NgClass} from "@angular/common";
import {ColDef, GridApi, GridOptions, GridReadyEvent} from "ag-grid-community";
import {AgGridAngular} from "ag-grid-angular";
import {localeTextFr} from "../../../utils/translation/localTextFr";
import {FormsModule, ReactiveFormsModule} from "@angular/forms";
import {RefreshComponentComponent} from "../../../shared/components/refresh-component/refresh-component.component";
import {Conversation} from "../../../shared/interfaces/conversation.interface";
import {SingleConversationComponent} from "./single-conversation/single-conversation.component";
import {MatDialog} from "@angular/material/dialog";
import {NewConversationComponent} from "./new-conversation/new-conversation.component";
import {Service} from "../../../shared/interfaces/service.interface";
import {CustomBtnAgGridComponent} from "../../../shared/components/custom-btn-ag-grid/custom-btn-ag-grid.component";
import {SearchBarComponent} from "../../../shared/components/search-bar/search-bar.component";
import {LoaderLogoComponent} from '../../../shared/components/loader-logo/loader-logo.component';
import {TopBarService} from '../../../top-bar/services/top-bar.service';
import { LoginService } from '../../../login/services/login-service.service';
import { UserCommercial } from '../../../shared/interfaces/userCommercial.interface';

@Component({
    selector: 'app-messagerie',
    standalone: true,
    imports: [
        AsyncPipe,
        AgGridAngular,
        FormsModule,
        RefreshComponentComponent,
        ReactiveFormsModule,
        NgClass,
        SingleConversationComponent,
        LoaderLogoComponent,
        SearchBarComponent
    ],
    templateUrl: './messagerie.component.html',
    styleUrl: './messagerie.component.sass',
    encapsulation: ViewEncapsulation.None,
})
export class MessagerieComponent implements OnInit {


    constructor(private messagerieService: MessagerieService, private dialog: MatDialog, private topBarService: TopBarService, private loginService: LoginService) {
        this.context = {
            componentParent: this
        }
        effect(() => {
            console.log(this.selectionnedConv())
        });
    }

    listeDesConversations$: Observable<Conversation[]> = this.messagerieService.listeDesConversations$
    listeGlobaleDesConversations$: Observable<Conversation[]> = this.messagerieService.listeGlobaleDesConversations$
    listeDesConversationsLoadinng = this.messagerieService.listeDesConversationsLoading
    bricolage: WritableSignal<number> = signal(1)
    userConnected: Observable<UserCommercial | null> = this.loginService.userConnected$

    @Input() client!: any;
    @Input() isGlobaleMessagerie!: boolean

    rowData!: any[]
    gridConversations!: GridApi<any>
    context !: any
    protected readonly localeTextFr = localeTextFr;
    filteredData !: any[]
    selectionnedConv: WritableSignal<Conversation | null> = this.messagerieService.selectionnedConv
    view: 'single-conversation-view' | 'all-conversation-view' = 'all-conversation-view'

    heightAgGrid!: string

    filters: { [key: string]: boolean } = {
        'service_commercial': false,
        'assistance': false,
        'service_urbanisme': false,
        'service_comptabilite': false,
        'service_erp': false
    }

    filterRead = 'all'

    defaultColDef: ColDef = {
        sortable: true,
        filter: true,
        resizable: true,
    }

    gridOptions: GridOptions = {
        autoSizeStrategy: {
            type: 'fitGridWidth',
        },
        detailRowAutoHeight: true,
        suppressCellFocus: true,
        getRowClass: (params) => {
            if (params.data.luByCommercial) {
                return 'read'
            } else {
                return 'unread'
            }
        },
        tooltipShowDelay: 200,
        tooltipHideDelay: 2000,
        scrollbarWidth: 16

    }
    paginationPageSize: number = 20;
    listeServices$: Observable<Service[]> = this.messagerieService.listeDesServices$

    /**
     * Définition des colonnes pour une grille de données.
     *
     * @type {Array.<ColDef>}
     *
     * @description
     * Cet objet représente la configuration des colonnes pour une grille de données.
     * Chaque colonne est définie par des propriétés telles que le champ à afficher, le nom d’en-tête à utiliser,
     * des options de personnalisation de l’affichage ou des règles pour la mise en forme conditionnelle.
     *
     * Structure des colonnes :
     * - `service`: Affiche les informations de service avec des styles conditionnels et un rendu personnalisé.
     * - `titre`: Affiche le sujet/domaine associé.
     * - `updated_at`: Montre la date de mise à jour, rendue sous un format personnalisé.
     * - `updated_hour`: Indique l'heure de mise à jour, rendue sous un format personnalisé.
     * - `nb_messages`: Indique le nombre de messages avec une largeur définie.
     * - `user`: Affiche l'information de l'utilisateur associé (comme l'email).
     * - `luByCommercial`: Indique si un message a été lu via un composant personnalisé.
     */
    colDefs: ColDef[] = [
        {
            field: "service", headerName: "Service", lockPosition: "left", headerTooltip: "Service",
            cellRenderer: (value: any) => {
                return `
                <span class="libelle-service">
                    <span class="pastille"></span>
                    ${value.value.libelle}
                </span>
                `
            },
            cellClassRules: {
                'jaune': (params) => params.value.slug == 'assistance',
                'vert': (params) => params.value.slug == 'service_commercial',
                'violet': (params) => params.value.slug == 'service_urbanisme',
                'rouge': (params) => params.value.slug == 'service_comptabilite',
                'bleu': (params) => params.value.slug == 'service_erp',
            }
        },
        {field: "titre", headerName: "Sujet", lockPosition: "left", headerTooltip: "Sujet"},
        {
            field: "updated_at",
            headerName: "Date",
            lockPosition: "left",
            headerTooltip: "Date",
            sortable: true,
            sort: "desc",
            cellRenderer: (value: any) => {
                return `
                    <span class='updated-date ${value.value}'>${this.formatageDate(value.value)}</span>
                    `
            },
        },
        {
            field: "updated_hour", headerName: "Heure", lockPosition: "left", headerTooltip: "Heure",
            cellRenderer: (value: any) => {
                return `
                    <span class='updated-date'>${this.formatageHeure(value.value)}</span>
                    `
            },

        },
        {
            field: "nb_messages",
            headerName: "Nb messages",
            lockPosition: "left",
            headerTooltip: "Nb messages",
            width: 80
        },
        {
            field: "user", headerName: "Utilisateur", lockPosition: "left", headerTooltip: "Utilisateur",
            cellRenderer: (value: any) => {
                return `
                    <span class='utilisateur'>${value.value.email}</span>
                    `
            },
        },
        {
            field: "luByCommercial", headerName: "Lu", lockPosition: "left", headerTooltip: "Lu", maxWidth: 80,
            cellRendererSelector: (value: any) => {
                return {
                    component: CustomBtnAgGridComponent,
                    params: {
                        customAction: 'isRead',
                        customName: value.value ? 'read' : 'unread',
                        customClass: value.value ? 'read' : 'unread'
                    }
                }
            }
        },
    ]

    /**
     * Méthode appelée au moment de l'initialisation du composant.
     * Configure la hauteur de la grille Ag-Grid en fonction de la variable `isGlobaleMessagerie`.
     * Enclenche les appels nécessaires pour récupérer les conversations ou les services,
     * et ajoute des données à la grille Ag-Grid.
     *
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    ngOnInit() {
        if (this.isGlobaleMessagerie) {
            this.heightAgGrid = '60vh'
            // this.getAllConversations()
        } else {
            this.heightAgGrid = '45vh'
            this.getConversationEtude()
        }

        this.messagerieService.getListeDesServices()
        this.addDataToAgGrid()


    }

    /**
     * Récupère la conversation liée à l'étude actuelle du client.
     *
     * Cette méthode utilise le service de messagerie pour récupérer
     * les données de la conversation associée à l'ID de l'étude du client.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    getConversationEtude() {
        this.messagerieService.getConversationEtude(this.client.etude.id)
    }

    /**
     * Récupère toutes les conversations disponibles via le service de messagerie.
     *
     * @return {Promise<Array>} Une promesse qui se résout avec un tableau de conversations.
     */
    getAllConversations() {
        this.messagerieService.getAllConversations()
    }

    /**
     * Cette méthode est appelée lorsque la grille est prête à être utilisée.
     *
     * @param {GridReadyEvent} params - Un objet contenant les détails de l'événement de préparation de la grille, notamment l'API de la grille.
     * @return {void} Ne retourne rien.
     */
    onGridReady(params: GridReadyEvent) {
        this.gridConversations = params.api;
    }

    // Redimensionne les colonnes du tableau une fois la data chargé pour qu'elles s'adaptent à la taille de la fenêtre
    /**
     * Méthode appelée lorsque les données sont rendues pour la première fois dans la grille.
     *
     * @param {Object} params - Paramètres fournis par l'API de la grille, comprenant l'API et d'autres métadonnées.
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
    }

    /**
     * Ajoute des données à un tableau Ag-Grid à partir d'une liste de conversations.
     * Cette méthode gère les données globales ou locales en fonction de l'état de la messagerie.
     *
     * Les données sont transformées pour inclure des propriétés spécifiques telles que l'ID,
     * le service, le titre, les horodatages, le nombre de messages, et des indicateurs de lecture.
     *
     * @return {void} Cette méthode ne retourne aucune valeur. Les données transformées
     * sont assignées aux propriétés internes `rowData` et `filteredData`.
     */
    addDataToAgGrid() {
        const processConversations = (conversations: Conversation[]) => {
            this.rowData = [];
            this.filteredData = [];
            for (const conv of conversations) {
                this.rowData.push({
                    id: conv.id,
                    service: conv.service,
                    titre: conv.titre,
                    created_at: new Date(conv.created_at),
                    updated_at: new Date(conv.updated_at),
                    updated_hour: new Date(conv.updated_at),
                    nb_messages: conv.messages.length,
                    messages: conv.messages,
                    user: conv.user,
                    luByUser: conv.lu,
                    luByCommercial: conv.luByCommercial,
                    etude: conv.user.etude.id
                });
            }
            this.filteredData = [...this.rowData];
        };

        if (this.isGlobaleMessagerie) {
            this.listeGlobaleDesConversations$.subscribe((conversations: Conversation[]) => {
                console.log('j ai encore emis une valeur');
                processConversations(conversations);
                if(this.loginService.userConnected$  ){

                }
                if (this.selectionnedConv()) {
                    if (this.selectionnedConv()!.id == conversations[0].id) {
                        this.selectionnedConv.set(conversations[0])
                    }
                }
            })

        } else {
            this.listeDesConversations$.subscribe((conversations: Conversation[]) => {
                processConversations(conversations)
                if (this.selectionnedConv()) {
                    if (this.selectionnedConv()!.id == conversations[0].id) {
                        this.selectionnedConv.set(conversations[0])
                    }
                }
            });

        }
    }

    /**
     * Formate une date en une chaîne de caractères lisible selon les paramètres locaux.
     *
     * @param {Date} date - L'objet Date à formater.
     * @return {string} La date formatée sous forme de chaîne de caractères selon les paramètres locaux.
     */
    formatageDate(date: Date) {
        return new Date(date).toLocaleDateString()
    }

    /**
     * Formate une date en une chaîne représentant l'heure au format "HH:mm".
     *
     * @param {Date} date - La date à formater.
     * @return {string} Une chaîne contenant l'heure formatée en heures et minutes.
     */
    formatageHeure(date: Date) {
        return new Date(date).toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'})
    }

    /**
     * Rafraîchit la liste des conversations en fonction du contexte de messagerie.
     * Si la messagerie est globale, elle recharge la liste globale des conversations.
     * Sinon, elle recharge la liste des conversations relatives à une étude spécifique.
     *
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    refreshListeConversations() {
        if (this.isGlobaleMessagerie) {
            this.messagerieService.refreshListeGloableConversations()
        } else {
            this.messagerieService.refreshListeConversations(this.client.etude.id)
        }
    }

    /**
     * Méthode appelée lorsqu'il y a un changement dans la zone de texte de filtre.
     * Met à jour l'option 'quickFilterText' de la grille basée sur l'événement passé.
     *
     * @param {any} event - L'événement déclenché par le changement dans la zone de texte de filtre.
     * @return {void} Ne retourne aucune valeur.
     */
    onFilterTextBoxChanged(event: any) {
        this.gridConversations.setGridOption('quickFilterText', event);
    }

    /**
     * Met à jour les données filtrées en fonction des services sélectionnés.
     *
     * Cette méthode vérifie quels filtres sont activés dans l'application,
     * puis applique ces filtres pour produire un ensemble de données filtrées.
     * Si aucun filtre n'est actif, toutes les données disponibles sont affichées.
     *
     * @return {void} Ne retourne rien, modifie uniquement l'état interne de l'objet.
     */
    onFilterServiceChange() {
        this.filterRead = 'all'
        const activeFilters = Object.keys(this.filters).filter(
            (key) => this.filters[key]
        );
        if (activeFilters.length === 0) {
            // Si aucun filtre n'est actif, afficher toutes les données
            this.filteredData = [...this.rowData];
        } else {
            // Filtrer les données en fonction des services cochés
            this.filteredData = this.rowData.filter((row) => {
                return activeFilters.includes(row.service.slug)
            });
        }
    }

    /**
     * Méthode invoquée lorsque le filtre de lecture/non-lecture change.
     * Elle réinitialise le service de filtres et met à jour les données filtrées
     * en fonction du paramètre de filtre sélectionné :
     * - Si le filtre est défini sur "all", toutes les données sont affichées.
     * - Si le filtre est défini sur "unread", seules les lignes non lues
     *   (où `luByCommercial` est égal à `false`) sont affichées.
     *
     * @return {void} Ne retourne rien. Met simplement à jour les données filtrées.
     */
    onFilterReadUnreadChange() {
        this.reinitialiseFilterService()
        if (this.filterRead == 'all') {
            this.filteredData = [...this.rowData]
        } else if (this.filterRead == 'unread') {
            this.filteredData = this.rowData.filter((row) => row.luByCommercial == false)
        }
    }

    /**
     * Méthode appelée lorsqu'une ligne est double-cliquée.
     *
     * @param {any} event - L'événement déclenché par le double clic sur une ligne de la table, contenant les données associées.
     * @return {void} - Aucun retour de valeur.
     */
    onRowDoubleCLiked(event: any) {
        this.selectionnedConv.set(event.data)
        this.switchToSingleConvView()
        const messagerieContext = this.isGlobaleMessagerie ? 'globale' : 'ficheClient'
        console.log(event)
        this.messagerieService.markAsRead(event.data.id, event.data.etude, messagerieContext).subscribe({
            next: (v: any) => {
                if (this.isGlobaleMessagerie) {
                    // this.refreshListeConversations()
                    const conv = this.filteredData.find((e) => e.id == v.conversationId)
                    if (conv) {
                        conv.luByCommercial = true
                        this.initNombreMessages()
                    }
                } else {
                    const conv = this.filteredData.find((e) => e.id == v.conversationId)
                    conv.luByCommercial = true
                    console.log('jhohoh')
                    // this.refreshListeConversations()
                    this.initNombreMessages()
                }

            },
            error: (e: Error) => {
                console.log(e.message)
            }
        })
    }

    /**
     * Modifie la vue actuelle pour basculer en mode "vue conversation unique".
     *
     * @return {void} Ne retourne rien.
     */
    switchToSingleConvView() {
        this.view = 'single-conversation-view'
    }

    /**
     * Change la vue actuelle pour afficher toutes les conversations.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    switchToAllConvView() {
        this.view = 'all-conversation-view'
    }

    /**
     * Ouvre une nouvelle fenêtre de dialogue pour démarrer une nouvelle conversation.
     * La fenêtre utilise le composant `NewConversationComponent` et transmet les données
     * nécessaires, notamment l'objet client associé.
     *
     * @return {void} Ne retourne aucune valeur. Lance une nouvelle fenêtre de dialogue.
     */
    openNewConversation() {
        this.dialog.open(NewConversationComponent, {
            maxHeight: '95vh',
            data: {
                client: this.client,
            }
        })
    }

    /**
     * Réinitialise le service de filtres en mettant tous les filtres à false.
     *
     * @return {void} Ne retourne rien.
     */
    reinitialiseFilterService() {
        Object.keys(this.filters).forEach(key => this.filters[key] = false)
    }

    initNombreMessages() {
        this.topBarService.getNbMeassagesSemaineGlissanteInit().subscribe(
            (n: any) => {
                this.topBarService.compteurNotif.set(n)
            })
    }

}
