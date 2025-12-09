import {HttpClient} from '@angular/common/http';
import {Injectable, signal, WritableSignal} from '@angular/core';
import {environment} from '../../../../../../environment/environment';
import {BehaviorSubject} from 'rxjs';
import {Facture} from '../../facture.interface';
import {ToolsService} from '../../../../../shared/services/tools/tools.service';

@Injectable({
    providedIn: 'root'
})
export class FacturesErpService {

    constructor(private http: HttpClient, private toolservice: ToolsService) {
    }

    loadingErpFacturesListe: WritableSignal<boolean> = signal(false)

    private _listeFacturesErpEtude$ = new BehaviorSubject<Facture[]>([]);

    get listeFacturesErpEtude$() {
        return this._listeFacturesErpEtude$.asObservable()
    }

    getFacturesErp(idEtude: number) {
        this.loadingErpFacturesListe.set(true)
        this.http.get(environment.apiNotURL + '/commercial/getFactureErp/' + idEtude).subscribe({
            next: (res: any) => {
                if (res.empty) {
                    this._listeFacturesErpEtude$.next([])
                } else {
                    this._listeFacturesErpEtude$.next(res as Facture[])
                }
                this.loadingErpFacturesListe.set(false)
            },
            error: (err: Error) => {
                console.log(err.message)
                this.loadingErpFacturesListe.set(false)
            }
        })
    }

    private _listeAbonnementsEtude$ = new BehaviorSubject<any[]>([]);

    get listeAbonnementsEtude$() {
        return this._listeAbonnementsEtude$.asObservable()
    }

    /**
     *
     * @param idEtude
     * @returns
     * Récupère la liste des abonnements d'une étude à partir de l'API et met à jour le sujet BehaviorSubject.
     *
     */
    getAbonnementsEtude(idEtude: number) {
        return this.http.get(environment.apiNotURL + '/commercial/getAllAbonnements/' + idEtude)
    }


    /**
     * Formate une date en une chaîne de caractères lisible selon les paramètres locaux.
     *
     * @param {Date} date - L'objet Date à formater.
     * @return {string} La date formatée sous forme de chaîne de caractères selon les paramètres locaux.
     */
    formatageDate(date: Date) {
        return new Date(date).toLocaleDateString()
    }

    /**
     * Récupère l'URL du contrat d'abonnement à partir de l'API et l'ouvre dans un nouvel onglet.
     *
     * @param {number} idEtude - L'identifiant de l'étude.
     * @param {number} abonnementId - L'identifiant de l'abonnement.
     */

    getListUrlContrat(idEtude: number, abonnementId: number) {
        this.loadingErpFacturesListe.set(true)
        this.http.get(environment.apiNotURL + '/commercial/getContratsAbonnementsToShowOrDownload/' + idEtude + '/' + abonnementId, {responseType: 'blob'}).subscribe({
            next: (res: Blob) => {

                // window.open(res.url, '_blank')
                this.loadingErpFacturesListe.set(false)
                const fileUrl = window.URL.createObjectURL(res);
                const link = document.createElement('a');
                link.href = fileUrl;
                link.download = `contrat-${abonnementId}.pdf`;
                link.click();
                window.URL.revokeObjectURL(fileUrl);
                link.remove();

            },
            error: (err: Error) => {
                this.toolservice.openSnackBar('error', 'Une erreur est survenue. Le fichier n est pas disponible')
                this.loadingErpFacturesListe.set(false)
            }
        })
    }

}
