import {Injectable} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../../environment/environment";
import {BehaviorSubject} from "rxjs";

@Injectable({
    providedIn: 'root'
})
export class HistoriqueCreditsAjoutesService {

    constructor(private http: HttpClient) {
    }

    private _historiqueCreditsAjoutes$: BehaviorSubject<any[]> = new BehaviorSubject<any[]>([]);
    get historiqueCreditsAjoutes$() {
        return this._historiqueCreditsAjoutes$.asObservable();
    }

    getHistoriqueCreditsAjoutes(etudeId: number) {
        return this.http.get(environment.apiNotURL + '/commercial/getHistoriqueCreditsAjoutes/' + etudeId).subscribe({
            next: (data: any) => {
                const histoTab: any[] = []
                if (data && data.length > 0) {
                    data.map((v: any) => {
                        histoTab.push({
                            date: v.created_at,
                            motif: v.libelle,
                            quantite: v.nb_credit
                        })
                    })
                    this._historiqueCreditsAjoutes$.next(histoTab)
                }
            },
            error: (error: any) => {
                console.log(error.message);
            }
        })
    }
}
