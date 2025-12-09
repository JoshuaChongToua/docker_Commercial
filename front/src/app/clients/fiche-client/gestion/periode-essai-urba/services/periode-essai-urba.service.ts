import {Injectable} from '@angular/core';
import {environment} from "../../../../../../environment/environment";
import {HttpClient} from "@angular/common/http";

@Injectable({
    providedIn: 'root'
})
export class PeriodeEssaiUrbaService {

    constructor(private http: HttpClient) {
    }


    sendNouvelleDateExpirationUrba(nouvelleDate: Date, etudeId: number) {

        return this.http.post(environment.apiNotURL + '/commercial/prolongation-periode-essai-urba/' + etudeId, nouvelleDate)
    }
}
