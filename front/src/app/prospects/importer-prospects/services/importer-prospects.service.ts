import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../environment/environment";

@Injectable({
    providedIn: 'root'
})
export class ImporterProspectsService {

    constructor(private http: HttpClient) {
    }

    fichierImportForm: FormData = new FormData;

    tabPreview: WritableSignal<any> = signal([])
    histoImportation: WritableSignal<any> = signal([])

    sendFileImportForPreview(file: FormData) {
        return this.http.post(environment.apiURL + '/api/import-prospects/preview', file)
    }


    sendDataToImportProspects(tabProspects: any) {
        return this.http.post(environment.apiURL + '/api/import-prospects', tabProspects)
    }

    getHistoriqueImportation() {
        this.http.get(environment.apiURL + '/api/historique-importation').subscribe({
            next: (historiqueImportation) => {
                this.histoImportation.set(historiqueImportation);
            },
            error: error => {
                console.log(error);
            }
        })
    }
}
