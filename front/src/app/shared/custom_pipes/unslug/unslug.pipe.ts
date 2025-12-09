import {Pipe, PipeTransform} from '@angular/core';

@Pipe({
    name: 'unslug',
    standalone: true
})
export class UnslugPipe implements PipeTransform {

    transform(value: string, ...args: unknown[]): unknown {
        if (!value) {
            return value;
        }
        return value.replace(/[_-]/g, ' ');
    }

}
