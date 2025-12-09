import {Pipe, PipeTransform} from '@angular/core';

@Pipe({
    name: 'sortieNumTel',
    standalone: true
})
export class SortieNumTelPipe implements PipeTransform {

    transform(value: string, plateforme: string): string {
        if (!value || !plateforme) {
            return ''
        }

        switch (plateforme) {
            case 'NOT':
                if (value.startsWith('+33')) {
                    return value.replace('+33', '3')
                } else {
                    return value.replace('0', '3')
                }
            case 'EP':
                if (value.startsWith('+33')) {
                    return value.replace('+33', '1')
                } else {
                    return value.replace('0', '1')
                }
            case 'NR':
                if (value.startsWith('+33')) {
                    return value.replace('+33', '2')
                } else {
                    return value.replace('0', '2')
                }
            default :
                return value
        }


    }

}
