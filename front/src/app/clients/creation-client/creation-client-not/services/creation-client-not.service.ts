import {Injectable} from '@angular/core';
import {FormBuilder, FormControl, FormGroup, Validators} from "@angular/forms";
import {environment} from "../../../../../environment/environment";
import {HttpClient} from "@angular/common/http";
import {villeFromApi} from "../../interface/villeFromApi.interface";
import {facturationValidator} from "../../../../shared/validators/facturationValidator";
import {BehaviorSubject, Observable} from "rxjs";

@Injectable({
    providedIn: 'root'
})
export class CreationClientNotService {


    constructor(private fb: FormBuilder, private http: HttpClient) {
    }

    liaison_ou_creation_etude: FormControl = new FormControl();
    adresse_facturation_differente: FormControl = new FormControl(false);
    search_etude_by_crpcen: FormControl = new FormControl('', [
        Validators.required,
        Validators.minLength(5)
    ]);

    _listeFormesJuridiques$: BehaviorSubject<any> = new BehaviorSubject([]);
    get listeFormesJuridiques$(): Observable<any> {
        return this._listeFormesJuridiques$.asObservable();
    }

    NOT_creationEtudeFormGroup: FormGroup = this.fb.group({
        societe: [null, Validators.required],
        forme_juridique: [null, Validators.required],
        crpcen: [null, [Validators.required, Validators.minLength(5)]],
        siren: [null, [Validators.required, Validators.minLength(9), Validators.maxLength(9)]],
        telephone: [null, [Validators.required, Validators.minLength(10)]],
        adresse: [null, Validators.required],
        ville: [null, Validators.required],
        cp: [null, [Validators.required, Validators.minLength(5), Validators.maxLength(5)]],
        adresse_facturation_differente: this.adresse_facturation_differente,
        adresse_facturation: [null],
        ville_facturation: [null],
        cp_facturation: [null],
        tenantId: [null],
        groupe_etude: [null],
    }, {validators: facturationValidator()});

    NOT_creationUtilisateurFormGroup: FormGroup = this.fb.group({
        nom: [null, Validators.required],
        prenom: [null, Validators.required],
        civilite: [null, Validators.required],
        email: [null, [Validators.required, Validators.email]],
        roles: [null, Validators.required],
    })


    /**
     * Envoie une requête HTTP POST pour effectuer une recherche d'étude commerciale via l'API Not.
     * La requête utilise les données du formulaire 'search_etude_by_crpcen' pour former le corps de la requête.
     *
     * @return {Observable<Object>} Observable contenant la réponse de l'API suite à la requête.
     */
    sendRechercheNot() {
        return this.http.post(environment.apiNotURL + '/commercial/recherche-etude', this.search_etude_by_crpcen.value,)
    }

    /**
     * Crée un client Not en envoyant les données nécessaires à l'API.
     *
     * @param {number} crpcen - Numéro d'identification du centre régional ou point de contact.
     * @return {Observable<Object>} Retourne un observable contenant la réponse de l'API après la création du client.
     */
    createClientNot(crpcen: number) {
        const body = {
            crpcen,
            ...this.NOT_creationUtilisateurFormGroup.value
        };
        return this.http.post(`${environment.apiNotURL}/commercial/create-client`, body);
    }

    /**
     * Recherche les informations des villes en fonction d'un code postal via une API.
     *
     * @param {string} cp - Code postal pour lequel rechercher les informations des communes.
     * @return {Observable<villeFromApi[]>} Observable contenant la liste des villes correspondant au code postal fourni.
     */
    rechercheApiVille(cp: string) {
        return this.http.get<villeFromApi[]>('https://geo.api.gouv.fr/communes?codePostal=' + cp)
    }

    /**
     * Cette méthode combine les données des formulaires Not_creationEtudeFormGroup et Not_creationUtilisateurFormGroup,
     * et envoie une requête HTTP POST pour créer une étude et un utilisateur Not.
     *
     * @return {Observable<Object>} Retourne un Observable contenant la réponse de l'API après la création de l'étude et de l'utilisateur.
     */
    createEtudeAndUserNot() {
        const data = {...this.NOT_creationEtudeFormGroup.value, ...this.NOT_creationUtilisateurFormGroup.value}
        return this.http.post(`${environment.apiNotURL}/commercial/create-etude-and-user`, data)
    }

    /**
     * Envoie un lien pour réinitialiser le mot de passe à l'adresse e-mail spécifiée.
     *
     * @return {Observable<Object>} Observable représentant la réponse HTTP de la requête.
     */
    sendLienReinitialisationPassword() {
        const email = {email: this.NOT_creationUtilisateurFormGroup.value.email};
        return this.http.post(`${environment.apiNotURL}/commercial/send-lien-reinitialisation-password-creation-client`, email)
    }

    /**
     * Récupère toutes les études disponibles à partir de l'API externe.
     *
     * @return {Observable<Object>} Observable contenant la réponse de l'API, incluant toutes les études.
     */
    getAllEtudes() {
        return this.http.get(`${environment.apiNotURL}/commercial/getAllEtudes`)
    }

    getFormesJuridiques() {
        this.http.get(environment.apiNotURL + '/commercial/getListeFormeJuridique').subscribe({
            next: (v: any) => {
                this._listeFormesJuridiques$.next(v)
            },
            error: (e: any) => {
                // console.log(e)
            }
        })
    }
}
