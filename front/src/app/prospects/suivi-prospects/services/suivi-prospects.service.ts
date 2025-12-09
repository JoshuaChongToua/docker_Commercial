import {Injectable, signal, WritableSignal} from '@angular/core';
import {FormControl} from "@angular/forms";
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../environment/environment";
import {BehaviorSubject} from "rxjs";

@Injectable({
    providedIn: 'root'
})
export class SuiviProspectsService {

    constructor(private http: HttpClient) {
    }

    _listeProspects$: BehaviorSubject<any> = new BehaviorSubject<any>(null);
    get listeProspects$() {
        return this._listeProspects$.asObservable();
    }

    _compteurStatus$: BehaviorSubject<any> = new BehaviorSubject<any>(null);
    get compteurStatus$() {
        return this._compteurStatus$.asObservable();
    }

    isLoading: WritableSignal<any> = signal(true)

    ongletSelected: FormControl = new FormControl(1)

    getAllProspects(): void {
        this._listeProspects$.next(null)
        this.isLoading.set(true);
        this.http.get(environment.apiURL + '/api/getAllProspectsByStatus/' + this.ongletSelected.value).subscribe({
            next: response => {
                this._listeProspects$.next(response);
                this.isLoading.set(false);
            },
            error: error => {
                this.isLoading.set(false);
                console.log(error.message);
            }
        })
    }

    getCountProspectsByStatus() {
        this.http.get(environment.apiURL + '/api/getCountProspectsByStatus').subscribe({
            next: response => {
                this._compteurStatus$.next(response);
            },
            error: error => {
                console.log(error.message);
            }
        })
    }

    formatDate(dateString: string): string {
        const date = new Date(dateString);
        const utcDate = new Date(Date.UTC(
            date.getUTCFullYear(),
            date.getUTCMonth(),
            date.getUTCDate()
        ));
        const year = utcDate.getUTCFullYear();
        const month = String(utcDate.getUTCMonth() + 1).padStart(2, '0');
        const day = String(utcDate.getUTCDate()).padStart(2, '0');
        return `${day}/${month}/${year}`;
    }

}
