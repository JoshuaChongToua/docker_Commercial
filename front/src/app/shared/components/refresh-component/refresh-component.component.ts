import {Component, EventEmitter, Output} from '@angular/core';

@Component({
    selector: 'app-refresh-component',
    standalone: true,
    imports: [],
    templateUrl: './refresh-component.component.html',
    styleUrl: './refresh-component.component.sass'
})
export class RefreshComponentComponent {
    @Output() refresh: EventEmitter<boolean> = new EventEmitter();

    /**
     * Émet un événement pour signaler un rafraîchissement.
     * Utilise l'objet `refresh` pour transmettre la valeur `true`.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    emitRefresh() {
        this.refresh.emit(true);
    }
}
