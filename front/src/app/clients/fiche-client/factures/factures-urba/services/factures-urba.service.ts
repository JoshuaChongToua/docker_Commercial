import {Injectable, signal, WritableSignal} from '@angular/core';
import {BehaviorSubject} from 'rxjs';
import {environment} from '../../../../../../environment/environment';
import {Facture} from '../../facture.interface';
import {HttpClient} from '@angular/common/http';
import {ToolsService} from '../../../../../shared/services/tools/tools.service';

@Injectable({
    providedIn: 'root'
})
export class FacturesUrbaService {


    constructor(private http: HttpClient, private toolservice: ToolsService) {
    }

    loadingUrbaFacturesListe: WritableSignal<boolean> = signal(false)

    private _listeFacturesUrbaEtude$ = new BehaviorSubject<Facture[]>([]);

    get listeFacturesUrbaEtude$() {
        return this._listeFacturesUrbaEtude$.asObservable()
    }

    getFacturesUrba(idEtude: number) {
        this.loadingUrbaFacturesListe.set(true)
        return this.http.get(environment.apiNotURL + '/commercial/getFactureUrba/' + idEtude).subscribe({
            next: (res) => {
                this._listeFacturesUrbaEtude$.next(res as Facture[])
                this.loadingUrbaFacturesListe.set(false)
            },
            error: (err: Error) => {

                this.loadingUrbaFacturesListe.set(false)
            }
        })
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

    getUrlContrat(etudeId: number) {
        this.loadingUrbaFacturesListe.set(true)
        return this.http.get(environment.apiNotURL + '/commercial/getContratsUrbanismeToShowOrDownload/' + etudeId).subscribe({
            next: (res: { url?: string }) => {

                window.open(res.url, '_blank')
                this.loadingUrbaFacturesListe.set(false)
            },
            error: (err: Error) => {
                this.toolservice.openSnackBar('error', 'Une erreur est survenue. Le fichier n est pas disponible')
                this.loadingUrbaFacturesListe.set(false)
            }
        })
    }

}
