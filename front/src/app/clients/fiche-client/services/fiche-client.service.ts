import {Injectable, signal, WritableSignal} from '@angular/core';
import {environment} from "../../../../environment/environment";
import {HttpClient} from "@angular/common/http";
import {Logiciel} from "../../../shared/interfaces/logiciel.interface";
import {Observable, of, tap} from 'rxjs';

@Injectable({
    providedIn: 'root'
})
export class FicheClientService {

    constructor(private http: HttpClient) {
    }

    ongletToDisplay: WritableSignal<string> = signal('client');
    logiciels: WritableSignal<Logiciel[]> = signal<Logiciel[]>([]);
    private listLogicielLoaded: number = 0;

    switchOngletToDisplay(onglet: string, ancre?: string) {
        this.ongletToDisplay.set(onglet)

        if (ancre) {
            setTimeout(() => {
                const element = document.getElementById(ancre);
                if (element) {
                    element.scrollIntoView({behavior: 'smooth', block: 'center'});
                }
            }, 1000);
        }
    }

    getALlLogiciels(forceReload: boolean = false): Observable<Logiciel[]> {
        if (Date.now() - this.listLogicielLoaded <= 3600000 && !forceReload && this.logiciels().length > 0) {
            // 'of' = opérateur RxJS, il crée un Observable à partir d'une valeur statique
            // Il émet immédiatement la valeur fournie puis se termine
            // Ici, on retourne les données en cache sous forme d'Observable
            return of(this.logiciels());
        }
        return this.http.get<Logiciel[]>(environment.apiNotURL + '/commercial/getAllLogiciels').pipe(
            // 'tap' = opérateur RxJS, il permet d'exécuter des effets de bord
            // Il n'altère pas les données qui transitent dans l'Observable
            // Il est utilisé pour des actions comme la mise en cache, les logs, etc.
            tap((data: Logiciel[]) => {
                this.listLogicielLoaded = Date.now();
                this.logiciels.set(data);
            })
        );
    }
}
