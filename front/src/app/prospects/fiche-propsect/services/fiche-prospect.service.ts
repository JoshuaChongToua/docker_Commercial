import {Injectable, signal, WritableSignal} from '@angular/core';

@Injectable({
    providedIn: 'root'
})
export class FicheProspectService {

    constructor() {
    }

    ongletToDisplay: WritableSignal<string> = signal('prospect');

    switchOngletToDisplay(onglet: string) {
        this.ongletToDisplay.set(onglet);
    }
}
