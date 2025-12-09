import {AbstractControl, FormArray, FormControl, FormGroup, ValidationErrors} from '@angular/forms';
import {Injectable} from '@angular/core';


@Injectable({
    providedIn: 'root'
})
export class ErrorHandler {

    private tabErreurs!: { [key: string]: string };
    private message!: string;


    /**
     * Vérifie si un contrôle a une erreur basée sur son état de validité
     * et s'il a été modifié ou touché par l'utilisateur.
     *
     * @param control Le contrôle AbstractControl à vérifier.
     * @return Retourne true si le contrôle est invalide et a été soit modifié (dirty) soit touché (touched). Retourne false sinon.
     */
    private static hasError(control: AbstractControl): boolean {
        return control.invalid && (control.dirty || control.touched);
    }

    /**
     * Gère les erreurs de validation dans un formulaire donné et met à jour la liste des erreurs fournies.
     *
     * @param {FormGroup} form Le groupe de formulaire à surveiller pour les changements de valeurs et les erreurs de validation.
     * @param {any} tabErreurs La table d'erreurs à mettre à jour en fonction des erreurs trouvées dans les champs du formulaire.
     * @return {void} Ne retourne aucune valeur.
     */
    public handleErrors(form: FormGroup, tabErreurs: any) {
        this.tabErreurs = tabErreurs;
        form.valueChanges.subscribe(() => {
            if (form.invalid) {
                this.findErrorsInForm(form.controls);
            }

        });
    }


    /**
     * Analyse les erreurs présentes dans un formulaire ou ses éléments enfants (FormGroup, FormArray, FormControl).
     * Cette méthode parcourt récursivement les contrôles du formulaire pour identifier et traiter les erreurs.
     *
     * @param {Object} mainFormAVerif - Un objet contenant les contrôles du formulaire (FormGroup, FormArray ou FormControl) à vérifier.
     * Les clés de cet objet correspondent aux noms des champs du formulaire.
     *
     * @return {void} - Ne retourne rien, mais traite les erreurs détectées dans les contrôles du formulaire.
     */
    private findErrorsInForm(mainFormAVerif: { [key: string]: AbstractControl }) {

        Object.keys(mainFormAVerif).forEach((champ: string) => {
            if (mainFormAVerif[champ] instanceof FormGroup) {
                // a voir si problème car fonction recursive
                const secondaryForm: FormGroup = mainFormAVerif[champ] as FormGroup;
                this.findErrorsOnForm(secondaryForm, champ);
                this.findErrorsInForm(secondaryForm.controls);
            } else if (mainFormAVerif[champ] instanceof FormArray) {
                // a voir qu'est ce on balance dans le formArray, car jsp comment afficher les erreurs des index*
                const secondaryForm: FormGroup = mainFormAVerif[champ] as FormGroup;

                this.findErrorsInForm(secondaryForm.controls );
            } else if (mainFormAVerif[champ] instanceof FormControl) {

                this.findErrorInFormControl(mainFormAVerif, champ);
            }
        })
    }

    /**
     * Vérifie les erreurs présentes sur un formulaire et effectue une action spécifique si des erreurs sont trouvées.
     *
     * @param {FormGroup} formAVerif Le formulaire à vérifier pour les erreurs.
     * @param {string} champ Le nom du champ pour lequel les erreurs doivent être traitées.
     * @return {void} Cette méthode ne retourne rien, elle gère les erreurs détectées en interne.
     */
    private findErrorsOnForm(formAVerif: FormGroup, champ: string) {
        if (formAVerif.errors) {
            this.getFormControlErrorText(formAVerif.errors, champ);
        }
    }


    /**
     * Vérifie si un champ du formulaire contient une erreur et récupère le texte associé à cette erreur.
     *
     * @param formulaireAVerif - Objet représentant un formulaire où chaque clé est associée à un AbstractControl à vérifier.
     * @param nomChamp - Nom du champ dans le formulaire à vérifier pour détecter une erreur.
     * @return Retourne rien, exécute uniquement une méthode pour récupérer et gérer le texte d'erreur associé si une erreur est détectée.
     */
    private findErrorInFormControl(formulaireAVerif: { [key: string]: AbstractControl }, nomChamp: string) {

        if (ErrorHandler.hasError(formulaireAVerif[nomChamp])) {
            this.getFormControlErrorText(formulaireAVerif[nomChamp].errors as ValidationErrors, nomChamp);
        }
    }

    /**
     * Fournit le message d'erreur correspondant à un champ de formulaire donné en fonction des erreurs associées.
     *
     * @param {ValidationErrors} errors - Objet contenant les erreurs de validation associées au champ de formulaire.
     * @param {string} champ - Nom du champ de formulaire pour lequel le message d'erreur doit être déterminé.
     * @return {void} - Met à jour `this.message` avec le texte de l'erreur et sauvegarde cette erreur dans `this.tabErreurs`.
     */
    private getFormControlErrorText(errors: ValidationErrors, champ: string) {

        if (errors['required']) {
            this.message = 'Ce champ est requis';
        } else if (errors['email']) {
            this.message = 'Adresse mail invalide';
        } else if (errors['confirmEqual'] && (champ === 'email' || champ == 'confirm_email')) {
            this.message = 'Les adresses mail  doivent être identiques';
        } else if (errors['confirmEqual'] && (champ === 'password' || champ === 'confirm_password') ) {
            this.message = 'Les mots de passes doivent être identiques';
        } else if (errors['pattern']) {
            this.message = 'Le format est invalide';
        } else if (errors['emailExist']) {
            this.message = 'Cet email est déjà utilisé';
        } else if (errors['crpcenExist']) {
            this.message = 'Ce crpcen est déjà utilisé';
        } else if (errors['crpcenNotExist']) {
            this.message = 'Ce crpcen n\'existe pas';
        } else if (errors['sirenExist']) {
            this.message = 'Ce siren est déjà utilisé';
        }
        // min et max pour les valeurs numériques
        else if (errors['min']) {
            this.message = 'Le format est trop court';
        } else if (errors['max']) {
            this.message = 'Le format est trop long';
        }
        // maxLength et minLength pour la longueur d'un string
        else if (errors['minlength']) {
            this.message = `Le format attendu est de minimum ${errors['minlength'].requiredLength} caracteres`;
        } else if (errors['maxlength']) {
            this.message = `Le format attendu est de maximum ${errors['maxlength'].requiredLength} caracteres`;
        } else {
            this.message = '';
        }
        this.tabErreurs[champ] = this.message;
        console.log(this.tabErreurs);



        // TO DO
        // } else if (ctrl.hasError('siren')) {
        //      this.message = 'Aucune entreprise ayant ce siren retrouvée'
        // } else if (ctrl.hasError('siren_nb_caracteres')) {
        //      this.message = 'Nombre invalide de caractères pour le siren'

    }

}
