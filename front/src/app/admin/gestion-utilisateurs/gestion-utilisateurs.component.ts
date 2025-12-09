import {Component, OnDestroy, OnInit} from '@angular/core';
import {AgGridAngular} from "ag-grid-angular";
import {GestionUtilisateursService} from "./services/gestion-utilisateurs.service";
import {ColDef, GridApi, GridOptions, GridReadyEvent} from "ag-grid-community";
import {localeTextFr} from "../../utils/translation/localTextFr";
import {Subscription} from "rxjs";
import {UserCommercial} from "../../shared/interfaces/userCommercial.interface";
import {
    CustomToggleswitchAgGridComponent
} from "../../shared/components/custom-toggleswitch-ag-grid/custom-toggleswitch-ag-grid.component";
import {CustomBtnAgGridComponent} from "../../shared/components/custom-btn-ag-grid/custom-btn-ag-grid.component";
import {MatDialog} from "@angular/material/dialog";
import {EditUtilisateurCommercialComponent} from "./edit-utilisateur-commercial/edit-utilisateur-commercial.component";
import {SearchBarComponent} from "../../shared/components/search-bar/search-bar.component";
import {
    CreationUtilisateurCommercialComponent
} from "./creation-utilisateur-commercial/creation-utilisateur-commercial.component";

@Component({
    selector: 'app-gestion-utilisateurs',
    standalone: true,
    imports: [
        AgGridAngular,
        SearchBarComponent
    ],
    templateUrl: './gestion-utilisateurs.component.html',
    styleUrl: './gestion-utilisateurs.component.sass'
})

export class GestionUtilisateursComponent implements OnInit, OnDestroy {

    constructor(private gestionUtilisateursService: GestionUtilisateursService, private dialog: MatDialog) {
        this.context = {
            componentParent: this
        }
    }

    context !: any

    subscriptionToListeUtilisateurs !: Subscription

    rowData!: any[]
    defaultColDef: ColDef = {
        sortable: true,
        filter: true,
        resizable: true,
    }

    paginationPageSize: number = 20;
    localeTextFr = localeTextFr

    gridGestionUtilisateurs!: GridApi;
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
            field: "statut", headerName: "Statut", lockPosition: "left",
            cellRendererSelector: (params) => {
                return {
                    component: CustomToggleswitchAgGridComponent,
                    params: {
                        customAction: 'bloquer-debloquer',
                        etat: params.value
                    }
                }
            }
        },
        {field: "nom", headerName: "Nom", lockPosition: "left"},
        {field: "prenom", headerName: "Prénom", lockPosition: "left"},
        {field: "mail", headerName: "Email", lockPosition: "left"},
        {
            field: "roles", headerName: "Rôle(s)", lockPosition: "left",
            valueFormatter: this.roleFormatter

        },
        {
            field: "mdp", headerName: "Mot de passe", lockPosition: "left",
            cellRendererSelector: (params) => {
                return {
                    component: CustomBtnAgGridComponent,
                    params: {
                        customAction: 'reinitialise-mdp-commercial',
                        customName: 'Lien de réinitialisation',
                        customClass: 'reinitialise-mdp-commercial'
                    }
                }
            }
        },
        {
            field: "editer", headerName: "Action", lockPosition: "left",
            cellRendererSelector: (params) => {
                return {
                    component: CustomBtnAgGridComponent,
                    params: {
                        customAction: 'editer-commercial',
                        customName: 'Editer',
                        customClass: 'editer'
                    }
                }
            }
        },

    ]

    ngOnInit() {
        this.gestionUtilisateursService.getListeUtilisateurs()
        this.addDataToAgGrid()
    }

    ngOnDestroy() {
        this.subscriptionToListeUtilisateurs.unsubscribe()
    }

    onFilterTextBoxChanged(event: any) {
        this.gridGestionUtilisateurs.setGridOption('quickFilterText', event);
    }


    addDataToAgGrid() {
        this.subscriptionToListeUtilisateurs = this.gestionUtilisateursService.listeUtilisateurs$.subscribe((tableauUtilisateurs: UserCommercial) => {
            this.rowData = []
            console.log(tableauUtilisateurs)
            for (const [key, user] of Object.entries(tableauUtilisateurs)) {
                this.rowData.push({
                    prenom: user.prenom,
                    nom: user.nom,
                    mail: user.username,
                    statut: user.compte_bloque,
                    roles: user.roles,
                    id: user.id,
                    editer: user.id,
                    mdp: user.id,
                })
            }
        })
    }

    /**
     * Méthode déclenchée lorsque la grille est prête à l'utilisation.
     *
     * @param {GridReadyEvent} params - L'événement contenant les informations de préparation de la grille, incluant l'API de la grille.
     * @return {void} - Cette méthode ne retourne aucune valeur.
     */
    onGridReady(params: GridReadyEvent) {
        this.gridGestionUtilisateurs = params.api;
    }

    // Redimensionne les colonnes du tableau une fois la data chargé pour qu'elles s'adaptent à la taille de la fenêtre

    /**
     * Fonction appelée après le rendu initial des données dans une grille.
     *
     * @param {Object} params - Paramètres fournis lors de l'événement, incluant la référence à l'API de la grille.
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    firstDataRendered(params: any) {
        params.api.sizeColumnsToFit();
    }

    bloquerDebloquerUtilisateur(idUser: number) {
        this.gestionUtilisateursService.bloquerDebloquerUtilisateur(idUser)
    }

    editUtilisateurCommercial(commercial: UserCommercial) {

        this.dialog.open(EditUtilisateurCommercialComponent, {
            data: commercial,
            maxHeight: '95vh',
            width: '600px'
        })
    }

    roleFormatter(params: any) {
        return params.value.toString()
    }

    sendLienreinitialisionPasswordUser(idUser: number) {
        this.gestionUtilisateursService.sendLienreinitialisionPasswordUser(idUser)
    }


    openCreationUtilisateur() {
        this.dialog.open(CreationUtilisateurCommercialComponent, {
            maxHeight: '95vh',
            width: '600px'
        })
    }
}
