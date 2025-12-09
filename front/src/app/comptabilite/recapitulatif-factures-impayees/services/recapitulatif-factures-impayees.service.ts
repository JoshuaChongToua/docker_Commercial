import {Injectable, signal, WritableSignal} from '@angular/core';
import {FormControl, Validators} from "@angular/forms";
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../environment/environment";
import {BehaviorSubject} from "rxjs";

import {ToolsService} from '../../../shared/services/tools/tools.service';

@Injectable({
    providedIn: 'root'
})
export class RecapitulatifFacturesImpayeesService {

    constructor(private http: HttpClient, private toolsService: ToolsService) {
    }

    plateformeControl: FormControl = new FormControl("not", [Validators.required]);
    identifiantClientControl = new FormControl(null, [Validators.required, Validators.pattern('^[0-9]+$')]);
    mailClientControl: FormControl = new FormControl(null, [Validators.required, Validators.pattern('^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,}$')]);
    loadingSearch: WritableSignal<boolean> = signal(false)
    loadingDownloadSingleFact: WritableSignal<{
        id: any,
        etat: boolean
    }> = signal({id: null, etat: false})

    loadingDownloadRecap: WritableSignal<boolean> = signal(false)
    loadingSendMailRecap: WritableSignal<boolean> = signal(false)


    private _listeFacturesImpayees$: BehaviorSubject<any[]> = new BehaviorSubject<any[]>([]);
    get listeFacturesImpayees$() {
        return this._listeFacturesImpayees$.asObservable();
    }

    clientConcerne: WritableSignal<any> = signal(null)
    emailConcerne: WritableSignal<string> = signal('')


    searchClient() {
        this.loadingSearch.set(true)
        switch (this.plateformeControl.value) {
            case 'not':
                this.http.post(environment.apiNotURL + '/commercial/getFacturesImpayees', this.identifiantClientControl.value).subscribe({
                    next: (response: any) => {
                        this.loadingSearch.set(false)
                        if (response.empty) {
                            this.toolsService.openSnackBar('error', response.message)

                            return
                        }
                        this._listeFacturesImpayees$.next(response.factures);
                        this.clientConcerne.set(response.etude)
                        this.emailConcerne.set(response.super_admin)

                    },
                    error: (error: Error) => {
                        this.loadingSearch.set(false)
                        console.log(error);
                    }
                })
                break
            case 'ep':
                this.loadingSearch.set(false);
                break
            case 'nr':
                this.loadingSearch.set(false);
                break
            default:
                this.loadingSearch.set(false);
                break
        }
    }

    telechargerFactureImpayee(data: { etudeId: number, factureId: number }) {
        this.loadingDownloadSingleFact.set({id: data.factureId, etat: true});
        this.http.post(environment.apiNotURL + '/commercial/downloadFactureById', data, {responseType: 'blob'}).subscribe({
            next: (response: any) => {
                this.loadingDownloadSingleFact.set({id: data.factureId, etat: false})
                const fileUrl = window.URL.createObjectURL(response);
                const link = document.createElement('a');
                link.href = fileUrl;
                link.download = `facture_${data.factureId}.pdf`;
                link.click();
                window.URL.revokeObjectURL(fileUrl);
                link.remove();
            },
            error: (error: Error) => {
                this.loadingDownloadSingleFact.set({id: data.factureId, etat: false})
                console.log(error.message)
            }
        })
    }

    telechargerRecapitulatif(selectionFactures: any, etudeInfos: any) {
        this.loadingDownloadRecap.set(true)
        this.http.post(environment.apiNotURL + '/commercial/genereRecapFactureImpayees/' + etudeInfos.id, {
            'etude': etudeInfos,
            'listeFactures': selectionFactures
        }, {responseType: 'blob'}).subscribe({
            next: (response: any) => {
                this.loadingDownloadRecap.set(false)
                const fileUrl = window.URL.createObjectURL(response);
                const link = document.createElement('a');
                link.href = fileUrl;
                link.download = `recap_impaye_etude_${etudeInfos.id}.pdf`;
                link.click();
                window.URL.revokeObjectURL(fileUrl);
                link.remove();
            },
            error: (error: Error) => {
                this.loadingDownloadRecap.set(false)
                console.log(error.message)
            }
        })
    }

    sendMailWithRecapitulatif(selectionFactures: any, etudeInfos: any, mail_destinataire: string) {
        this.loadingSendMailRecap.set(true)
        this.http.post(environment.apiNotURL + '/commercial/genereRecapFactureImpayees/sendMail/' + etudeInfos.id,
            {
                'etude': etudeInfos,
                'listeFactures': selectionFactures,
                destinataire: mail_destinataire
            }).subscribe({
            next: (response: any) => {

                this.loadingSendMailRecap.set(false)
                if (response.success) {
                    this.toolsService.openSnackBar('success', response.message);
                } else {
                    this.toolsService.openSnackBar('error', response.message);
                }

            },
            error: (error: Error) => {
                this.loadingSendMailRecap.set(false)
                this.toolsService.openSnackBar('error', error.message);
            }
        })
    }


}
