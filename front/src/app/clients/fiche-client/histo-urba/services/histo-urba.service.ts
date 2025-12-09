import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {BehaviorSubject} from "rxjs";
import {environment} from "../../../../../environment/environment";
import {Urbanisme} from "../interface/urbanisme.interface";

@Injectable({
    providedIn: 'root'
})
export class HistoUrbaService {

    constructor(private http: HttpClient) {
    }

    /**
     * Observable représentant une liste d'objets Urbanisme.
     * Cette variable est un BehaviorSubject initialisé avec un tableau vide.
     * Elle permet de suivre les modifications de la liste et de notifier les abonnés en temps réel.
     *
     * @type {BehaviorSubject<Urbanisme[]>}
     */
    _histoUrbaListe$ = new BehaviorSubject<Urbanisme[]>([])
    /**
     * Renvoie un Observable représentant l'historique des données urbaines.
     *
     * @return {Observable} Observable contenant les données de l'historique urbain.
     */
    get histoUrbaListe$() {
        return this._histoUrbaListe$.asObservable();
    }

    urbaNotLoaded = 0

    loadingUrbaListe: WritableSignal<boolean> = signal(false)

    /**
     * Récupère toutes les données d'urbanisme pour une plateforme spécifique en fonction de l'identifiant client.
     *
     * @param {string} plateforme - La plateforme pour laquelle récupérer les données d'urbanisme (ex : 'NOT', 'EP', 'NR').
     * @param {number} idClient - L'identifiant du client pour lequel les données d'urbanisme doivent être récupérées.
     * @param {boolean} [forceReload=false] - Indique si la liste doit être rechargée même si elle a été récemment chargée.
     * @return {void} - Cette méthode ne retourne pas de valeur directement mais met à jour les données d'urbanisme en interne.
     */
    getAllUrba(plateforme: string, idClient: number, forceReload: boolean = false) {
        switch (plateforme) {
            case 'NOT':
                // if (Date.now() - this.erpNotLoaded <= 600000 && !forceReload) {
                //     return
                // }
                this.loadingUrbaListe.set(true)
                this.http.get<Urbanisme[]>(environment.apiNotURL + '/commercial/getAllUrba/' + idClient).subscribe({
                    next: (res) => {
                        console.log(res)
                        this.loadingUrbaListe.set(false)
                        this.urbaNotLoaded = Date.now()
                        this._histoUrbaListe$.next(res)
                    },
                    error: (e: Error) => {
                        this.loadingUrbaListe.set(false)
                        console.log(e.message)
                    }
                })
                break
            case 'EP':
                break
            case 'NR':
            default :
                break

        }
    }
}
