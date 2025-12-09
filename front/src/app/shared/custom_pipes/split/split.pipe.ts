import { Pipe, PipeTransform } from '@angular/core';

@Pipe({
  name: 'customSplit',
  standalone: true
})
export class SplitPipe implements PipeTransform {

  transform(value: string, size : number = 4,separator : string = ' '): unknown {
      if (!value) return [];

      const cleanValue = value.replace(/\s+/g, '');
      return cleanValue.replace(
          new RegExp(`.{1,${size}}`, 'g'),
          (match) => match + separator
      ).trim();

  }

}
