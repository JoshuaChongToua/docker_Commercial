import {Injectable, signal, WritableSignal} from '@angular/core';
import {FormBuilder, FormControl, FormGroup} from "@angular/forms";
import {HttpClient} from "@angular/common/http";
import {BehaviorSubject, forkJoin, map, Observable} from "rxjs";
import {Departements} from "../../../shared/interfaces/departements.interface";
import {environment} from "../../../../environment/environment";
import {Regions} from "../../../shared/interfaces/regions.interface";
import {EtudeNot} from "../../../shared/interfaces/etudeNot.interface";
import {UserNot} from "../../../shared/interfaces/userNot.interface";
import {EmptyResponse} from "../../../shared/interfaces/emptyResponse.interface";

@Injectable({
    providedIn: 'root'
})
export class RechercheAvanceeService {

    constructor(private http: HttpClient, private fb: FormBuilder) {
    }

    searchLoaded: WritableSignal<boolean> = signal(false)
    searchUserLoaded: WritableSignal<boolean> = signal(false)
    loading: WritableSignal<boolean> = signal(false)

    plateformeControl: FormControl = new FormControl('NOTA-RISQUES-URBA')
    searchEtudeOrUserControl: FormControl = new FormControl('etude')

    departementsFrance !: Departements[];
    regionsFrance !: Regions[];
    _departementsParRegion$ = new BehaviorSubject<any[]>([]);
    _resultatsRechercheAvancee$ = new BehaviorSubject<(EtudeNot[] | UserNot[] | EmptyResponse)[]>([]);

    /**
     * Retourne un Observable contenant les départements par région.
     *
     * @return {Observable<any>} Un Observable qui émet les données des départements par région.
     */
    get departementsParRegion$() {
        return this._departementsParRegion$.asObservable();
    }

    /**
     * Retourne un observable de la propriété `_resultatsRechercheAvancee$`.
     * Cet observable est utilisé pour suivre les changements des résultats de recherche avancée.
     *
     * @return {Observable} Un observable des résultats de recherche avancée.
     */
    get resultatsRechercheAvancee$() {
        return this._resultatsRechercheAvancee$.asObservable();
    }


    recherche_avancee_form: FormGroup = this.fb.group({
        departement: [null],
        activite: [[]],
        type_client: [[]],
        plateforme: this.plateformeControl,
        etudeOrUser: this.searchEtudeOrUserControl,
        crpcen: [null],
        entreprise: [null],
        nom_dirigeant: [null],
        nom_utilisateur: [null],
        prenom_utilisateur: [null],
        adresse_email_utilisateur: [null],

    });

    /**
     * Récupère les régions et départements depuis une API externe et met à jour les données locales.
     * Les départements sont associés à leur région respective. Les données des régions et des départements
     * sont triées par ordre alphabétique avant d'être utilisées.
     *
     * @return {void} Cette méthode ne retourne pas de valeur directement. Les données des régions et des départements
     * sont mises à jour localement et un observateur (_departementsParRegion$) est renseigné avec les départements
     * enrichis des noms de leurs régions.
     */
    getDepartementsEtRegions(): void {

        forkJoin({
            regions: this.http.get<Regions[]>('https://geo.api.gouv.fr/regions'),
            departements: this.http.get<Departements[]>('https://geo.api.gouv.fr/departements')
        }).subscribe({
            next: ({regions, departements}) => {

                this.regionsFrance = regions.sort((a, b) => a.nom.localeCompare(b.nom));
                this.departementsFrance = departements.sort((a, b) => a.nom.localeCompare(b.nom));

                this._departementsParRegion$.next(
                    this.regionsFrance.flatMap(region =>
                        this.departementsFrance
                            .filter(departement => departement.codeRegion === region.code)
                            .map(departement => ({
                                ...departement,
                                region: region.nom // Ajout du nom de la région à chaque département
                            }))
                    )
                );

            },
            error: (err) => {
                console.error('Erreur lors du chargement des données:', err);
            }
        });
    }


    /**
     * Méthode permettant d'exécuter une recherche avancée en fonction des informations fournies dans le formulaire,
     * y compris les départements et les plateformes sélectionnées. Les résultats sont récupérés via des appels API
     * et associés aux plateformes correspondantes.
     *
     * @return {void} Cette méthode ne retourne pas de valeur, mais met à jour les données de résultats de recherche
     *                via un observable et gère l'état de chargement et de recherche.
     */
    onRechercheAvancee() {
        this.searchLoaded.set(false);
        this.searchUserLoaded.set(false);
        this.loading.set(true);

        const plateforme: string = this.recherche_avancee_form.get('plateforme')?.value;

        // Préparation des requêtes
        const apiRequests: Observable<any>[] = [];

        // if (plateforme === 'NATURALS-RISKS') {
        //     const naturalsRisksRequest = this.http.get<Regions[]>('https://geo.api.gouv.fr/regions').pipe(
        //         map((response) => ({ plateforme: plateforme, reponses: response }))
        //     );
        //     apiRequests.push(naturalsRisksRequest);
        // }
        if (plateforme === 'NOTA-RISQUES-URBA') {
            const apiUrl = this.getApiUrl(plateforme);
            const postRequest = this.http.post<EtudeNot[] | UserNot[] | EmptyResponse>(
                apiUrl,
                this.recherche_avancee_form.value
            ).pipe(
                map((response) => ({ plateforme: plateforme, reponses: response }))
            );
            apiRequests.push(postRequest);
        } else {
            this.loading.set(false);
            this._resultatsRechercheAvancee$.next([])
            return;
        }

        forkJoin(apiRequests).subscribe({
            next: (responses: any) => {
                if(!responses[0].reponses.no_filter) {
                    const resultatsFinal = responses.reduce((acc: any, curr: any) => {
                        acc[curr.plateforme] = curr.reponses;
                        return acc;
                    }, {} as Record<string, any[]>);
                    this._resultatsRechercheAvancee$.next(resultatsFinal);
                    if (this.searchEtudeOrUserControl.value === "etude") {
                        this.searchLoaded.set(true);
                    } else {
                        this.searchUserLoaded.set(true)
                    }
                }
                this.loading.set(false);
            },
            error: (err) => {
                console.error('Erreur lors de la récupération des données :', err);
                this.loading.set(false);
            }
        });
    }



    /**
     * Retourne l'URL de l'API correspondante en fonction de la valeur fournie.
     *
     * @param {string} value - Nom de l'API ou service spécifique pour lequel l'URL est requise.
     * @return {string} L'URL associée à l'API donnée ou une chaîne vide si aucune correspondance n'est trouvée.
     */
    private getApiUrl(value: string): string {
        if (value == 'NOTA-RISQUES-URBA') {
            return environment.apiNotURL + '/commercial/recherche-avancee';
        }
        // TODO:: ajouter les url pour les diff api
        // else if (value == 'NATURALS-RISKS') {
        //     return 'https://geo.api.gouv.fr/regions'
        // } else if (value == 'ERE-PRO') {
        //     return 'une url ere-pro'
        // }
        else {
            return '';
        }
    }

    /**
     * Effectue une recherche rapide d'une étude Not en fonction du CRPCEN fourni.
     *
     * @param {string} crpcenEtude - Le numéro CRPCEN de l'étude à rechercher.
     * @return {Observable<EtudeNot | UserNot | EmptyResponse>} Un Observable contenant les informations de l'étude trouvée (EtudeNot ou UserNot)
     *         ou une réponse vide (EmptyResponse) si aucune étude correspondante n'est trouvée.
     */
    rechercheRapideEtudeNot(crpcenEtude: string): Observable<EtudeNot | UserNot | EmptyResponse> {

        return this.http.post<EtudeNot | UserNot | EmptyResponse>(environment.apiNotURL + '/commercial/recherche-rapide/etude', {crpcen: crpcenEtude})
    }

    /**
     * Cette méthode récupère les coordonnées géographiques pour une adresse donnée.
     *
     * @param {string} adresse L'adresse pour laquelle obtenir les coordonnées géographiques.
     * @return {Observable<any>} Un Observable contenant les données de réponse du service de géocodage.
     */
    getCoordAdresse(adresse: string) {

        return this.http.get('https://data.geopf.fr/geocodage/search?q=' + adresse)
    }

}
