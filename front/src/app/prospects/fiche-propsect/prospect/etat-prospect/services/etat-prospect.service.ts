import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../../environment/environment";

@Injectable({
    providedIn: 'root'
})
export class EtatProspectService {

    suiviStatutProspect: WritableSignal<any> = signal(null)

    constructor(private http: HttpClient) {
    }

    getStatutProspect(idProspect: number) {
        this.http.get(environment.apiURL + '/api/getStatutProspect/' + idProspect).subscribe({
            next: (data: any) => {
                this.suiviStatutProspect.set(data);
            },
            error: (err) => {
                console.log(err);
            }
        })
    }
}
