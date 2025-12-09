import {Injectable, signal, WritableSignal} from '@angular/core';
import {BehaviorSubject, Observable} from "rxjs";
import {RechercheRapideClientService} from "../../../clients/recherche-rapide/services/recherche-rapide-client.service";
import {FicheClientService} from "../../../clients/fiche-client/services/fiche-client.service";
import {FicheProspectService} from "../../../prospects/fiche-propsect/services/fiche-prospect.service";
import {RechercheProspectsService} from "../../../prospects/recherche-prospects/services/recherche-prospects.service";
import {Router} from "@angular/router";

@Injectable({
    providedIn: 'root'
})
export class HistoriqueRecherchesService {


    constructor(
        private rechercheRapideService: RechercheRapideClientService,
        private ficheClientService: FicheClientService,
        private rechercheProspectService: RechercheProspectsService,
        private ficheProspectService: FicheProspectService,
        private router: Router
    ) {
    }


    /**
     * Variable utilisée pour stocker et gérer l'historique des résultats de recherches.
     * Implémente un BehaviorSubject qui maintient un tableau réactif des résultats de recherches
     * et permet de notifier les abonnés des mises à jour ou modifications.
     *
     * @type {BehaviorSubject<any[]>}
     */
    public _historiqueResultatsRecherches$: BehaviorSubject<any[]> = new BehaviorSubject<any[]>([])
    /**
     * Retourne un observable représentant l'historique des résultats de recherches.
     *
     * @return {Observable} Observable contenant les données de l'historique des résultats de recherches.
     */
    get historiqueResultatsRecherches$(): Observable<any> {
        return this._historiqueResultatsRecherches$.asObservable()
    }

    /**
     * Représente un sujet comportemental (BehaviorSubject) qui conserve l'état actuel de la fiche sélectionnée.
     * Ce sujet peut être utilisé pour émettre et souscrire aux changements de la fiche sélectionnée dans une application.
     * Initialisé avec une chaîne de caractères vide par défaut.
     *
     * @type {BehaviorSubject<any>}
     */
    public _selectedFiche$: BehaviorSubject<any> = new BehaviorSubject('')
    /**
     * Accède à l'observable de la fiche sélectionnée.
     *
     * @return {Observable} Retourne un observable de la fiche actuellement sélectionnée.
     */
    get selectedFiche$(): Observable<any> {
        return this._selectedFiche$.asObservable()
    }

    switchingFiche: WritableSignal<boolean> = signal(false)

    /**
     * Change la fiche sélectionnée en fonction de l'index fourni.
     *
     * @param {number} index - L'index de la fiche à sélectionner dans les résultats de recherche historiques.
     * @param type
     * @return {void} - Ne retourne aucune valeur.
     */
    changeSelectedFiche(index: number, type: 'client' | 'prospect'): void {
        this.switchingFiche.set(true)
        this._selectedFiche$.next(this._historiqueResultatsRecherches$.getValue()[index])
        //plus aucune fiche dans la fermeture suite à fermeture fiche
        if (this._selectedFiche$.getValue()) {
            if (this._selectedFiche$.getValue().type == 'client') {
                this.router.navigateByUrl('clients/recherche-rapide')
                this.ficheClientService.ongletToDisplay.set('client')
                this.rechercheRapideService.setView('containerFiche')
            }
            if (this._selectedFiche$.getValue().type == 'prospect') {
                this.router.navigateByUrl('prospects/recherche-prospects')
                this.ficheProspectService.ongletToDisplay.set('prospect')
                this.rechercheProspectService.setView('containerFiche')
            }
        }
        this.resetComponent()
    }

    resetComponent() {
        //Important ne pas retirer pour que la reinitialisations du composant parent "CLient" soit complete à chaque changement de fiche.
        setTimeout(() => {
            this.switchingFiche.set(false)
        }, 0)
    }
}
