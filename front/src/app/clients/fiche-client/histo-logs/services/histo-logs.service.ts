import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../environment/environment";
import {BehaviorSubject} from "rxjs";
import {Logs} from "../interface/logs.interface";

@Injectable({
    providedIn: 'root'
})
export class HistoLogsService {

    constructor(private http: HttpClient) {
    }


    _histoLogsListe$ = new BehaviorSubject<Logs[]>([])

    get histoLogsListe$() {
        return this._histoLogsListe$.asObservable();
    }

    erpNotLoaded = 0


    loadingLogsListe: WritableSignal<boolean> = signal(false)

    getAllModification(plateforme: string, idClient: number, forceReload: boolean = true) {
        this.getModifications(plateforme, idClient);
    }

    getModifications(plateforme: string, idClient: number) {
        this.loadingLogsListe.set(true)
        this.http.get<Logs[]>(environment.apiURL + '/api/modification/fiche/client/' + idClient +'/logs').subscribe({
            next: (res) => {
                this.loadingLogsListe.set(false)
                this.erpNotLoaded = Date.now()
                this._histoLogsListe$.next(res)
            },
            error: (e: Error) => {
                this.loadingLogsListe.set(false)
            }
        })
    }
}
