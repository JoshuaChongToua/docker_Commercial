import {Component, effect, Input, signal, WritableSignal} from '@angular/core';
import {ReactiveFormsModule} from '@angular/forms';
import {NgIf, NgStyle} from '@angular/common';
import {AgGridAngular} from 'ag-grid-angular';
import {SearchBarComponent} from '../../../shared/components/search-bar/search-bar.component';
import {ColDef, GridApi, GridOptions, GridReadyEvent} from 'ag-grid-community';
import {localeTextFr} from '../../../utils/translation/localTextFr';
import {catchError, forkJoin, of} from 'rxjs';
import {Client} from '../../../shared/interfaces/client.interface';
import {ToolsService} from '../../../shared/services/tools/tools.service';
import {LoaderLogoComponent} from '../../../shared/components/loader-logo/loader-logo.component';
import {IndicateursService} from '../services/indicateurs.service';
import {StatistiquesComponent} from "../statistiques/statistiques.component";
import {StatistiquesService} from "../statistiques/services/statistiques.service";


type Plateforme = 'NR' | 'NOT' | 'EP';

@Component({
    selector: 'app-fin-periode-essai',
    standalone: true,
    imports: [
        ReactiveFormsModule,
        AgGridAngular,
        NgStyle,
        SearchBarComponent,
        LoaderLogoComponent,
        StatistiquesComponent,
        NgIf,
    ],
    templateUrl: './periode-essai.component.html',
    styleUrl: './periode-essai.component.sass'
})

export class PeriodeEssaiComponent {


    context: any;

    @Input() client!: any;

    constructor(private indicateursService: IndicateursService, private toolsService: ToolsService, private statistiquesService: StatistiquesService) {
        this.context = {
            componentParent: this
        }
        effect(() => {
            if (this.statistiquesService.clickOnStatsSignalPeriod()) {
                this.loadByStats()
            }
        }, {allowSignalWrites: true});
    }

    type: string = "essais"
    selectedPlateformes: Plateforme[] = ["NOT"]
    displayCopiedNotif: WritableSignal<boolean> = signal(false)
    notifCopiedX: number = 0;
    notifCopiedY: number = 0;

    label: WritableSignal<string | null> = this.statistiquesService.label
    clientsLoader: WritableSignal<boolean> = signal(false)
    loadClientClicked: WritableSignal<boolean> = signal(false)

    rowData: Client[] = [];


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
        onCellClicked: this.onCellDoubleClicked.bind(this),
        onRowDoubleClicked: this.onRowDoubleClicked.bind(this),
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
            field: "plateforme", headerName: "Plateforme", lockPosition: "left",

        },
        {
            field: "id", headerName: "ID", lockPosition: "left",

        },
        {
            field: "created_at", headerName: "Inscription", lockPosition: "left", sortable: true,
            sort: "asc",
            cellRenderer: (params: any) => {
                return this.indicateursService.formatageDate(params.data.created_at)
            },
        },
        // {
        //     headerName: "Adresse", lockPosition: "left",
        //     cellRenderer: (params: any) => {
        //         const e = params.data;
        //         return `<span>${e.adresse ?? ''} ${e.ville ?? ''}  ${e.cp ?? ''}</span>`;
        //     }
        // },
        {
            field: "societe", headerName: "Société", lockPosition: "left",

        },

        {
            headerName: "Responsable", lockPosition: "left",
            cellRenderer: (params: any) => {
                const e = params.data;
                return `<span>${e.nom ?? ''} ${e.prenom ?? ''}</span>`;
            }
        },
        {field: "telephone", headerName: "Téléphone", lockPosition: "left"},
        {field: "email", headerName: "Email", lockPosition: "left"},

        {
            field: "credits", headerName: "Solde", lockPosition: "left",

        },
        {headerName: "Consommation", field: "consommation", lockPosition: "left"},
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
    }


    togglePlateformeSelection(plateforme: Plateforme): void {
        const index = this.selectedPlateformes.indexOf(plateforme);
        if (index > -1) {
            this.selectedPlateformes.splice(index, 1); // Désélection
        } else {
            this.selectedPlateformes.push(plateforme); // Sélection
        }
    }

    loadClients(): void {
        const errors: string[] = [];
        this.loadClientClicked.set(true)
        this.clientsLoader.set(true)
        this.indicateursService.endPoint.set('/commercial/clients/periode-essai')

        const requests = this.selectedPlateformes.map(p =>

            this.indicateursService.getClientsFromPlateforme(p).pipe(
                catchError(error => {
                    console.error(`Erreur sur ${p} :`, error);
                    errors.push(p);
                    return of([]);
                })
            )
        );

        forkJoin(requests).subscribe((results) => {
            const allClients = results.flat(); // fusionne les tableaux
            this.rowData = this.formatClientsForAgGrid(allClients);


            if (errors.length > 0) {
                const message = `Les données n'ont pas pu être chargées pour les plateformes : ${errors.join(', ')}`;

                this.toolsService.openSnackBar('error', message);

            }
            this.clientsLoader.set(false)
            this.statistiquesService.clickOnStatsSignalPeriod.set(null)
            this.statistiquesService.label.set(null)
        });

    }

    loadByStats() {
        if (this.selectedPlateformes.includes("NOT")) {
            this.clientsLoader.set(true)
            this.loadClientClicked.set(true)
            this.indicateursService.getSearchStat(this.statistiquesService.clickOnStatsSignalPeriod()!, this.statistiquesService.typePage).subscribe({
                next: (results: any) => {
                    this.rowData = this.formatClientsForAgGrid(results);
                    this.clientsLoader.set(false)
                    this.loadClientClicked.set(false)
                },
                error: (error: any) => {
                    this.clientsLoader.set(false)
                    this.loadClientClicked.set(false)
                }
            })
        }
    }

    formatClientsForAgGrid(clients: Client[]): any[] {

        return clients.map(client => {
            const user = client.users?.[0] ?? {};
            const solde = client.credit?.solde ?? 0;
            const dernierAchat = client.credit?.solde_dernier_achat ?? 0;

            return {
                plateforme: client.plateforme,
                id: client.id,
                societe: client.societe,
                credits: solde,
                dernier_achat: dernierAchat,
                consommation: dernierAchat - solde,
                created_at: client.created_at,
                email: user.email,
                ville: client.ville,
                adresse: client.adresse,
                telephone: client.telephone,
                cp: client.cp,
                prenom: user.prenom,
                nom: user.nom,
            };
        });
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

    onRowDoubleClicked(event: any) {
        const plateforme = event.data.plateforme;
        const id_client = event.data.id;
        this.indicateursService.goToFicheClient(plateforme, id_client)
    }

    clickOnCloseStats() {
        this.rowData = []
        this.statistiquesService.label.set(null)
        this.statistiquesService.clickOnStatsSignalPeriod.set(null)
    }
}
