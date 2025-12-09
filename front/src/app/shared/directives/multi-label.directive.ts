import {Directive, Input, ElementRef, Renderer2} from '@angular/core';

@Directive({
    selector: '[appMultiLabel]',
    standalone: true,
})
export class MultiLabelDirective {
    @Input() items: any[] = [];

    constructor(private el: ElementRef, private renderer: Renderer2) {
    }

    /**
     * Méthode appelée lorsqu'une ou plusieurs des liaisons d'entrée d'un composant changent.
     * Cette méthode met à jour le texte affiché en fonction des éléments présents dans la liste `items`.
     * Elle ajuste l'affichage en fonction de la longueur du nom du premier élément, du nombre total d'éléments
     * et de la longueur cumulée des noms des éléments.
     *
     * @return {void} Ne renvoie aucune valeur. Met à jour directement l'élément DOM lié.
     */
    ngOnChanges() {
        const firstItemName = this.items[0].nom;
        let label!: string;
        const totalLength = this.items.reduce((sum, item) => sum + item.nom.length, 0);
        if (this.items[0].nom.length > 25) {
            // Cas où le premier item a une longueur > 10
            label = `${this.items[0].nom.slice(0, 25)}...`;
            if (this.items.length > 1) {
                label += ` + ${this.items.length - 1}`;
            }
        } else if (totalLength > 10) {
            // Cas où la longueur totale dépasse 10
            label = `${this.items[0].nom.slice(0, 25)}...`;
            if (this.items.length > 1) {
                label += ` + ${this.items.length - 1}`;
            }
        } else {
            // Cas où la longueur totale est <= 10
            label = this.items.map(item => item.nom).join(', ');
        }

        this.renderer.setProperty(this.el.nativeElement, 'innerText', label);
    }

}
