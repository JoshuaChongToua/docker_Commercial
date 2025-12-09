import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../environment/environment";
import {FormBuilder, FormControl, FormGroup} from "@angular/forms";
import {Observable} from "rxjs";

@Injectable({
  providedIn: 'root'
})
export class RechercheFactureService {

    constructor(private http: HttpClient, private fb: FormBuilder) { }

    loading: WritableSignal<boolean> = signal(false)
    loadingRefresh: WritableSignal<boolean> = signal(false)
    listFactures: WritableSignal<any[]> = signal([])
    showFactureResult: WritableSignal<boolean> = signal(false)
    showAvoirResult: WritableSignal<boolean> = signal(false)

    plateformeControl: FormControl = new FormControl('not');

    rechercheForm: FormGroup = this.fb.group({
        numCompte: [null],
        numAbonnement: [null],
        numFacture: [null],
    })

    getFactures(refresh = false){
        if (refresh) {
            this.loadingRefresh.set(true);
        } else {
            this.loading.set(true);
        }
        switch (this.plateformeControl.value) {
            case 'not':
                this.http.post(environment.apiNotURL + '/commercial/getFacturesAndAvoirsByFilter', this.rechercheForm.value).subscribe({
                    next: (data:any) => {
                        this.loading.set(false);
                        this.loadingRefresh.set(false);
                        this.listFactures.set(data)
                        this.showFactureResult.set(true)
                        this.showAvoirResult.set(true)
                    },
                    error: (err) => {
                        this.loading.set(false);
                        console.log(err)
                    }
                })
                break
            case 'ep':
                this.loading.set(false);
                break;
            case 'nr':
                this.loading.set(false);
                break;
            default:
                this.loading.set(false);
                break;
        }
    }

    voirFacture(data: { etudeId: number, factureId: number }): Observable<Blob> {
        return this.http.post(environment.apiNotURL + '/commercial/downloadFactureById', data, {
            responseType: 'blob'
        });
    }

    voirAvoir(data: { etudeId: number, avoirId: number }): Observable<Blob> {
        return this.http.post(environment.apiNotURL + '/commercial/downloadAvoirById', data, {
            responseType: 'blob'
        });
    }
}
