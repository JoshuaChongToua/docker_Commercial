import {Pipe, PipeTransform} from '@angular/core';

@Pipe({
    name: 'initiales',
    standalone: true
})
export class InitialesPipe implements PipeTransform {

    transform(value: any, ...args: unknown[]): unknown {

        if (!value) {
            return ''
        }
        const initialPrenom = value.prenom.slice(0, 1);
        const initialNom = value.nom.slice(0, 1);
        
        return initialPrenom + initialNom;
    }

}
