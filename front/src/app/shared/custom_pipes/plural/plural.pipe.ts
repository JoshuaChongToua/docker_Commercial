import { Pipe, PipeTransform } from '@angular/core';

@Pipe({
  name: 'plural',
  standalone: true
})
/**
 * Un pipe Angular pour gérer la pluralisation des mots en fonction d'une valeur numérique.
 *
 * @example
 *   {{ 1 | plural:'élément' }}    // Affiche "1 élément"
 *   {{ 3 | plural:'élément' }}    // Affiche "3 éléments"
 *   {{ 2 | plural:'cheval':'chevaux' }} // Affiche "2 chevaux"
 *
 * @param value Le nombre à afficher.
 * @param singular La forme singulière du mot.
 * @param plural (Optionnel) La forme plurielle du mot. Par défaut, ajoute un "s" à la forme singulière.
 * @returns Une chaîne contenant la valeur suivie du mot au singulier ou au pluriel selon le cas.
 */
export class PluralPipe implements PipeTransform {

  transform(value: number, singular: string, plural: string = singular + 's'): unknown {
    return `${value} ${value === 1 || value === 0 ? singular : plural}`;
  }

}
