import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../environment/environment";
import {BehaviorSubject} from "rxjs";
import {Erp} from "../interface/erp.interface";
import { ToolsService } from '../../../../shared/services/tools/tools.service';

@Injectable({
    providedIn: 'root'
})
export class HistoErpService {

    constructor(private toolsService: ToolsService,private http: HttpClient) {
    }

    /**
     * Variable _histoErpListe$.
     *
     * Cette variable est un BehaviorSubject qui contient une liste d'objets de type Erp.
     * Elle est initialisée avec un tableau vide.
     * Elle permet de gérer l'état et de suivre les modifications d'une liste historique d'ERP (Enterprise Resource Planning)
     * dans une architecture réactive.
     *
     * Type: BehaviorSubject<Erp[]>
     */
    _histoErpListe$ = new BehaviorSubject<Erp[]>([])
    /**
     * Accède au flux observable de la liste historique ERP.
     *
     * @return {Observable} Un observable représentant la liste historique ERP.
     */
    get histoErpListe$() {
        return this._histoErpListe$.asObservable();
    }

    erpNotLoaded = 0

    /**
     * Représente un signal modifiable qui indique l'état de chargement
     * de la liste ERP.
     *
     * La valeur est un booléen qui est `true` lorsque le chargement est
     * en cours et `false` lorsque le chargement est terminé ou inactif.
     */
    loadingErpListe: WritableSignal<boolean> = signal(false)

    /**
     * Récupère la liste de tous les ERP (Établissement Recevant du Public) pour une plateforme donnée.
     *
     * @param {string} plateforme - La plateforme pour laquelle récupérer les ERPs.
     *                              Valeurs possibles : 'NOT', 'EP', 'NR'.
     * @param {number} idClient - L'identifiant du client concerné.
     * @param {boolean} [forceReload=false] - Indique si le rechargement doit être forcé, même si les
     *                                        données sont déjà récentes.
     * @return {void} Cette méthode ne retourne pas de valeur directe, elle met à jour une observable ou gère des états de chargement.
     */
    getAllErp(plateforme: string, idClient: number, forceReload: boolean = false) {
        switch (plateforme) {
            case 'NOT':
                // if (Date.now() - this.erpNotLoaded <= 600000 && !forceReload) {
                //     return
                // }
                this.loadingErpListe.set(true)
                this.http.get<Erp[]>(environment.apiNotURL + '/commercial/getAllErp/' + idClient).subscribe({
                    next: (res) => {
                        this.loadingErpListe.set(false)
                        this.erpNotLoaded = Date.now()
                        this._histoErpListe$.next(res)
                    },
                    error: (e: Error) => {
                        this.loadingErpListe.set(false)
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

   masquerErp(plateforme: string, idErp: number, forceReload: boolean = false) {
        switch (plateforme) {
            case 'NOT':
                // if (Date.now() - this.erpNotLoaded <= 600000 && !forceReload) {
                //     return
                // }
               // this.loadingErpListe.set(true)
                this.http.post<number>(environment.apiNotURL + '/commercial/clearErp' , idErp).subscribe({
                    next:  (v:any)=> this.toolsService.openSnackBar('success', 'L’Erp a été supprimé.'),
                    error : (e)=>  this.toolsService.openSnackBar('error', e.message + 'Nous n’avons pas pû supprimer l’Erp. Veuillez contacter votre support commercial pour y remedier')
                })
                break
            case 'EP':
                break
            case 'NR':
            default :
                break

        }
    }
   retablirErp(plateforme: string, idErp: number, forceReload: boolean = false) {
        switch (plateforme) {
            case 'NOT':
                // if (Date.now() - this.erpNotLoaded <= 600000 && !forceReload) {
                //     return
                // }
               // this.loadingErpListe.set(true)
                this.http.post<number>(environment.apiNotURL + '/commercial/retablirErp' , idErp).subscribe({
                      next:  (v:any)=> this.toolsService.openSnackBar('success', 'L’Erp a été rétabli.'),
                error : (e)=>  this.toolsService.openSnackBar('error', e.message + 'Nous n’avons pas pû rétablir l’Erp. Veuillez contacter votre support commercial pour y remedier')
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
