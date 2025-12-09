import {HttpClient} from '@angular/common/http';
import {Injectable, signal, WritableSignal} from '@angular/core';
import {Observable} from 'rxjs';
import {environment} from '../../../../environment/environment';
import {Client} from '../../../shared/interfaces/client.interface';
import {StatutPaiement} from '../../../shared/interfaces/statutPaiement.interface';
import {Achat} from '../../../shared/interfaces/achat.interface';
import {NavigationService} from "../../../shared/services/navigation.service";

@Injectable({
    providedIn: 'root'
})
export class IndicateursService {

    constructor(private http: HttpClient, private navigationService: NavigationService) {
    }

    endPoint: WritableSignal<string> = signal('')
    nbAchats: WritableSignal<Number> = signal(0)
    nbNouvauxClients: WritableSignal<Number> = signal(0)
    echecPaiement: WritableSignal<Number> = signal(0)
    nbFinPack: WritableSignal<Number> = signal(0)
    nbFinPeriodeEssai: WritableSignal<Number> = signal(0)

    getClientsFromPlateforme(plateforme: 'NR' | 'NOT' | 'EP'): Observable<Client[]> {
        const urlMap = {
            NR: 'environment.apiNotRL' + this.endPoint(),
            NOT: environment.apiNotURL + this.endPoint(),
            EP: 'environment.apiEpURL' + this.endPoint(),
        };
        return this.http.get<Client[]>(urlMap[plateforme]);
    }

    getStatutPaiementFromPlateforme(plateforme: 'NR' | 'NOT' | 'EP'): Observable<StatutPaiement[]> {
        const urlMap = {
            NR: 'environment.apiNotURL' + this.endPoint(),
            NOT: environment.apiNotURL + this.endPoint(),
            EP: 'environment.apiEpURL' + this.endPoint(),
        };
        return this.http.get<StatutPaiement[]>(urlMap[plateforme]);
    }

    getNewAchatsFromPlateforme(plateforme: 'NR' | 'NOT' | 'EP'): Observable<Achat[]> {
        const urlMap = {
            NR: 'environment.apiNotURL' + this.endPoint(),
            NOT: environment.apiNotURL + this.endPoint(),
            EP: 'environment.apiEpURL' + this.endPoint(),
        };
        return this.http.get<Achat[]>(urlMap[plateforme]);
    }

    getSearchStat(period: string, type: string) {
        return this.http.post(environment.apiNotURL + '/commercial/getSearch/' + type, {period});
    }

    formatageDate(date: Date) {
        return new Date(date).toLocaleDateString()
    }

    formatageDateHeure(date: Date | string): string {
        return new Date(date).toLocaleString('fr-FR', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    }

    goToFicheClient(plateforme: string, id_client: number) {
        switch (plateforme) {
            case 'NOT':
                this.navigationService.getClientNOT(id_client)
                break
            case 'EP':

                break
            case 'NR':

        }

        // this.router.navigate(['/clients/recherche-rapide'])

    }
}

