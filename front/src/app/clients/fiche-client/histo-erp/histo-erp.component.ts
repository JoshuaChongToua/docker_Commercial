import { Component, Input, OnInit } from '@angular/core';
import { HistoErpService } from "./services/histo-erp.service";
import { AgGridAngular } from "ag-grid-angular";
import {
    ColDef,
    GridApi,
    GridOptions,
    GridReadyEvent,
    ColGroupDef,
} from 'ag-grid-community';
import { localeTextFr } from "../../../utils/translation/localTextFr";
import { CommonModule } from "@angular/common";
import { ReactiveFormsModule } from "@angular/forms";
import { CustomBtnAgGridComponent } from "../../../shared/components/custom-btn-ag-grid/custom-btn-ag-grid.component";
import { MatDialog } from "@angular/material/dialog";
import { PopUpComponent } from "../../../shared/components/pop-up/pop-up.component";
import { RefreshComponentComponent } from "../../../shared/components/refresh-component/refresh-component.component";
import { SearchBarComponent } from "../../../shared/components/search-bar/search-bar.component";
import {
    CustomBtnActionAgGridComponent,
} from "../../../shared/components/custom-btn-action/custom-btn-ag-grid-action.component";
import { LoaderLogoComponent } from '../../../shared/components/loader-logo/loader-logo.component';
import { LoginService } from "../../../login/services/login-service.service";
import { ConfirmationDialogComponent } from '../../../shared/components/confirmation-dialog/confirmation-dialog.component';
import { CustomToggleswitchAgGridComponent } from '../../../shared/components/custom-toggleswitch-ag-grid/custom-toggleswitch-ag-grid.component';


@Component({
    selector: 'app-histo-erp',
    standalone: true,
    imports: [CommonModule, AgGridAngular, LoaderLogoComponent, ReactiveFormsModule, RefreshComponentComponent, SearchBarComponent],
    templateUrl: './histo-erp.component.html',
    styleUrl: './histo-erp.component.sass'
})
export class HistoErpComponent implements OnInit {

    context!: any

    constructor(private histoErpService: HistoErpService, private dialog: MatDialog, private loginService: LoginService) {
        this.context = {
            componentParent: this
        }
    }

    @Input() client!: any;
    rowData!: any[]
    IdClient!: number
    loadingErpListe = this.histoErpService.loadingErpListe
    userConnected$ = this.loginService.userConnected$;
    typeErp = [
        'En ligne',
        'Commande'
    ]
    etatErp = [
        'En traitement',
        'A terminer',
        'Terminé',
        'Annulé',
    ]
    userRoles: string[] = [];

    isAuthorized!: boolean


    // gridApi!: GridApi

    /**
     * Tableau de définition des colonnes (colDefs) utilisé pour configurer les colonnes d'une grille de données.
     * Chaque objet dans cette liste représente une colonne avec ses propriétés et options de rendu.
     *
     * @type {ColDef[]}
     *
     * Champs inclus :
     * - `creation` : Représente la date de création dans l'ERP avec un filtre de type date. Une mise en forme personnalisée est définie pour afficher la date.
     * - `generation` : Représente la date de génération dans l'ERP. Utilise également une mise en forme personnalisée pour afficher la date.
     * - `dossier` : Colonne affichant le dossier.
     * - `adresse` : Colonne affichant l'adresse.
     * - `mode` : Colonne affichant le mode.
     * - `statut` : Représente le statut, avec un rendu conditionnel unique basé sur la valeur (par ex., "En traitement", "A terminer"). Une règle de classe CSS est définie pour gérer les styles de chaque statut.
     * - `date_renouvellement` : Colonne affichant la date de renouvellement avec une mise en forme conditionnelle de la date.
     * - `credits` : Colonne indiquant les crédits.
     * - `telecharger` : Colonne permettant une action de téléchargement. Inclut un rendu conditionnel lié à l'état des données.
     * - `cle` : Colonne permettant d'afficher une action sur la clé, avec une configuration conditionnelle basée sur la disponibilité de la clé.
     * - `rembourser` : Colonne permettant une action de remboursement si certaines conditions sur les crédits sont remplies.
     * - `force_maj` : Colonne pour forcer une mise à jour si une donnée spécifique associée n'est pas nulle.
     */
    colDefs: (ColDef | ColGroupDef)[] = [
        {
            field: "creation",
            headerName: "Création",
            lockPosition: "left",
            filter: 'agDateColumnFilter',
            sortable: true,
            sort: 'desc',
            minWidth: 100, resizable: true,
            cellRenderer: (value: any) => {
                return `
                    <span class='date-creation'>${this.formatageDate(value.value)}</span>
                    `
            },
        },
        {
            field: "generation", headerName: "Génération", lockPosition: "left", resizable: true,
            minWidth: 60,
            cellRenderer: (value: any) => {
                return `
                    <span class='date-generation'>${this.formatageDate(value.value)}</span>
                    `
            },
        },
        {
            field: "user_id", headerName: "ID", lockPosition: "left", resizable: true,
            minWidth: 60,
            cellRenderer: (value: any) => {

                return `<span class='erp-id'>${value.value ? value.value : ''}</span>`
            }
        },
        { field: "dossier", headerName: "Dossier", lockPosition: "left", minWidth: 60 },
        { field: "adresse", headerName: "Adresse", lockPosition: "left", minWidth: 60 },
        { field: "mode", headerName: "Mode", lockPosition: "left" },
        // {field: "nom", headerName: "Vendeur / Bailleur", lockPosition: "left"},
        {
            field: "statut", headerName: "Statut", lockPosition: "left", resizable: true,
            cellRenderer: (value: any) => {
                return `<div class='erp status'>
                    <span class='libelle-status'>${value.value}</span>
                </div>`
            },
            cellClassRules: {
                'violet': (params) => params.value == 'En traitement',
                'orange': (params) => params.value == 'A terminer',
                'vert': (params) => params.value == 'Terminé',
                'rouge': (params) => params.value == 'Annulé',
            }
        },
        {
            field: "date_maj_prefectorale", headerName: "Renouvellement", lockPosition: "left", resizable: true,
            minWidth: 100,

            cellRenderer: (value: any) => {
                return `
                    <span class='date-creation'>${value.value ? this.formatageDate(value.value) : 'Non renouvelé'}</span>
                    `
            },
        },
        {
            field: "credits", headerName: "Crédits", lockPosition: "left", filter: false, minWidth: 20,
            cellRenderer: (value: any) => {
                return `
                      <span class='credits'>${value.value} crédit${value.value > 1 ? 's' : ''}</span>
                    `
            },
        },
        {
            field: "cle", headerName: "Clé", lockPosition: "left", filter: false, resizable: true,
            minWidth: 20,
            maxWidth: 100,
            cellRendererSelector: params => {
                if (params.data.cle) {
                    return {
                        component: CustomBtnAgGridComponent,
                        params: {
                            customAction: 'cle',
                            customName: 'cle',
                            customClass: 'cle'
                        }
                    }
                } else {
                    return undefined
                }
            }
        }, {
            field: "supprime_par_client", headerName: "Masquer", lockPosition: "left", minWidth: 60,
            // cellRendererSelector: (value: any) => {
            //     console.log(value.value)
            //     return {

            //         component: CustomBtnAgGridComponent,
            //         params: {
            //             customAction: value.value == true ? 'isRetabli' : 'isMasque',
            //             customName: value.value == true ? 'Rétablir' : 'Masquer',
            //             customClass: value.value ? 'retablir' : 'masquer'
            //         }
            //     }
            // },
              cellRendererSelector: (params) => {
                            return {
                                component: CustomToggleswitchAgGridComponent,
                                params: {
                                    customAction: 'isMasque',
                                    etat: params.value
                                }
                            }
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
                    component: CustomBtnActionAgGridComponent,
                    params: {
                        customAction: 'actions',
                        customName: 'Actions',
                        customClass: 'actions'
                    }
                };
            }
        },
    ]

    defaultColDef: ColDef = {
        sortable: true,
        filter: true,
        resizable: true,


    }
    // autoSizeStrategy: | SizeColumnsToFitGridStrategy
    //     | SizeColumnsToFitProvidedWidthStrategy
    //     | SizeColumnsToContentStrategy = {
    //     type: "fitCellContents",
    // }

    paginationPageSize: number = 20;
    localeTextFr = localeTextFr
    gridHistoriqueErp!: GridApi;

    gridOptions: GridOptions = {
        autoSizeStrategy: {
            type: 'fitGridWidth'
        },
        suppressCellFocus: true
    }


    /**
     * Méthode appelée lorsque la grille est prête à être utilisée. Initialise l'API de la grille pour des opérations ultérieures.
     *
     * @param {GridReadyEvent} params - L'événement contenant les informations relatives à la grille, y compris l'API de la grille.
     * @return {void} Ne retourne aucune valeur.
     */
    onGridReady(params: GridReadyEvent) {
        this.gridHistoriqueErp = params.api;


        if (this.gridHistoriqueErp) {
            this.gridHistoriqueErp.setColumnsVisible(["actions"], this.isAuthorized)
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
        this.gridHistoriqueErp.setGridOption('quickFilterText', event);
    }


    /**
     * Méthode appelée automatiquement après l'initialisation du composant.
     * Elle effectue les tâches suivantes :
     * - Récupère l'identifiant du client en appelant la méthode getIdClient().
     * - Appelle le service histoErpService pour obtenir toutes les données ERP associées
     *   à la plateforme du client et l'identifiant du client.
     * - Ajoute les données récupérées au tableau Ag-Grid avec la méthode addDataToAgGrid().
     *
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    ngOnInit() {

        this.getIdClient()
        this.histoErpService.getAllErp(this.client.plateforme, this.IdClient)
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
        this.isAuthorized = !this.hasAnyRole(this.userRoles, ['ROLE_USER'])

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
     * Récupère l'ID du client basé sur la plateforme associée.
     * Met à jour la propriété IdClient en fonction de la plateforme actuelle.
     *
     * @return {void}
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
     * Ajoute les données formatées pour l'utilisation dans une instance d'Ag-Grid.
     * Cette méthode récupère les informations via le flux `histoErpListe$` du service `histoErpService`,
     * formate les données, et les attribue à la propriété `rowData` qui est interprétée par Ag-Grid.
     *
     * Les données incluent des champs tels que `id`, `mode`, `nom`, `adresse`, `ville`, ainsi que des états
     * et des informations supplémentaires, configurés à partir de la réponse obtenue du service.
     *
     * @return {void} Ne retourne aucune valeur. Les données formattées sont directement associées à `rowData`.
     */
    addDataToAgGrid() {
        // Attribut les valeurs de chaque lignes du tableau d'ERPs
        this.histoErpService.histoErpListe$.subscribe(erp => {
            this.rowData = []
            for (const [key, value] of Object.entries(erp)) {
                
                this.rowData.push({
                    id: value.id,
                    user_id: value.user.id,
                    mode: this.typeErp[value.type - 1],
                    dossier: value.reference_dossier,
                    beneficiaire: value.beneficiaire,
                    commande_genapi: value.commandeGenapi,
                    nom: value.nom,
                    adresse: value.adresse + ' ' + value.cp + ' ' + value.ville,
                    cp: value.cp,
                    code_insee: value.code_insee,
                    ville: value.ville,
                    reference_dossier: value.reference_dossier,
                    date_renouvellement: value.date_renouvellement,
                    date_renouvellement_gratuit: value.date_renouvellement_gratuit,
                    date_maj_prefectorale: value.date_maj_prefectorale,
                    statut_paiement: value.statutPaiement,
                    creation: value.created_at,
                    generation: value.generated_at,
                    fin_validite: value.generated_at,
                    commentaire: value.commentaire,
                    statut: this.etatErp[value.etat - 1],
                    etat: value.etat,
                    cle: value.cle ?? null,
                    credits: value.type,
                    supprime_par_client: value.masque ?? null,
                    rembourser: ''
                })
            }
        })
    }

    /**
     * Effectue le traitement de remboursement pour un identifiant ERP donné.
     *
     * @param {number} idErp - L'identifiant ERP pour lequel le remboursement doit être traité.
     * @return {void} Ne retourne aucune valeur.
     */
    remboursement(idErp: number) {
        // console.log('ici apres component parent' + idErp)
    }

    /**
     * Ouvre une pop-up en transmettant une clé spécifique à son composant.
     *
     * @param {string} cle La clé ERP à passer en tant que donnée au composant PopUpComponent.
     * @return {void} Ne retourne aucune valeur.
     */
    openPopUpCle(cle: string) {
        // console.log(cle)
        this.dialog.open(PopUpComponent, {
            data: {
                cleErp: cle
            },
            minWidth: 400,
            maxHeight: '95vh',
        })
    }

    /**
     * Met à jour la liste des ERP (Établissements Recevant du Public) en appelant le service `histoErpService`.
     * Cette méthode récupère toutes les informations ERP liées à la plateforme et à l'identifiant du client actuel.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    refreshListErp() {
        this.histoErpService.getAllErp(this.client.plateforme, this.IdClient, true)
    }

    hasAnyRole(user: any, roles: string[]): boolean {
        return user.some((role: string) => roles.includes(role));
    }


    masquerErp(idErp: number, data: any) {
          this.histoErpService.masquerErp(this.client.plateforme, idErp)
                this.refreshListErp()
        // this.openConfirmSuppressionPopUp(data).afterClosed().subscribe((confirmed: boolean) => {
        //     if (confirmed) {
        //         this.histoErpService.masquerErp(this.client.plateforme, idErp)
        //         this.refreshListErp()
        //     }
        // })
    }

    retablirErp(idErp: number, data: any) {
         this.histoErpService.retablirErp(this.client.plateforme, idErp)
                this.refreshListErp()
        // this.openConfirmRetablissementPopUp(data).afterClosed().subscribe((confirmed: boolean) => {
        //     if (confirmed) {
        //         this.histoErpService.retablirErp(this.client.plateforme, idErp)
        //         this.refreshListErp()
        //     }

        // })
    }

    openConfirmSuppressionPopUp(data: any) {
        return this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: 'Suppression de l\'Erp.',
                message: 'Souhaitez-vous réellement supprimer (côté client) l\'ERP situé à l\'adresse :' + data.adresse + ', pour le bénéficaire: '+ data.beneficiaire +'?',
                btnOkText: 'Confirmer la suppression',
                btnCancelText: 'Retour'
            },
            width: '35%',
            panelClass: 'confirm-dialog',
        })
    }

    openConfirmRetablissementPopUp(data: any) {
        return this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: 'Retablissement de l\'Erp.',
                message: 'Souhaitez-vous réellement rétablir l\'ERP situé à l\'adresse:' + data.adresse + ', pour le beneficaire: '+ data.beneficiaire +' ?',
                btnOkText: 'Confirmer le retablissement',
                btnCancelText: 'Retour'
            },
            width: '35%',
            panelClass: 'confirm-dialog',
        })
    }

}
