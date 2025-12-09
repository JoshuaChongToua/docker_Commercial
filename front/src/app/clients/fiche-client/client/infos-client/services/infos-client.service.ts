import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../../environment/environment";
import {BehaviorSubject} from "rxjs";
import {
    InfosProspectService
} from "../../../../../prospects/fiche-propsect/prospect/infos-prospect/services/infos-prospect.service";

@Injectable({
    providedIn: 'root'
})
export class InfosClientService {

    constructor(private http: HttpClient, private infosProspectService: InfosProspectService) {
    }

    private _infosClient$: BehaviorSubject<any> = new BehaviorSubject(null);
    get infosClient$() {
        return this._infosClient$.asObservable();
    }

    private _infosAllClient$: BehaviorSubject<any> = new BehaviorSubject(null);
    get infosAllClient$() {
        return this._infosAllClient$.asObservable();
    }

    private _infosAllCommerciaux$: BehaviorSubject<any> = new BehaviorSubject(null);
    get infosAllCommerciaux$() {
        return this._infosAllCommerciaux$.asObservable();
    }

    loadingInfosClient: WritableSignal<boolean> = signal(false);


    getInfosClient(etudeId: number, plateforme: string | null = null) {
        this.loadingInfosClient.set(true)
        this.http.get(environment.apiNotURL + '/commercial/getInfosClient/' + etudeId).subscribe({
            next: (v: any) => {
                this.loadingInfosClient.set(false)
                if (v) {
                    this.infosProspectService.getListeActivites();
                    this.infosProspectService.infosListeActivites$.subscribe(activites => {
                        if (activites && activites.length > 0) {
                            const activiteNotaire = activites.find((a: any) => a.id === 1);
                            if (activiteNotaire) {
                                v.activite = activiteNotaire;
                                this._infosClient$.next(v);
                            }
                        } else {
                            this._infosClient$.next(v);
                        }
                    });
                }
            },
            error: (e: Error) => {
                this.loadingInfosClient.set(false)
                console.log(e.message)
            }
        })
    }

    getInfosAllClientOfThisEtude(etudeId: number) {
        this.loadingInfosClient.set(true)
        this.http.get(environment.apiNotURL + '/commercial/getInfosAllClientOfThisEtude/' + etudeId).subscribe({
            next: (v: any) => {
                if (v) {
                    this._infosAllClient$.next(v);
                }
            },
            error: (e: Error) => {
                console.log(e.message)
            }
        })
    }

    getInfosAllCommerciaux() {
        this.loadingInfosClient.set(true)
        this.http.get(environment.apiURL + '/api/getAllCommerciaux').subscribe({
            next: (v: any) => {
                if (v) {
                    this._infosAllCommerciaux$.next(v);
                }
            },
            error: (e: Error) => {
                console.log(e.message)
            }
        })
    }
}
