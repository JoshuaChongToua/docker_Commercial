import {AbstractControl, ValidationErrors, ValidatorFn} from "@angular/forms";

export function compareDateValidator(date_debut: string, date_fin: string): ValidatorFn {

    return (ctrl: AbstractControl): ValidationErrors | null => {

        if (!ctrl.get(date_debut) || !ctrl.get(date_fin)) {
            return {
                confirmDateValidator: 'invalid control names'
            };
        }
        if (ctrl.get(date_debut)!.value && ctrl.get(date_fin)!.value) {
            const debut = new Date(ctrl.get(date_debut)!.value).getTime()
            const fin = new Date(ctrl.get(date_fin)!.value).getTime()
            if (debut >= fin) {
                return {
                    confirmDateValidator: 'date debut supérieure ou égale à date de fin'
                };
            } else {
                return null
            }

        } else {
            return {
                dateManquante: 'date manquante'
            };
        }
    }
}

