import { Pipe, PipeTransform } from '@angular/core';

@Pipe({
  name: 'trimExtraSpaces',
  standalone: true
})
export class TrimPipe implements PipeTransform {

    transform(value: string): string {
        return value?.replace(/\s+/g, ' ').trim();
    }


}
