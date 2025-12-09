import {Injectable, signal, WritableSignal} from '@angular/core';
import {environment} from "../../../../../../environment/environment";
import {HttpClient} from "@angular/common/http";
import {BehaviorSubject} from "rxjs";

@Injectable({
    providedIn: 'root'
})
export class InfosProspectService {


    constructor(private http: HttpClient) {
    }

    private _infosProspect$: BehaviorSubject<any> = new BehaviorSubject<any>(null);
    get infosProspect$() {
        return this._infosProspect$.asObservable();
    }

    private _infosAllPlateformes$: BehaviorSubject<any> = new BehaviorSubject<any>(null);
    get infosAllPlateformes$() {
        return this._infosAllPlateformes$.asObservable();
    }

    private _infosListeActivites$: BehaviorSubject<any> = new BehaviorSubject<any>(null);
    get infosListeActivites$() {
        return this._infosListeActivites$.asObservable();
    }

    private _infosListeLogiciels$: BehaviorSubject<any> = new BehaviorSubject<any>(null);
    get infosListeLogiciels$() {
        return this._infosListeLogiciels$.asObservable();
    }

    private _infosListeFormesJuridiques$: BehaviorSubject<any> = new BehaviorSubject<any>(null);
    get infosListeFormesJuridiques$() {
        return this._infosListeFormesJuridiques$.asObservable();
    }

    loadingInfosProspect: WritableSignal<boolean> = signal(false)

    getInfosProspect(idProspect: number) {
        this.loadingInfosProspect.set(true);

        this.http.get(environment.apiURL + '/api/getInfosProspect/' + idProspect).subscribe({
            next: (v: any) => {
                this.loadingInfosProspect.set(false);
                if (v) {
                    const infoProspect = v;
                    if (v.logiciel_id) {
                        this.getLogiciel(v.plateforme?.libelle, v.logiciel_id)?.subscribe(logiciel => {
                            this._infosProspect$.next({
                                ...infoProspect,
                                logiciel
                            });
                        });
                    } else {
                        this._infosProspect$.next(v)
                    }
                }
            },
            error: (e: Error) => {
                this.loadingInfosProspect.set(false);
                console.log(e.message);
            }
        });
    }


    getAllPlateformes() {
        this.http.get(environment.apiURL + '/api/getAllPlateformes').subscribe({
            next: (v: any) => {
                if (v) {
                    this._infosAllPlateformes$.next(v);
                }
            },
            error: (e: Error) => {
                console.log(e.message)
            }
        })
    }

    getListeActivites() {
        this.http.get(environment.apiURL + '/api/getListeActivites').subscribe({
            next: (v: any) => {
                if (v) {
                    this._infosListeActivites$.next(v);
                }
            },
            error: (e: Error) => {
                console.log(e.message)
            }
        })
    }

    getListeLogiciels() {
        this.http.get(environment.apiNotURL + '/commercial/getAllLogiciels').subscribe({
            next: (v: any) => {
                if (v) {
                    this._infosListeLogiciels$.next(v);
                }
            },
            error: (e: Error) => {
                console.log(e.message)
            }
        })

    }

    getLogiciel(plateforme: string, idLogiciel: number) {
        if (plateforme === "NOT") {
            return this.http.get(environment.apiNotURL + '/commercial/getLogiciel/' + idLogiciel)
        }
        return null
    }

    getListeFormeJuridique() {
        this.http.get(environment.apiNotURL + '/commercial/getListeFormeJuridique').subscribe({
            next: (v: any) => {
                this._infosListeFormesJuridiques$.next(v)
            },
            error: error => {
                console.error(error);
            }
        })
    }


}
