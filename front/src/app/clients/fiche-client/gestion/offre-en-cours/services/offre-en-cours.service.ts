import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../../environment/environment";

import {BehaviorSubject} from "rxjs";
import {ToolsService} from '../../../../../shared/services/tools/tools.service';

@Injectable({
    providedIn: 'root'
})
export class OffreEnCoursService {

    loadingAnnulationOffre: WritableSignal<{ id: any, etat: boolean }> = signal({id: null, etat: false})

    private _listeOffresEnCoursEtude$: BehaviorSubject<any[]> = new BehaviorSubject<any[]>([]);

    get listeOffresEnCoursEtude$() {
        return this._listeOffresEnCoursEtude$.asObservable();
    }

    constructor(private http: HttpClient, private toolsService: ToolsService) {
    }

    getOffres(etudeId: number) {
        return this.http.get(environment.apiNotURL + '/commercial/getOffresEtude/' + etudeId).subscribe({
            next: (data: any) => {
                const rowData: any[] = []
                data.map((d: any) => {
                    rowData.push({
                        id: d.id,
                        type: d.type,
                        quantite: d.nbCredit,
                        prix_unitaire_ht: Number(d.prixHT) / Number(d.nbCredit),
                        debut: d.created_at,
                        fin: d.expired_at,
                        annuler: d.id,
                        offre_nationale: d.offre_nationale
                    });
                })
                this._listeOffresEnCoursEtude$.next(rowData)
            },
            error: (err: Error) => {
                console.log(err.message);
            }
        })
    }

    annulerOffre(offreId: Number, etudeId: number) {
        this.loadingAnnulationOffre.set({id: offreId, etat: true})
        return this.http.get(environment.apiNotURL + '/commercial/annulerOffre/' + offreId).subscribe({
            next: (data: any) => {
                this.loadingAnnulationOffre.set({id: offreId, etat: false})
                if (data.success) {
                    this.toolsService.openSnackBar('success', data.message)
                    this.getOffres(etudeId)
                }
            },
            error: (err: any) => {
                this.loadingAnnulationOffre.set({id: offreId, etat: false})
                this.toolsService.openSnackBar('error', err.message)
            }
        })
    }


}
