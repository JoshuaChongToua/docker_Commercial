import {Component, EventEmitter, Output} from '@angular/core';
import {ICellRendererAngularComp} from "ag-grid-angular";
import {ICellRendererParams} from "ag-grid-community";
import {FormControl, ReactiveFormsModule} from "@angular/forms";

@Component({
    selector: 'app-custom-toggleswitch-ag-grid',
    standalone: true,
    imports: [
        ReactiveFormsModule
    ],
    templateUrl: './custom-toggleswitch-ag-grid.component.html',
    styleUrl: './custom-toggleswitch-ag-grid.component.sass'
})
export class CustomToggleswitchAgGridComponent implements ICellRendererAngularComp {

    @Output() actionToDo = new EventEmitter();

    switchControl: FormControl = new FormControl(false);

    params !: any
    componentParent: any;
    idConcerne !: number
    action!: string
    etat !: boolean

    /**
     * Initialise le composant avec les paramètres fournis.
     *
     * @param {object} params - Les paramètres d'initialisation pour le composant. Contient des propriétés comme `value`, `etat`, `customAction`, et un contexte avec `componentParent`.
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    agInit(params: any): void {
        this.params = params
        this.componentParent = this.params.context.componentParent;
        this.idConcerne = params.value
        this.etat = params.etat;
        this.action = params.customAction

        this.switchControl.patchValue(this.etat)

        this.switchControl.valueChanges.subscribe(v => this.switchAction())
    }

    /**
     * Met à jour l'élément de rendu de cellule avec les nouveaux paramètres fournis.
     *
     * @param {ICellRendererParams<any>} params Les nouveaux paramètres utilisés pour rafraîchir le rendu de la cellule.
     * @return {boolean} Renvoie true si le rendu a été rafraîchi avec succès, sinon false.
     */
    refresh(params: ICellRendererParams<any>): boolean {
        return true;
    }

    /**
     * Exécute une action spécifique basée sur la propriété `action` de l'objet.
     * Manipule un utilisateur en appelant une méthode du parent du composant,
     * selon la valeur de l'action indiquée.
     *
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    switchAction() {
        switch (this.action) {
            case 'bloquer-debloquer':
                this.componentParent.bloquerDebloquerUtilisateur(this.params.data.id)
                break
            case  'isMasque':
                if(this.etat == false || null){
                    console.log(this.etat)
                    this.componentParent.masquerErp(this.params.data.id, this.params.data)
                console.log(this.params.data)
                }else{
                    this.componentParent.retablirErp(this.params.data.id, this.params.data)
                    console.log(this.etat)
                        console.log(this.params.data)
                }
               break
        }
    }
}
