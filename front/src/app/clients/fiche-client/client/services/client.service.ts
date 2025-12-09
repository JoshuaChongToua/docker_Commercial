import {Injectable, signal, WritableSignal} from '@angular/core';


@Injectable({
    providedIn: 'root'
})
export class ClientService {

    constructor() {
    }

    editInfoUser: WritableSignal<boolean> = signal(false)

    currentClientId: number | null = null;

}
