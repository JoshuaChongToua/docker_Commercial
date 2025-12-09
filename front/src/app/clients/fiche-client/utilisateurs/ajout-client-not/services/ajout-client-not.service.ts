import { Injectable } from '@angular/core';
import { FormBuilder, FormGroup, Validators } from "@angular/forms";
import { environment } from "../../../../../../environment/environment";
import { HttpClient } from "@angular/common/http";


@Injectable({
    providedIn: 'root'
})
export class AjoutClientNotService {

    constructor(private fb: FormBuilder, private http: HttpClient) {
    }

    /**
     * Formulaire de création d'un utilisateur dans une étude Notariale.
     *
     */
    NOT_creationUtilisateurFormGroup: FormGroup = this.fb.group({
        nom: [null, Validators.required],
        prenom: [null, Validators.required],
        civilite: [null, Validators.required],
        email: [null, [Validators.required, Validators.pattern('^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,}$')]],
        roles: [null, Validators.required],
    })



    /**
     * Crée un client Not en envoyant les données nécessaires à l'API.
     *
     * @param {number} etudeId - id de  l'etude.
     * @return {Observable<Object>} Retourne un observable contenant la réponse de l'API après la création du client.
     */
    createClientNot(etudeId: number) {

        const body = {
            etudeId,
            ...this.NOT_creationUtilisateurFormGroup.value
        };
        return this.http.post(`${environment.apiNotURL}/commercial/ajout-client`, body);
    }

    /**
     * Envoie un lien pour réinitialiser le mot de passe à l'adresse e-mail spécifiée.
     *
     * @return {Observable<Object>} Observable représentant la réponse HTTP de la requête.
     */
    sendLienReinitialisationPassword() {
        const email = { email: this.NOT_creationUtilisateurFormGroup.value.email };
        return this.http.post(`${environment.apiNotURL}/commercial/send-lien-reinitialisation-password-creation-client`, email)
    }


}
