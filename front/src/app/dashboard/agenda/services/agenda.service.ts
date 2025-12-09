import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../environment/environment";
import {BehaviorSubject} from "rxjs";

@Injectable({
    providedIn: 'root'
})
export class AgendaService {

    _liste_event$: BehaviorSubject<any> = new BehaviorSubject(null);
    get liste_event$() {
        return this._liste_event$.asObservable();
    }

    commercialSelect: WritableSignal<any> = signal("")

    constructor(private http: HttpClient) {
    }

    getEventsForCurrentUser($idComercial = null) {
        this.http.post(environment.apiURL + '/api/agenda/getEvents', $idComercial, {}).subscribe({
            next: (liste_event) => {
                this._liste_event$.next(liste_event)
            },
            error: (error) => {
                console.log(error.message);
            }
        })
    }

    getEventsForAllUser() {
        this.http.get(environment.apiURL + '/api/agenda/getEventsForAllUser').subscribe({
            next: (liste_event) => {
                this._liste_event$.next(liste_event)
            },
            error: (error) => {
                console.log(error.message);
            }
        })
    }


}
