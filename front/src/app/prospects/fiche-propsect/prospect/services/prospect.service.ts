import {Injectable, signal, WritableSignal} from '@angular/core';

@Injectable({
    providedIn: 'root'
})
export class ProspectService {

    constructor() {
    }

    editInfoProspect: WritableSignal<boolean> = signal(false)

    currentClientId: number | null = null;
}
