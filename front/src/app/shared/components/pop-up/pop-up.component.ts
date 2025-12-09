import {Component, Inject} from '@angular/core';
import {MAT_DIALOG_DATA} from "@angular/material/dialog";
import {Clipboard} from '@angular/cdk/clipboard';
import {MatTooltip} from "@angular/material/tooltip";

@Component({
    selector: 'app-pop-up',
    standalone: true,
    imports: [
        MatTooltip
    ],
    templateUrl: './pop-up.component.html',
    styleUrl: './pop-up.component.sass'
})
export class PopUpComponent {
    constructor(@Inject(MAT_DIALOG_DATA) public data: any, private clipboard: Clipboard) {
    }

    /**
     * Copie une valeur spécifique dans le presse-papiers.
     *
     * La méthode utilise le service "clipboard" pour copier la propriété "cleErp"
     * contenue dans l'objet "data" dans le presse-papiers.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    copyClipBoard() {
        this.clipboard.copy(this.data.cleErp)
    }
}
