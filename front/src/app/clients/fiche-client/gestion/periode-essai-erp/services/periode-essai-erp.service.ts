import {Injectable} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../../environment/environment";

@Injectable({
    providedIn: 'root'
})
export class PeriodeEssaiErpService {

    constructor(private http: HttpClient) {
    }


    sendNouvelleDateExpirationErp(nouvelleDate: Date, etudeId: number) {
        return this.http.post(environment.apiNotURL + '/commercial/prolongation-periode-essai-erp/' + etudeId, nouvelleDate)
    }
}
