import {AbstractControl, ValidationErrors, ValidatorFn} from "@angular/forms";

// FR 76 1027 8394 0200 0213 2560 188
export function ibanValidator(): ValidatorFn {

    return (ctrl: AbstractControl): ValidationErrors | null => {
        const value = ctrl.value;
        if (!value) {
            return {invalidIban: 'Iban non renseigné'};
        }

        let ibanTemp = ctrl.value.replace(/[^a-zA-Z0-9]/g, '');

        // Vérification de la longueur de l'IBAN FR (27 caractères)
        if (ibanTemp.substring(0, 2) === 'FR' && ibanTemp.length !== 27) {
            return {invalidIban: 'La longueur de l\'IBAN doit être de 27 caractères.'};
        }

        ibanTemp = ibanTemp.slice(4) + ibanTemp.slice(0, 4);

        const tableConversion: any = {
            "A": 10,
            "B": 11,
            "C": 12,
            "D": 13,
            "E": 14,
            "F": 15,
            "G": 16,
            "H": 17,
            "I": 18,
            "J": 19,
            "K": 20,
            "L": 21,
            "M": 22,
            "N": 23,
            "O": 24,
            "P": 25,
            "Q": 26,
            "R": 27,
            "S": 28,
            "T": 29,
            "U": 30,
            "V": 31,
            "W": 32,
            "X": 33,
            "Y": 34,
            "Z": 35
        };

        let ibanFinal = '';

        // Conversion des lettres en chiffres
        for (let index = 0; index < ibanTemp.length; index++) {
            if (ibanTemp[index] in tableConversion) {
                ibanFinal += tableConversion[ibanTemp[index]];
            } else {
                ibanFinal += ibanTemp[index];
            }
        }

        // Calcul du reste de la division par 97
        let i = 0;
        let n: any = '';

        while (i < ibanFinal.length) {
            if (i === 0) {
                n = parseInt(ibanFinal.slice(i, i + 9)) % 97;
                i += 9;
            } else {
                if (i + 7 <= ibanFinal.length) {
                    n = parseInt(n + ibanFinal.slice(i, i + 7)) % 97;
                } else {
                    n = parseInt(n + ibanFinal.slice(i)) % 97;
                }
                i += 7;
            }
        }

        // Si le résultat final du modulo n'est pas 1, l'IBAN est invalide
        return n === 1 ? null : {invalidIban: 'IBAN invalide.'};
    }
}

