import { Injectable, signal, WritableSignal} from '@angular/core';
import {FormBuilder, FormControl, FormGroup, Validators} from "@angular/forms";
import {environment} from "../../../../../../environment/environment";
import {HttpClient} from "@angular/common/http";
import { villeFromApi } from '../../../../creation-client/interface/villeFromApi.interface';



@Injectable({
    providedIn: 'root'
})
export class AdresseFacturationService {

    constructor(private fb: FormBuilder, private http: HttpClient) {
    }

    loadingAdresseFacturation: WritableSignal<boolean> = signal(false)

    facturation_adresse: FormControl = new FormControl('')
    facturation_code_postal: FormControl = new FormControl('')
    facturation_ville: FormControl = new FormControl('')

    adresseFacturationForm: FormGroup = this.fb.group({
        adresse: [this.facturation_adresse,Validators.required],
        code_postal: [this.facturation_code_postal, Validators.compose([Validators.required, Validators.minLength(5), Validators.maxLength(5)])],
        ville: [this.facturation_ville, Validators.required],
    })

    /**
     * Envoie l'adresse de facturation modifiée au serveur pour une étude spécifique.
     *
     * @param {number} etudeId - L'identifiant de l'étude pour laquelle l'adresse de facturation doit être mise à jour.
     * @return {void} - Ne retourne aucune valeur.
     */
    sendAdresseAdresseFacturation(etudeId: number) {

        return this.http.post(environment.apiNotURL + '/commercial/edit-adresse-facturation/' + etudeId, this.adresseFacturationForm.value)
    }

    rechercheApiVille(cp: string) {
            return this.http.get<villeFromApi[]>('https://geo.api.gouv.fr/communes?codePostal=' + cp)
        }



}
