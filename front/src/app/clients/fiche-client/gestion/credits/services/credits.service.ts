import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../../environment/environment";

@Injectable({
    providedIn: 'root'
})
export class CreditsService {

    solde: WritableSignal<number> = signal(0)
    soldeDernierAchat: WritableSignal<number> = signal(0)
    refreshData: WritableSignal<boolean> = signal(false)

    constructor(private http: HttpClient) {
    }

    /**
     * Réinitialise les crédits pour un client spécifié.
     *
     * @param {number} idClient - L'identifiant unique du client dont les crédits doivent être réinitialisés.
     * @return {Observable<any>} Une observable représentant la réponse de la requête HTTP.
     */
    resetCredits(idClient: number) {
        return this.http.get(environment.apiNotURL + '/commercial/reset-credits/' + idClient)
    }


    getCurrentSolde(idClient: number) {
        return this.http.get(environment.apiNotURL + '/commercial/getSolde/' + idClient)
    }

    refreshSolde(idClient: number) {
        this.http.get(environment.apiNotURL + '/commercial/getSolde/' + idClient).subscribe({
            next: (v: any) => {
                this.solde.set(v.solde)
                this.soldeDernierAchat.set(v.solde_dernier_achat)
                this.refreshData.set(true)

            },
            error: (e: Error) => {
                console.log(e.message)
            }
        })
    }

    recupInfosDernierRechargementCredits(etudeId: number, type: 'abonnement' | 'pack') {
        this.http.get(environment.apiNotURL + '/commercial/getInfosDernierRechargementCredits/' + type + '/' + etudeId).subscribe({
            next: (data) => {

            },
            error: (err: Error) => {
                console.log(err.message);
            }
        })
    }
}
