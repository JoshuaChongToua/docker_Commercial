import {Injectable, signal, WritableSignal} from '@angular/core';
import {FormBuilder, FormGroup, Validators} from "@angular/forms";
import {ibanValidator} from "../../../../../shared/validators/ibanValidator";
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../../environment/environment";
import {ToolsService} from "../../../../../shared/services/tools/tools.service";

@Injectable({
    providedIn: 'root'
})
export class CreationAbonnementService {

    today: Date = new Date()
    aboActif: WritableSignal<any> = signal(null)

    loaderAbo: WritableSignal<boolean> = signal(false)

    constructor(private http: HttpClient, private fb: FormBuilder, private toolsService: ToolsService) {
    }

    /**
     * FormGroup représentant le formulaire de création d'un abonnement.
     * Ce formulaire inclut les champs suivants :
     * - quantite_credits : Champ pour indiquer la quantité de crédits. Requis.
     * - prix_unitaire_ht : Champ pour indiquer le prix unitaire hors taxes. Requis.
     * - moyen_paiement : Champ pour sélectionner le moyen de paiement, par défaut 'prélèvement'. Requis.
     * - date_debut_abonnement : Champ pour indiquer la date de début de l'abonnement. Requis.
     * - duree_engagement : Champ pour indiquer la durée d'engagement en mois, par défaut 12 mois. Requis.
     * - titulaire : Champ pour indiquer le titulaire de l'abonnement. Requis.
     * - iban : Champ pour indiquer le numéro IBAN. Nécessite un IBAN valide et est requis.
     * - bic : Champ pour indiquer le code BIC. Nécessite un format valide et est requis.
     *
     * Le formulaire est configuré pour effectuer les validations lors du déclenchement de l'événement "blur".
     */
    creationAbonnementForm: FormGroup = this.fb.group({
            quantite: [{value: null, disabled: false}, [Validators.required, Validators.pattern('^[0-9]*$')]],
            prix_unitaire_ht: [{
                value: null,
                disabled: false
            }, [Validators.required, Validators.pattern('^[0-9]+(.[0-9]+)?$')]],
            moyenPaiement: [{value: 'prelevement', disabled: false}, Validators.required],
            debutAbo: [{value: this.today, disabled: false}, Validators.required],
            engagement: [{value: 12, disabled: false}, Validators.required],
            titulaire: [{value: null, disabled: false}, Validators.required],
            iban: [{value: null, disabled: false}, [Validators.required, ibanValidator()]],
            bic: [{
                value: null,
                disabled: false
            }, [Validators.required, Validators.pattern('^[A-Za-z0-9]{8}$|^[A-Za-z0-9]{11}$')]]
        },
        {
            updateOn: 'blur'
        }
    )

    /**
     * Récupère les informations de l'abonnement actif pour une étude donnée.
     *
     * @param {number} etudeId - L'identifiant unique de l'étude pour laquelle les informations d'abonnement actif sont récupérées.
     * @return {void} Cette méthode ne retourne aucune valeur, mais met à jour les données de l'abonnement actif via `aboActif`.
     */
    getAbonnementActifEtude(etudeId: number) {
        this.loaderAbo.set(true)
        this.http.get(environment.apiNotURL + '/commercial/getAbonnementActif/' + etudeId).subscribe({
            next: (v: any) => {
                this.loaderAbo.set(false)
                this.aboActif.set(v)
            },
            error: (e: Error) => {
                this.loaderAbo.set(false)
                console.log(e.message)
            }
        })
    }

    /**
     * Envoie les données du formulaire de création d'abonnement au serveur.
     *
     * @param {number} etudeId - L'identifiant de l'étude pour laquelle l'abonnement est créé.
     * @return {Observable<any>} Une réponse de l'API contenant le résultat de l'opération d'envoi.
     */
    sendCreationAbonnement(etudeId: number) {
        const cleanIban = this.cleanIban(this.creationAbonnementForm?.get('iban')?.value);
        this.creationAbonnementForm?.get('iban')?.patchValue(cleanIban);
        return this.http.post(environment.apiNotURL + '/commercial/creationAbonnement/' + etudeId, this.creationAbonnementForm.value)
    }

    /**
     * Envoie une requête HTTP POST pour modifier un abonnement existant.
     * La méthode récupère l'identifiant de l'abonnement actif et les données du formulaire `creationAbonnementForm`,
     * et les utilise pour effectuer la requête.
     *
     * @return {Observable<Object>} Retourne un Observable contenant la réponse de la requête HTTP POST.
     */
    sendModificationAbonnement() {
        const aboId: number = this.aboActif()?.id


        const cleanIban = this.cleanIban(this.creationAbonnementForm?.get('iban')?.value);
        this.creationAbonnementForm?.get('iban')?.patchValue(cleanIban);
        return this.http.post(environment.apiNotURL + '/commercial/modificationAbonnement/' + aboId, this.creationAbonnementForm.value)
    }


    /**
     * Remplit un formulaire éditable avec les données d'un abonnement actif.
     *
     * Cette méthode récupère les informations depuis un abonnement actif
     * et remplit les champs correspondants dans le formulaire de création
     * d'abonnement. Si un avenant est présent, les informations de ce dernier
     * sont utilisées pour certains champs, sinon les informations par défaut
     * de l'abonnement actif sont utilisées.
     *
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    fillEditableForm() {
        console.log(this.aboActif().statut_paiement.moyen_paiement);
        this.creationAbonnementForm.get('quantite')?.patchValue(this.aboActif().nb_credits);
        this.creationAbonnementForm.get('prix_unitaire_ht')?.patchValue((this.aboActif().prix_ht / this.aboActif().nb_credits).toFixed(2))
        this.creationAbonnementForm.get('debutAbo')?.patchValue(this.aboActif().date_debut)
        this.creationAbonnementForm.get('engagement')?.patchValue(this.aboActif().duree_engagement)
        this.creationAbonnementForm.get('titulaire')?.patchValue(this.aboActif().statut_paiement.titulaire_compte)

        if (this.aboActif().lastAvenant != null) {
            this.creationAbonnementForm.get('moyenPaiement')?.patchValue(this.aboActif().lastAvenant.moyen_paiement)
            this.creationAbonnementForm.get('iban')?.patchValue(this.aboActif().lastAvenant.iban)
            this.creationAbonnementForm.get('bic')?.patchValue(this.aboActif().lastAvenant.bic)
        } else {
            this.creationAbonnementForm.get('moyenPaiement')?.patchValue(this.aboActif().statut_paiement.moyen_paiement)
            this.creationAbonnementForm.get('iban')?.patchValue(this.aboActif().statut_paiement.iban)
            this.creationAbonnementForm.get('bic')?.patchValue(this.aboActif().statut_paiement.bic)
        }
    }

    /**
     * Active les champs éditables du formulaire d'abonnement.
     * Cette méthode permet de rendre les champs 'moyenPaiement', 'iban' et 'bic' modifiables
     * en les activant dans le formulaire lié.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    disableNonEditableFields() {
        this.creationAbonnementForm.get('quantite')?.disable();
        this.creationAbonnementForm.get('prix_unitaire_ht')?.disable()
        this.creationAbonnementForm.get('debutAbo')?.disable()
        this.creationAbonnementForm.get('engagement')?.disable()
        this.creationAbonnementForm.get('titulaire')?.disable()
    }

    cleanIban(iban: string): string {
        return iban ? iban.replace(/\s+/g, '') : '';
    }

    cloturerAbonnement(idABonnement: number, date_cloture: Date, etudeId: number) {
        const date = new Date(date_cloture);
        this.http.post(environment.apiNotURL + '/commercial/cloturerAbonnement/' + idABonnement, date).subscribe({
            next: (response) => {
                this.toolsService.openSnackBar('success','La date de clôture de l\'abonnement a bien été prise en compte' )
                this.getAbonnementActifEtude(etudeId)
            },
            error: (error) => {
                this.toolsService.openSnackBar('error', error.message)

            }
        })
    }


}
