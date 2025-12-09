import {Component} from '@angular/core';
import {ICellRendererAngularComp} from "ag-grid-angular";
import {ICellRendererParams} from "ag-grid-community";
import {MatCheckboxModule} from "@angular/material/checkbox";

@Component({
    selector: 'app-custom-checkbox-ag-grid',
    standalone: true,
    imports: [MatCheckboxModule],
    templateUrl: './custom-checkbox-ag-grid.component.html',
    styleUrl: './custom-checkbox-ag-grid.component.sass'
})
export class CustomCheckboxAgGridComponent implements ICellRendererAngularComp {
    params !: any

    /**
     * Initialise le composant avec les paramètres fournis.
     *
     * @param {ICellRendererParams} params - Les paramètres utilisés pour configurer le renderer de cellule.
     * @return {void} - Ne retourne aucune valeur.
     */
    agInit(params: ICellRendererParams) {
        this.params = params;
    }

    /**
     * Met à jour l'affichage du composant avec de nouveaux paramètres.
     *
     * @param {ICellRendererParams<any>} params - Les nouveaux paramètres à appliquer au rendu de la cellule.
     * @return {boolean} Retourne true si la mise à jour a bien été effectuée.
     */
    refresh(params: ICellRendererParams<any>): boolean {
        this.params = params;
        return true;
    }

    /**
     * Gestionnaire d'événement appelé lorsque l'état d'une case à cocher change.
     *
     * @param {Object} event - L'objet événement qui contient des informations sur l'état de la case à cocher.
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    onCheckboxChange(event: any) {
        const checked = event.target.checked;
        if (this.params.onCheckboxChange) {
            this.params.onCheckboxChange(checked, this.params.data);
        }
    }

}
