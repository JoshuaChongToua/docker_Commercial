import {Component, Input, OnInit, signal, WritableSignal} from '@angular/core';
import {localeTextFr} from "../../../../utils/translation/localTextFr";
import {AgGridAngular} from "ag-grid-angular";
import {ReactiveFormsModule} from "@angular/forms";
import {RefreshComponentComponent} from "../../../../shared/components/refresh-component/refresh-component.component";
import {ColDef, GridApi, GridOptions, GridReadyEvent} from "ag-grid-community";
import {EditUtilisateurComponent} from "../edit-utilisateur/edit-utilisateur.component";
import {CustomBtnAgGridComponent} from "../../../../shared/components/custom-btn-ag-grid/custom-btn-ag-grid.component";
import {MatDialog} from "@angular/material/dialog";
import {CompteEtudeService} from "./services/compte-etude.service";
import {
    CustomToggleswitchAgGridComponent
} from "../../../../shared/components/custom-toggleswitch-ag-grid/custom-toggleswitch-ag-grid.component";
import {NgStyle} from "@angular/common";
import {SearchBarComponent} from "../../../../shared/components/search-bar/search-bar.component";
import {Router} from '@angular/router';
import {AjoutClientNotComponent} from '../ajout-client-not/ajout-client-not.component';
import {UserNot} from "../../../../shared/interfaces/userNot.interface";


@Component({
    selector: 'app-comptes-etude',
    standalone: true,
    imports: [
        AgGridAngular,
        ReactiveFormsModule,
        RefreshComponentComponent,
        NgStyle,
        SearchBarComponent,

    ],
    templateUrl: './comptes-etude.component.html',
    styleUrl: './comptes-etude.component.sass'
})
export class ComptesEtudeComponent implements OnInit {


    @Input() client!: any;

    constructor(private dialog: MatDialog, private compteEtudeService: CompteEtudeService, private router: Router) {
        this.context = {
            componentParent: this
        }
    }

    displayCopiedNotif: WritableSignal<boolean> = signal(false)
    notifCopiedX: number = 0;
    notifCopiedY: number = 0;

    context !: any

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
        onCellDoubleClicked: this.onCellDoubleClicked.bind(this),
    }

    /**
     * Définit les colonnes d'une grille (Ag-Grid) avec leurs configurations respectives.
     *
     * Variable contenant un tableau d'objets représentant la définition de colonnes
     * avec leur champ associé, le nom d'en-tête, et des fonctions permettant de personnaliser
     * le rendu des cellules ou d'ajouter des composants spécifiques aux cellules.
     *
     * Chaque colonne possède les propriétés suivantes :
     * - `field` : Identifiant unique pour le champ (clé de l'objet de données).
     * - `headerName` : Nom affiché dans l'en-tête de la colonne.
     * - `lockPosition` : Définit la position de la colonne dans la grille.
     * - `cellRenderer` (optionnel) : Fonction permettant de personnaliser le rendu du contenu d'une cellule.
     * - `cellRendererSelector` (optionnel) : Permet de sélectionner dynamiquement un composant de rendu pour une cellule.
     *
     * Utilisé pour configurer le tableau dans une interface de type grille interactive.
     */
    colDefs: ColDef[] = [
        {
            field: "bloquer", headerName: "Bloquer", lockPosition: "left",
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
        {field: "id", headerName: "compte id", lockPosition: "left"},
        {
            field: "roles", headerName: "Role", lockPosition: "left",
            cellRenderer: (value: any) => {
                return `<span>${this.filterRoles(value.value)}</span>`
            }
        },
        {field: "nom", headerName: "Nom", lockPosition: "left"},
        {field: "prenom", headerName: "Prénom", lockPosition: "left"},
        {
            field: "editer", headerName: "Editer", lockPosition: "left",
            cellRendererSelector: (params) => {
                return {
                    component: CustomBtnAgGridComponent,
                    params: {
                        customAction: 'editer',
                        customName: 'Editer',
                        customClass: 'editer'
                    }
                }
            }
        },
        {field: "email", headerName: "Email", lockPosition: "left"},
        {
            field: "password", headerName: "Mot de passe", lockPosition: "left",
            cellRendererSelector: (params) => {
                return {
                    component: CustomBtnAgGridComponent,
                    params: {
                        customAction: 'reinitialise-mdp',
                        customName: 'Lien de réinitialisation',
                        customClass: 'reinitialise-mdp'
                    }
                }
            }
        },
    ]

    /**
     * Méthode appelée automatiquement après l'initialisation de la composante Angular.
     *
     * Elle vérifie si le client utilise la plateforme 'NOT' et, si c'est le cas, récupère
     * la liste des utilisateurs liés à une étude spécifique via le service `compteEtudeService`.
     * Ensuite, elle ajoute des données au composant AgGrid via deux appels à la méthode `addDataToAgGrid`.
     *
     * @return {void} Pas de valeur de retour.
     */
    ngOnInit() {
        if (this.client.plateforme == 'NOT') {
            this.compteEtudeService.getListeUtilisateurEtude(this.client.etude.id)
        }
        this.addDataToAgGrid()
    }

    /**
     * Ajoute des données formatées dans le tableau utilisé par AgGrid en se basant sur une liste d'utilisateurs
     * obtenue à partir d'un service.
     *
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    addDataToAgGrid() {
        this.compteEtudeService.listeUtilsateursEtude$.subscribe(tableauUsers => {
            this.rowData = []
            for (const [key, user] of Object.entries(tableauUsers)) {
                this.rowData.push({
                    id: user.id,
                    email: user.email,
                    roles: user.roles,
                    prenom: user.prenom,
                    nom: user.nom,
                    bloquer: user.parametres_compte.compte_bloque,
                    supprimer: user.id,
                    editer: user.id,
                    password: user.id,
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

    /**
     * Filtre les rôles à partir d'un tableau de rôles.
     *
     * @param {string[]} tableauRoles - Un tableau contenant une liste de rôles sous forme de chaînes de caractères.
     * @return {string} Le premier rôle extrait du tableau des rôles.
     */
    filterRoles(tableauRoles: string[]) {

        switch (tableauRoles[0]) {
            case 'ROLE_ADMIN':
                return 'Admin'
            case 'ROLE_COMPTABLE':
                return 'Comptable'
            case 'ROLE_SUPER_ADMIN':
                return 'Super Admin'
            case 'ROLE_NOTAIRE':
                return 'Notaire'
            case 'ROLE_USER':
                return 'User'
            default:
                return 'user'

        }

        // return tableauRoles[0]
    }

    /**
     * Met à jour le texte de filtrage rapide dans la grille basée sur l'événement déclenché.
     *
     * @param {any} event - L'événement contenant le nouveau texte de filtrage à appliquer à la grille.
     * @return {void} Ne retourne aucune valeur.
     */
    onFilterTextBoxChanged(event: any) {
        this.gridGestionUtilisateurs.setGridOption('quickFilterText', event);
    }

    /**
     * Cette méthode permet de bloquer ou débloquer un utilisateur en fonction de l'état actuel de son compte.
     * Elle met également à jour les données de la ligne correspondante dans `rowData` pour refléter le changement.
     *
     * @param compteId Identifiant unique du compte utilisateur à bloquer ou débloquer.
     * @return void
     */
    bloquerDebloquerUtilisateur(compteId: any) {
        this.compteEtudeService.bloquerDebloquerUtilisateur(compteId, this.client.plateforme)?.subscribe((response: UserNot) => {
            const updatedRow = this.rowData.find(row => row.id === compteId);
            if (updatedRow) {
                this.rowData = this.rowData.map(row => {
                    if (row.id === compteId) {
                        return {...row, bloquer: response.parametres_compte.compte_bloque}
                    }
                    return row;
                });
            }
        })
    }

    /**
     * Ouvre une boîte de dialogue pour modifier un utilisateur et actualise la liste une fois terminé.
     *
     * @param {any} user L'utilisateur à modifier.
     * @return {void} Ne retourne aucune valeur.
     */
    editUtilisateurEtude(user: any) {
        //   this.ajout-alertes-commentaires-rdv.open(EditUtilisateurComponent, {
        this.dialog.open(EditUtilisateurComponent, {
            data: {
                utilisateur: user
            },
            maxHeight: '95vh',
        }).afterClosed().subscribe((formSent: boolean) => {
            if (formSent) {
                this.refreshListeUtilisateurs()
            }
        })
    }

    /**
     * Ouvre une boîte de dialogue pour modifier un utilisateur et actualise la liste une fois terminé.
     *
     * @param {any} user L'utilisateur à modifier.
     * @return {void} Ne retourne aucune valeur.
     */
    createUtilisateurEtude() {
        //   this.ajout-alertes-commentaires-rdv.open(EditUtilisateurComponent, {
        this.dialog.open(AjoutClientNotComponent, {
            data: {
                etudeToSet: this.client.etude.id
            },
            maxHeight: '95vh',
        }).afterClosed().subscribe((formSent: boolean) => {
            if (formSent) {
                this.refreshListeUtilisateurs()
            }
        })

    }

    /**
     * Met à jour la liste des utilisateurs en récupérant les données
     * de l'étude actuelle via le service `compteEtudeService`.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    refreshListeUtilisateurs() {
        this.compteEtudeService.getListeUtilisateurEtude(this.client.etude.id)
    }

    /**
     * Envoie un lien de réinitialisation de mot de passe à l'utilisateur spécifié.
     *
     * @param {number} userId - L'identifiant unique de l'utilisateur auquel le lien de réinitialisation doit être envoyé.
     * @return {void} Ne retourne aucune valeur.
     */
    sendLienreinitialisionPasswordUser(userId: number) {
        this.compteEtudeService.sendLienreinitialisionPasswordUser(userId)
    }

    /**
     * Gère les actions déclenchées par le double-clic sur une cellule dans une grille.
     *
     * @param {any} event - L'événement contenant les informations sur la cellule cliquée,
     *                      y compris la colonne et sa valeur.
     *
     * @return {void} Ne renvoie aucune valeur.
     */
    onCellDoubleClicked(event: any): void {
        if (event.column.colId == 'bloquer' || event.column.colId == 'editer' || event.column.colId == 'password') {
            return
        }
        const sidebarWidth = document.querySelector('.mat-drawer-inner-container')?.clientWidth
        const targetX = event.event.pageX - sidebarWidth!
        const targetY = event.event.pageY

        const cellValue = event.value
        if (cellValue !== null && cellValue !== undefined) {
            navigator.clipboard.writeText(event.value).then(r => r)
            this.showCopiedNotification(targetX, targetY)
        }
    }

    /**
     * Affiche une notification indiquant que l'élément a été copié, à une position spécifiée, et la masque après une seconde.
     *
     * @param {number} x La coordonnée X où afficher la notification.
     * @param {number} y La coordonnée Y où afficher la notification.
     * @return {void} Ne retourne rien.
     */
    showCopiedNotification(x: number, y: number) {
        this.notifCopiedX = x
        this.notifCopiedY = y
        this.displayCopiedNotif.set(true)
        setTimeout(() => {
            this.displayCopiedNotif.set(false)
        }, 1000)
    }

    goToCreateNotUser() {
        this.router.navigateByUrl('clients/creation-client?plateforme=not')
    }

}
