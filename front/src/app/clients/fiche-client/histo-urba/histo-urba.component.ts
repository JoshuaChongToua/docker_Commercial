import {Component, Input} from '@angular/core';
import {MatDialog} from "@angular/material/dialog";
import {FormsModule, ReactiveFormsModule} from "@angular/forms";
import {ColDef, GridApi, GridOptions, GridReadyEvent} from "ag-grid-community";

import {PopUpComponent} from "../../../shared/components/pop-up/pop-up.component";
import {localeTextFr} from "../../../utils/translation/localTextFr";
import {HistoUrbaService} from "./services/histo-urba.service";
import {AgGridAngular} from "ag-grid-angular";
import {RefreshComponentComponent} from "../../../shared/components/refresh-component/refresh-component.component";
import {SearchBarComponent} from "../../../shared/components/search-bar/search-bar.component";

import {
    CustomBtnActionUrbaAgGridComponent
} from "../../../shared/components/custom-btn-action-urba-ag-grid/custom-btn-action-urba-ag-grid.component";
import {LoaderLogoComponent} from "../../../shared/components/loader-logo/loader-logo.component";
import {LoginService} from "../../../login/services/login-service.service";

@Component({
    selector: 'app-histo-urba',
    standalone: true,
    imports: [
        AgGridAngular,
        FormsModule,
        LoaderLogoComponent,
        ReactiveFormsModule,
        RefreshComponentComponent,
        SearchBarComponent
    ],
    templateUrl: './histo-urba.component.html',
    styleUrl: './histo-urba.component.sass'
})
export class HistoUrbaComponent {

    constructor(private histoUrbaService: HistoUrbaService, private dialog: MatDialog,  private loginService: LoginService) {
        this.context = {
            componentParent: this
        }
    }

    @Input() client!: any;
    rowData!: any[]
    IdClient!: number
    loadingUrbaListe = this.histoUrbaService.loadingUrbaListe
    context!: any
    userRoles: string[] = [];
    isAuthorized!: boolean
    userConnected$ = this.loginService.userConnected$;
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

    etatUrba = [
        'En traitement',
        'En traitement',
        'Terminé',
        'Annulé',
        'En traitement',
        'En traitement',
        'En traitement',
        'En traitement',
        'Tacite',
        'En traitement',
        'En traitement',
        'En traitement',
        'En traitement'
    ]

    /**
     * Définition des colonnes pour un tableau de données utilisant une grille AG-Grid.
     *
     * @type {ColDef[]}
     *
     * Les colonnes définies incluent des fonctionnalités spécifiques telles que:
     *
     * - 'creation' : Indique la date de création avec un "cellRenderer" personnalisé pour afficher la date au format désiré.
     * - 'generation' : Fournit la date de génération avec un affichage via "cellRenderer".
     * - 'pack' : Contient des informations liées au pack affichées sous forme de texte, avec une gestion des valeurs nulles.
     * - 'dossier' : Affiche la référence du dossier.
     * - 'adresse' : Affiche l'adresse liée à l'entrée de données.
     * - 'statut' : Montre le statut actuel dans un style visuel, avec des règles de classe CSS pour changer dynamiquement les couleurs en fonction de l'état du statut (En traitement, A terminer, Terminé, Annulé).
     * - 'type' : Spécifie le type avec une visualisation similaire à celle des statuts, utilisant les mêmes règles de couleur dynamique.
     * - 'telecharger' : Ajoute une fonctionnalité permettant le téléchargement d'un élément, avec une logique conditionnelle pour afficher un bouton personnalisé si l'état répond à une condition définie.
     * - 'annuler' : Fournit un bouton personnalisé avec des actions spécifiques pour annuler une opération.
     *
     * Chaque colonne peut inclure des fonctionnalités avancées comme les "renderers" personnalisés, les "selectors" pour les composants ou des règles pour les classes CSS.
     */
    colDefs: ColDef[] = [
        {
            field: "creation", headerName: "Création", lockPosition: "left", maxWidth: 140, sortable:true,
            sort:'desc',
            cellRenderer: (value: any) => {
                return `
                    <span class='date-creation'>${this.formatageDate(value.value)}</span>
                    `
            },
        },
        {
            field: "generation", headerName: "Génération", lockPosition: "left", maxWidth: 140,
            cellRenderer: (value: any) => {
                return `
                    <span class='date-generation'>${this.formatageDate(value.value)}</span>
                    `
            },
        },
        {
            field: "user_id", headerName: "Créateur", lockPosition: "left", maxWidth: 120,
            cellRenderer: (params: any) => {
                return `<span class="user_id">${params.value ?? 'inconnu'}</span>`
            },
        },
        {field: "dossier", headerName: "Dossier", lockPosition: "left", maxWidth: 140},
        {field: "adresse", headerName: "Adresse", lockPosition: "left", minWidth: 200},
        {
            field: "pack", headerName: "Pack", lockPosition: "left", maxWidth: 100,
            cellRenderer: (value: any) => {
                  console.log(value.value)
                if (value.value) {
                    return `
                        <span class='pack'>${value.value}</span>
                        `
                } else {
                    return ''
                }
            },
        },

        // {field: "nom", headerName: "Vendeur / Bailleur", lockPosition: "left"},
        {
            field: "statut", headerName: "Statut", lockPosition: "left", maxWidth: 140,
            cellRenderer: (value: any) => {

                return `<div class='urba status'>
                    <span class='libelle-status'>${value.value}</span>
                </div>`
            },
            cellClassRules: {
                'violet': (params) => params.value == 'En traitement',
                'orange': (params) => params.value == 'A terminer',
                'vert': (params) => params.value == 'Terminé' || params.value == 'Terminé',
                'rouge': (params) => params.value == 'Annulé',
            }
        },
        {
            field: "type", headerName: "Type", lockPosition: "left", maxWidth: 100,
            cellRenderer: (value: any) => {

                return `<div class='urba status'>
                    <span class='libelle-type'>${value.value}</span>
                </div>`
            }

        },

        {
            field: "actions",
            headerName: "Actions",
            lockPosition: "left",
            filter: false,
            minWidth: 350,
            resizable: true,
            cellRendererSelector: (params) => {
                return {
                    component: CustomBtnActionUrbaAgGridComponent,
                    params: {
                        customAction: 'annuler',
                        customName: 'Annuler',
                        customClass: 'annuler'
                    }
                }
            }
        } ,

    ]

    defaultColDef: ColDef = {
        sortable: true,
        filter: true,
        resizable: true,
    }

    paginationPageSize: number = 20;
    localeTextFr = localeTextFr
    gridHistoriqueUrba!: GridApi;
    gridOptions: GridOptions = {
        autoSizeStrategy: {
            type: 'fitGridWidth'
        },
        suppressCellFocus: true
    }

    /**
     * Méthode appelée lorsque la grille est prête à être utilisée.
     *
     * @param {GridReadyEvent} params L'événement contenant les informations nécessaires, incluant l'instance API de la grille.
     * @return {void} Ne retourne rien.
     */
    onGridReady(params: GridReadyEvent) {
        this.gridHistoriqueUrba = params.api;
        if(this.gridHistoriqueUrba){
            this.gridHistoriqueUrba.setColumnsVisible(["actions"], this.isAuthorized)
        }

    }

    // Redimensionne les colonnes du tableau une fois la data chargé pour qu'elles s'adaptent à la taille de la fenêtre
    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
    }

    /**
     * Filtre les éléments du tableau en fonction de la recherche
     *
     * @param event - Evenement d'écriture dans la barre de recherche
     */
    onFilterTextBoxChanged(event: any) {
        this.gridHistoriqueUrba.setGridOption('quickFilterText', event);
    }

    /**
     * Méthode Angular appelée au moment de l'initialisation du composant.
     * Elle exécute les actions suivantes :
     * - Récupère l'identifiant du client en appelant la méthode getIdClient.
     * - Charge toutes les données urbaines associées à la plateforme et à l'identifiant client à l'aide du service histoUrbaService.
     * - Ajoute les données récupérées à Ag-Grid à l'aide de la méthode addDataToAgGrid.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    ngOnInit() {
        this.getIdClient()
        this.histoUrbaService.getAllUrba(this.client.plateforme, this.IdClient)
        this.addDataToAgGrid()
        this.loginService.getConnectedUser();
        this.loginService.userConnected$.subscribe(user => {
            if (user) {
                this.userRoles = user.roles;
            }
        });
        /**
         * si l user a le role user la colonne Actions sera masquée dans  onGridReady
         */
        this.isAuthorized = ! this.hasAnyRole(this.userRoles,['ROLE_USER'])
    }

    /**
     * Modifie la date pour la mettre au format voulu
     *
     * @param date - Date à formater
     * @returns - Date formatée
     */
    formatageDate(date: Date) {
        return new Date(date).toLocaleDateString()
    }

    /**
     * Récupère l'identifiant du client basé sur la plateforme associée.
     *
     * @return {any} L'identifiant du client pour la plateforme spécifique.
     *               Peut retourner une valeur indéfinie si aucun identifiant applicable n'est trouvé.
     */
    getIdClient() {
        switch (this.client.plateforme) {
            case 'NOT':
                this.IdClient = this.client.etude.id
                break
            case 'EP':
                break
            case 'NR':
                break
        }
    }

    /**
     * Ajoute des données dans l'instance d'Ag-Grid en fonction des informations récupérées depuis le service `histoUrbaService`.
     *
     * Les données sont mappées et transformées pour correspondre aux colonnes d'Ag-Grid.
     * Des informations telles que le type, la référence du dossier, l'adresse, la date de création, le statut et d'autres champs
     * sont extraites et formatées pour être affichées dans le tableau.
     *
     * @return {void} Ne renvoie aucune valeur. Les données sont directement attribuées à la variable `rowData` utilisée par Ag-Grid.
     */
    addDataToAgGrid() {
        // Attribut les valeurs de chaque lignes du tableau d'urba
        this.histoUrbaService.histoUrbaListe$.subscribe(erp => {
            this.rowData = []
            for (const [key, value] of Object.entries(erp)) {
                console.log(value)
                this.rowData.push({
                    id: value.id,
                    user_id: value.user?.id ?? null,
                    type: this.typeUrba[value.type - 1].acro,
                    dossier: value.reference_dossier,
                    adresse: value.adresse + ' - ' + value.cp + ' - ' + value.ville,
                    reference_dossier: value.reference_dossier,
                    pack: value.packUrba? value.packUrba.id : null,
                    creation: value.created_at,
                    generation: value.generated_at,
                    commentaire: value.commentaire,
                    statut: this.etatUrba[value.etat - 1],
                    etat: value.etat,
                    cle: value.cle ?? null,
                    annuler: ''
                })
            }
        })
    }

    /**
     * Méthode pour traiter le remboursement en fonction de l'identifiant fourni.
     *
     * @param {number} idUrba - L'identifiant urbain utilisé pour traiter le remboursement.
     * @return {void} - Cette méthode ne retourne aucune valeur.
     */
    remboursement(idUrba: number) {
        console.log('ici apres component parent' + idUrba)
    }

    /**
     * Ouvre une fenêtre popup avec une clé spécifique transmise en paramètre.
     *
     * @param {string} cle - La clé à transmettre à la fenêtre popup.
     * @return {void} Ne retourne rien. La méthode affiche simplement une fenêtre popup.
     */
    openPopUpCle(cle: string) {
        console.log(cle)
        this.dialog.open(PopUpComponent, {
            data: {
                cleErp: cle
            },
            minWidth: 400,
            maxHeight: '95vh',
        })
    }

    /**
     * Met à jour la liste des données urbaines en récupérant toutes les informations
     * via le service 'histoUrbaService'. Ce processus utilise les informations de
     * la plateforme et l'identifiant client pour effectuer la requête.
     *
     * @return {void} La méthode ne retourne aucune valeur.
     */
    refreshListUrba() {
        this.histoUrbaService.getAllUrba(this.client.plateforme, this.IdClient, true)
    }

    hasAnyRole(user: any, roles: string[]): boolean {
        return user.some((role: string) => roles.includes(role));
    }

}
