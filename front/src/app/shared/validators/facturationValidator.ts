import { AbstractControl, ValidationErrors, ValidatorFn, Validators } from '@angular/forms';

/**
 * Valideur personnalisé pour le contrôle de formulaire de facturation.
 * Ce validateur gère les champs d'adresse de facturation (`adresse_facturation`, `ville_facturation`,
 * `cp_facturation`) en fonction de l'état du champ `adresse_facturation_differente`.
 * Si `adresse_facturation_differente` est activé, les champs liés à l'adresse de facturation
 * deviennent obligatoires et le champ `cp_facturation` doit avoir exactement 5 caractères.
 * Si désactivé, les validateurs sont supprimés de ces champs.
 *
 * @return {ValidatorFn} Fonction de validateur pour appliquer la logique de validation aux contrôles concernés.
 */
export function facturationValidator(): ValidatorFn {
    return (formGroup: AbstractControl): ValidationErrors | null => {

        const facturationDifferente = formGroup.get('adresse_facturation_differente')?.value;
        const fields = ['adresse_facturation', 'ville_facturation', 'cp_facturation'];

        fields.forEach(field => {
            const control = formGroup.get(field);
            if (facturationDifferente) {
                // Ajouter le validateur "required" si facturation_differente est activée
                if (!control?.hasValidator(Validators.required)) {
                    control?.setValidators([Validators.required]);
                    if (field === "cp_facturation") {
                        control?.setValidators([Validators.required,Validators.minLength(5), Validators.maxLength(5)]);
                    }
                    console.log('ca active')
                }
            } else {
                // Supprimer le validateur "required" si facturation_differente est désactivée
                if (control?.hasValidator(Validators.required)) {
                    control?.clearValidators();
                    console.log('ca desactive')
                }
            }
            // Met à jour la validité du champ sans émettre d'événement global
            control?.updateValueAndValidity({ onlySelf: true, emitEvent: false });
        });

        return null;
    };
}
