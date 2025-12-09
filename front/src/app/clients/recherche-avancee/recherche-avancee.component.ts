import {
    Component,
    computed,
    model,
    OnInit,
    signal,
    ViewChild,
    ViewEncapsulation,
    WritableSignal
} from '@angular/core';
import {FormControl, FormGroup, FormsModule, ReactiveFormsModule} from "@angular/forms";
import {RechercheAvanceeService} from "./services/recherche-avancee.service";
import {MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {MatOption, MatSelect} from "@angular/material/select";
import {AsyncPipe, NgClass} from "@angular/common";
import {Observable} from "rxjs";
import {EtudeNot} from "../../shared/interfaces/etudeNot.interface";
import {ColDef, GridApi, GridOptions, GridReadyEvent} from "ag-grid-community";
import {ToolsService} from "../../shared/services/tools/tools.service";
import {localeTextFr} from "../../utils/translation/localTextFr";
import {AgGridAngular} from "ag-grid-angular";
import {NgSelectModule} from "@ng-select/ng-select";
import {FicheClientComponent} from "../fiche-client/fiche-client.component";
import {CellDoubleClickedEvent} from 'ag-grid-community';
import {DataFiltresService} from "./services/data-filtres.service";
import {HistoriqueRecherchesService} from "../../top-bar/historiques-fiches/services/historique-recherches.service";
import {FicheClientService} from "../fiche-client/services/fiche-client.service";
import {LeafletMapComponent} from "./leaflet-map/leaflet-map.component";
import {RechercheRapideClientService} from "../recherche-rapide/services/recherche-rapide-client.service";
import {Departements} from "../../shared/interfaces/departements.interface";
import {Router} from "@angular/router";
import {MatChipGrid, MatChipInput, MatChipRow} from "@angular/material/chips";
import {MatIconModule} from "@angular/material/icon";
import {MatAutocomplete, MatAutocompleteSelectedEvent, MatAutocompleteTrigger} from "@angular/material/autocomplete";
import {MatButtonModule} from '@angular/material/button';
import {LoaderLogoComponent} from "../../shared/components/loader-logo/loader-logo.component";

@Component({
    selector: 'app-recherche-avancee',
    standalone: true,
    imports: [
        ReactiveFormsModule,
        MatFormField,
        MatLabel,
        MatInput,
        MatSelect,
        MatOption,
        NgClass,
        AsyncPipe,
        AgGridAngular,
        FormsModule,
        NgSelectModule,
        FicheClientComponent,
        LeafletMapComponent,
        MatChipGrid,
        MatChipRow,
        MatIconModule,
        MatChipInput,
        MatAutocomplete,
        MatAutocompleteTrigger,
        MatButtonModule,
        LoaderLogoComponent,
    ],
    templateUrl: './recherche-avancee.component.html',
    styleUrl: './recherche-avancee.component.sass',
    encapsulation: ViewEncapsulation.None,
})


export class RechercheAvanceeComponent implements OnInit {

    @ViewChild(MatAutocompleteTrigger, {static: false}) autocompleteTrigger!: MatAutocompleteTrigger;

    constructor(private rechercheAvanceeService: RechercheAvanceeService, private router: Router, private dataFiltresService: DataFiltresService, private historiqueRecherchesService: HistoriqueRecherchesService, private ficheClientService: FicheClientService, private rechercheRapideService: RechercheRapideClientService) {
    }

    recherche_avancee_group: FormGroup = this.rechercheAvanceeService.recherche_avancee_form;
    liste_departements_et_regions: Observable<any[]> = this.rechercheAvanceeService.departementsParRegion$;
    searchLoaded = this.rechercheAvanceeService.searchLoaded;
    searchUserLoaded = this.rechercheAvanceeService.searchUserLoaded;
    loading = this.rechercheAvanceeService.loading;
    view$: Observable<'recherche' | 'containerFiche'> = this.rechercheRapideService.view$
    indicateur: WritableSignal<string> = signal('')
    formEmpty: WritableSignal<boolean> = signal(true)


    // agGrid def
    rowData: any = [];
    gridResRecherches!: GridApi;
    /**
     * Définit un tableau d'objets de configuration pour les colonnes d'un tableau AgGrid.
     * Chaque objet dans le tableau représente une colonne avec des propriétés spécifiques
     * comme le nom du champ, le titre d'en-tête, la position de verrouillage, le style des cellules,
     * et les comportements liés aux événements ou au rendu personnalisé.
     *
     * @type {ColDef[]}
     *
     * @property {string} field - Nom du champ correspondant à la clé des données.
     * @property {string} headerName - Titre affiché dans l'en-tête de la colonne.
     * @property {string} [lockPosition] - Fixe la position de la colonne (par exemple, 'left').
     * @property {object} [cellStyle] - Styles appliqués spécifiquement aux cellules de cette colonne.
     * @property {Function} [cellRenderer] - Composant personnalisé utilisé pour rendre le contenu de la cellule.
     * @property {object} [cellRendererParams] - Paramètres passés au composant de rendu personnalisé.
     * @property {Function} [onCellClicked] - Fonction exécutée lors du clic sur une cellule de la colonne.
     */
    colDefs: ColDef[] = [

        {field: "etude", headerName: "Etude", tooltipField: "etude", lockPosition: "left"},
        {field: "dirigeant", headerName: "Nom du dirigeant", lockPosition: "left"},
        {field: "crpcen", headerName: "CRPCEN", lockPosition: "left"},
        {field: "type", headerName: "Type", lockPosition: "left"},
        {field: "localisation", headerName: "Localisation", lockPosition: "left"},
        {field: "id", headerName: "ID client", lockPosition: "left"},
        // {
        //     field: "pictoMap", headerName: "Pictos Map", lockPosition: 'left',
        //     cellStyle: {justifyContent: 'center'},
        //     cellRenderer: CustomCheckboxAgGridComponent,
        //     cellRendererParams: {onCheckboxChange: this.onCheckboxChange.bind(this)}
        // },
    ]
    defaultColDef: ColDef = {
        sortable: true,
        filter: true,
        resizable: false,
        // wrapText: true,
        // autoHeight: true,
    }
    gridOptions: GridOptions = {
        autoSizeStrategy: {
            type: 'fitGridWidth'
        },
        tooltipShowDelay: 0,
    }

    colUserDefs: ColDef[] = [
        {field: "nom", headerName: "Nom", lockPosition: "left"},
        {field: "prenom", headerName: "Prénom", lockPosition: "left"},
        {field: "email", headerName: "E-mail", tooltipField: 'email', lockPosition: "left"},
        {
            field: "role", headerName: "Rôle", lockPosition: "left", valueFormatter: (params) => {
                if (!params.value) return '';
                return params.value
                    .map((r: string) => r.replace(/^ROLE_/, ''))
                    .join(', ');
            }
        },
        {field: "societe", headerName: "Etude", lockPosition: "left"},
        {field: "id", headerName: "ID", lockPosition: "left"},
    ]
    protected readonly localeTextFr = localeTextFr;

    // data pour les filtres
    liste_activites = this.dataFiltresService.getActivites();
    liste_type_client = this.dataFiltresService.getTypeClient();
    plateformeControl: FormControl = this.rechercheAvanceeService.plateformeControl;
    departement_array: FormControl = new FormControl([]);
    filteredDepartements: any[] = []

    searchEtudeOrUser: FormControl = this.rechercheAvanceeService.searchEtudeOrUserControl

    historiqueResultatRecherche = this.historiqueRecherchesService._historiqueResultatsRecherches$
    _selectedFiche$ = this.historiqueRecherchesService._selectedFiche$

    search = model('');
    selectedDepartements = signal<Departements[]>([]);
    filteredDepartementsComputed = computed(() => {
        const search = this.search().toLowerCase();
        return search
            ? this.filteredDepartements.filter(departement => departement.nom.toLowerCase().includes(search) || departement.code.includes(search))
            : this.filteredDepartements.slice();
    });

    numberOfResults: WritableSignal<number> = signal(0)
    fromRecherche: WritableSignal<string> = this.rechercheRapideService.fromRecherche;

    // leaflet conf
    coordMap: any = [];
    showMap = false;

    /**
     * Méthode appelée après l'initialisation du composant.
     * Configure les états initiaux nécessaires et appelle les services requis.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    ngOnInit() {
        this.searchLoaded.set(false)
        this.rechercheAvanceeService.getDepartementsEtRegions();

        this.liste_departements_et_regions.subscribe(value => {
            this.filteredDepartements = value
        })

        this.recherche_avancee_group.valueChanges.subscribe(a => {
            this.isFormEmpty()
        });
        this.recherche_avancee_group.get('etudeOrUser')?.valueChanges.subscribe(value => {
            this.clearForm(value);
        });

    }

    /**
     * Soumet le formulaire après vérification de sa validité. Si le formulaire est valide,
     * cette méthode exécute une recherche avancée avec les données fournies et
     * ajoute les données obtenues au tableau AgGrid.
     *
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    submitForm() {
        if (this.recherche_avancee_group.valid) {
            this.rechercheAvanceeService.onRechercheAvancee();
            this.addDataToAgGrid();
        }
    }

    /**
     * Réinitialise le formulaire en remettant à zéro tous les champs.
     *
     * @return {void} Cette méthode ne retourne rien.
     */
    clearForm(etudeOrUser: string) {
        const plateforme = this.recherche_avancee_group.get('plateforme')?.value;

        this.recherche_avancee_group.reset({
            etudeOrUser,
            plateforme
        }, {emitEvent: false});

        this.departement_array?.patchValue([]);
        this.selectedDepartements.set([])
        this.isFormEmpty()
    }

    /**
     * Vérifie si le formulaire avancé est vide
     */
    isFormEmpty() {
        const formValues = this.recherche_avancee_group.value;
        for (const key of Object.keys(formValues)) {
            if (key === "plateforme" || key === "etudeOrUser") {
                continue;
            }
            const value = formValues[key];
            if (value && value.length !== 0) {
                this.formEmpty.set(false)
                return
            }
        }
        this.formEmpty.set(true)
    }

    /**
     * Récupère la valeur d'un groupe en fonction d'une clé donnée et d'une liste d'enfants.
     *
     * @param {string} groupKey - La clé du groupe dont la valeur doit être récupérée.
     * @param {any[]} children - La liste des enfants associée au groupe.
     * @return {any[]} La liste des enfants correspondant au groupe.
     */
    getGroupValue(groupKey: string, children: any[]) {
        return children;

    }

    /**
     * Ajoute des données au tableau Ag-Grid en fonction des résultats
     * obtenus depuis le service de recherche avancée. Ce service émet
     * des données qui sont ensuite manipulées, formatées et intégrées
     * dans le tableau.
     *
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    addDataToAgGrid() {
        this.rechercheAvanceeService.resultatsRechercheAvancee$.subscribe({
            next: (data: any) => {
                this.rowData = [];
                Object.entries(data).forEach(([key, value]: [string, any]) => {
                    if ('empty' in value) {
                        this.numberOfResults.set(0)
                        console.log("c'est vide");
                    } else if (key == 'NOTA-RISQUES-URBA') {
                        const resultats = value.resultats
                        this.numberOfResults.set(resultats.length)
                        const typeRecherche = value.type
                        resultats.forEach((element: EtudeNot | any) => {
                            if (typeRecherche === 'etude') {
                                let type = '';
                                if (element.isAbonne) {
                                    type = 'Abonné';
                                } else if (element.hasRecentPack) {
                                    type = 'Pack';
                                } else if (element.inEssai) {
                                    type = 'Essai';
                                } else {
                                    type = "Non client"
                                }

                                this.rowData.push({
                                    id: element.id,
                                    etude: element.etude,
                                    crpcen: element.crpcen,
                                    dirigeant: element.dirigeant ? element.dirigeant : "Non renseigné",
                                    localisation: element.localisation,
                                    // pictoMap: false,
                                    type: type ?? ""
                                })
                            } else {
                                this.rowData.push({
                                    nom: element.nom,
                                    prenom: element.prenom,
                                    email: element.email,
                                    role: element.roles,
                                    societe: element.societe,
                                    id: element.id,
                                    crpcen: element.crpcen,
                                })
                            }
                        })
                    }
                })
            }
        })
    }

    /**
     * Méthode appelée lorsque la grille est prête.
     *
     * @param {GridReadyEvent} params Objet contenant les paramètres liés à l'état prêt de la grille.
     * Inclut des références à l'API et aux autres informations pertinentes.
     * @return {void} Aucune valeur de retour. La méthode initialise l'API de la grille.
     */
    onGridReady(params: GridReadyEvent) {
        this.gridResRecherches = params.api;

    }

    /**
     * Affiche la fiche client en fonction de l'événement déclenché par un clic sur une cellule.
     *
     * @param {CellDoubleClickedEvent} event - Événement contenant les données associées à la cellule cliquée.
     * @return {void} Cette méthode n'a pas de valeur de retour.
     */
    showFicheClient(event: CellDoubleClickedEvent) {
        this.loading.set(true);
        this.rechercheAvanceeService.rechercheRapideEtudeNot(event.data.crpcen).subscribe({
            next: (value) => {
                if ('empty' in value) {
                    console.log("c'est vide chef");
                    this.loading.set(false);
                } else {
                    const doublon = this.checkDoublonRechercheNot(value)
                    if (doublon !== -1) {
                        this._selectedFiche$.next(this.historiqueResultatRecherche.getValue()[doublon])

                    } else {
                        this.historiqueResultatRecherche.next(this.historiqueResultatRecherche.getValue().concat(value))
                        this._selectedFiche$.next(this.historiqueResultatRecherche.getValue()[this.historiqueResultatRecherche?.getValue().length - 1])
                    }
                    this.ficheClientService.switchOngletToDisplay('client')
                    this.rechercheRapideService.setView('containerFiche')
                    this.loading.set(false);
                }
            },
            error: (e: Error) => {
                this.loading.set(false);
                console.log(e.message)
            }
        })
        this.ficheClientService.switchOngletToDisplay('client')
    }

    /**
     * Méthode appelée lors du changement de l'état d'une case à cocher, utilisée pour gérer l'ajout ou la suppression de marqueurs de carte basés sur les données associées à une ligne.
     *
     * @param {boolean} checked Indique si la case à cocher est activée (true) ou désactivée (false).
     * @param {any} rowData Données associées à la ligne contenant des informations nécessaires pour traiter les coordonnées et le contenu du popup du marqueur.
     * @return {void} Cette fonction ne retourne aucune valeur.
     */
    onCheckboxChange(checked: boolean, rowData: any): void {

        const adresse = `${rowData.adresse} ${rowData.cp} ${rowData.ville}`;

        if (checked) {
            this.rechercheAvanceeService.getCoordAdresse(adresse).subscribe({
                next: (res: any) => {

                    if (res.features.length > 0) {
                        this.coordMap = [...this.coordMap, {
                            coords: res.features[0].geometry.coordinates.reverse(),
                            popup: `${rowData.entreprise} <br> ${adresse}`
                        }]


                    }
                    if (this.coordMap.length > 0) {


                    }
                }
            });
        } else {
            this.coordMap = this.coordMap.filter((marker: any) => marker.popup !== `${rowData.entreprise} <br> ${adresse}`)
        }
    }

    /**
     * Affiche ou masque une carte utilisant Leaflet en basculant l'état actuel.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    showLeafletMap() {
        this.showMap = !this.showMap;
    }


    /**
     * Sélectionne et ajoute toutes les valeurs disponibles à un champ spécifique dans le formulaire
     * selon la liste choisie.
     *
     * @param {string} listeChoisie - Le nom de la liste à sélectionner (par exemple 'departement', 'activite', etc.).
     *                                Ce paramètre détermine les valeurs spécifiques à récupérer et à ajouter
     *                                au champ correspondant du formulaire.
     * @return {void} Ne retourne pas de valeur.
     */
    selectAll(listeChoisie: string): void {
        const form = this.rechercheAvanceeService.recherche_avancee_form;

        const mapping: Record<string, () => any> = {
            departement: () => this.liste_departements_et_regions.subscribe({
                next: (deps: Departements[]) => this.departement_array.patchValue(deps)
            }),
            activite: () => {
                const activites = this.liste_activites.map((activite: any) => activite.nom);
                form.get('activite')?.patchValue(activites);
            },
            type_client: () => {
                const typeClient = this.liste_type_client.map(type => type.nom);
                form.get('type_client')?.patchValue(typeClient);
            },

        };

        // Vérification dynamique et exécution
        if (mapping[listeChoisie]) {
            mapping[listeChoisie]();
        } else {
            console.error(`Liste choisie invalide: ${listeChoisie}`);
        }
    }

    /**
     * Réinitialise les valeurs associées à une liste choisie dans le formulaire de recherche avancée.
     *
     * @param {string} listeChoisie - Nom de la liste à réinitialiser. Doit correspondre à l'une des clés définies
     * dans le mapping (par exemple : "departement", "activite", "statut_client", etc.).
     *
     * @return {void} - Cette méthode ne retourne aucune valeur.
     */
    clearAll(listeChoisie: string) {
        const form = this.rechercheAvanceeService.recherche_avancee_form;

        const mapping: Record<string, () => any> = {
            departement: () => this.departement_array.patchValue([]),
            activite: () => form.get('activite')?.patchValue([]),
            type_client: () => form.get('type_client')?.patchValue([]),
        };

        // Vérification dynamique et exécution
        if (mapping[listeChoisie]) {
            mapping[listeChoisie]();
        } else {
            console.error(`Liste choisie invalide: ${listeChoisie}`);
        }
    }

    /**
     * Redirige vers une route spécifique selon la valeur actuelle du signal `indicateur`.
     *
     */
    goToIndicateur() {

        switch (this.indicateur()) {
            case 'recherche-rapide':
                this.router.navigateByUrl('clients/recherche-rapide')
                break;
            case 'ouverture-compte':
                this.router.navigateByUrl('clients/creation-client')
                break;
        }
    }

    /**
     * Ouvre le panneau autocomplete quand l’input reçoit le focus,
     * même si le champ de recherche est vide.
     */
    focusInput() {
        if (!this.search()) {
            this.search.set(' ');
            setTimeout(() => {
                this.search.set('');
            }, 0);
        }

        setTimeout(() => {
            if (this.autocompleteTrigger) {
                this.autocompleteTrigger.openPanel();
            }
        }, 100);
    }


    /**
     * Supprime un département de la liste des départements sélectionnés.
     * Met à jour le signal `selectedDepartements` en filtrant celui à supprimer,
     * puis met à jour le FormControl associé.
     *
     * @param departement - Le département à retirer
     */
    remove(departement: Departements): void {
        this.selectedDepartements.update(departements =>
            departements.filter(d => d.code !== departement.code)
        );
        this.departement_array.patchValue(this.selectedDepartements());
        this.recherche_avancee_group.get('departement')?.patchValue(this.selectedDepartements());
    }

    /**
     * Gère la sélection d'un département depuis l'autocomplete.
     *
     * - Récupère le code du département sélectionné.
     * - Cherche l'objet département correspondant dans la liste filtrée.
     * - Si trouvé et non déjà sélectionné, l'ajoute à la liste des départements sélectionnés.
     * - Met à jour les FormControls associés avec la nouvelle sélection.
     * - Réinitialise le champ de recherche.
     *
     * @param event - L'événement de sélection provenant de MatAutocomplete
     */
    selected(event: MatAutocompleteSelectedEvent): void {
        const selectedCode = event.option.value;
        const departement = this.filteredDepartements.find(dep => dep.code === selectedCode);

        if (!departement) return;

        if (!this.selectedDepartements().some(d => d.code === departement.code)) {
            this.selectedDepartements.update(deps => [...deps, departement]);
            this.departement_array.patchValue(this.selectedDepartements());

            const departements = this.flatDepartementArray(this.departement_array);
            this.recherche_avancee_group.get('departement')?.patchValue(departements);
        } else {
            this.remove(departement);
        }

        this.search.set('');
    }

    /**
     * Transforme un tableau d'éléments en un tableau de codes.
     * Si un élément est un objet, retourne sa propriété `code`,
     * sinon retourne l'élément tel quel.
     *
     * @param departementArray - FormControl contenant un tableau d'éléments
     * @returns Un tableau de codes
     */
    flatDepartementArray(departementArray: FormControl) {
        return departementArray.value.map((item: any) => typeof item === 'object' ? item.code : item);
    }

    navigateSwitchView(value: string) {
        this.fromRecherche.set(value);
        this.rechercheRapideService.setView('recherche')
    }

    checkDoublonRechercheNot(valueToCompare: any) {
        const tableauHistorique = this.historiqueResultatRecherche.getValue()
        let doublon: number = -1;
        tableauHistorique.map((v, index) => {
            if (v.type == 'client') {
                if (v.etude.crpcen == valueToCompare.etude.crpcen) {
                    doublon = index
                }
            }
        })
        return doublon
    }

    hasAtLeastOneValue(): boolean {
        return Object.entries(this.recherche_avancee_group.value).some(([key, value]) => {
            if (key === 'plateforme' || key === 'etudeOrUser') {
                return false;
            }
            if (Array.isArray(value)) {
                return value.length > 0;
            }
            return value !== null && value !== '';
        });
    }

}
