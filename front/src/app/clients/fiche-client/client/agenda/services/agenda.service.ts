import {Injectable, signal, WritableSignal} from '@angular/core';
import {environment} from "../../../../../../environment/environment";
import {HttpClient} from "@angular/common/http";
import {BehaviorSubject, map, Observable, retry, combineLatest} from "rxjs";

@Injectable({
    providedIn: 'root'
})
export class AgendaService {

    private _showList$: BehaviorSubject<any> = new BehaviorSubject([]);
    get showList$(): Observable<any[]> {
        return this._showList$.asObservable();
    }

    eventLoaded: WritableSignal<any> = signal(false)


    constructor(private http: HttpClient) {
    }

    /**
     * Récupère les alertes et les rendez-vous
     * @param etudeId
     */
    getAllAlertesAndRendezVousByClientFromThisMonth(etudeId: number) {
        this.eventLoaded.set(false)
        combineLatest([
            this.http.post(environment.apiURL + '/api/getAllAlertesByClientFromThisMonth', etudeId),
            this.http.post(environment.apiURL + '/api/getAllRendezVousByClientFromToday', etudeId),
        ]).pipe(
            map(([alertes, rendezVous]: any) => ({alertes, rendezVous})),
            retry(3)
        ).subscribe(data => {
            this.eventLoaded.set(true)
            this._showList$.next(data);
        })
    }

    getAllAlertesAndRendezVousByProspectFromThisMonth(prospectId: number) {
        this.eventLoaded.set(false)
        combineLatest([
            this.http.post(environment.apiURL + '/api/getAllAlertesByProspectFromThisMonth', prospectId),
            this.http.post(environment.apiURL + '/api/getAllRendezVousByProspectFromToday', prospectId),
        ]).pipe(
            map(([alertes, rendezVous]: any) => ({alertes, rendezVous})),
            retry(3)
        ).subscribe(data => {
            this.eventLoaded.set(true)
            this._showList$.next(data);
        })
    }


}
