import { Injectable, signal, WritableSignal } from '@angular/core';
import { MessagerieService } from '../../clients/fiche-client/messagerie/services/messagerie.service';
import { ClientService } from '../../clients/fiche-client/client/services/client.service';
import { HttpClient } from '@angular/common/http';
import { environment } from '../../../environment/environment';

@Injectable({
    providedIn: 'root'
})
export class TopBarService {


    constructor(private messagerieService: MessagerieService, private clientService: ClientService, private http: HttpClient) { }


    initCompteurAlertes : WritableSignal<Number> = signal(0)
    initCompteurRdv : WritableSignal<Number> = signal(0)
    compteurNotif: WritableSignal<string> = signal('0')


    /**
     * Recharge la liste de conversations et des messages pour la messagerie globale et la messagerie d'un client.
     *
     */
    reloadMessagerie() {

        var etudeId = this.clientService.currentClientId
        if (etudeId != null) {
            this.messagerieService.getConversationEtude(etudeId!)
        }
        this.messagerieService.getAllConversations()
    }


    /**
     * recupere le nombre de conversations non lues sur la semaine glissante
     * @returns
     */
    getNbMeassagesSemaineGlissanteInit() {
        return this.http.get(environment.apiNotURL + '/commercial/initCompteurMessage')
    }

    getNbALertesSinceOneYear(){
        return this.http.get<number>(environment.apiURL +'/api/count/alertes')
    }

    getNbRdvAVenir(){
        return this.http.get<number>(environment.apiURL +'/api/count/rdv')
    }

    getNbEchecsPaiement(){
        return this.http.get<number>(environment.apiNotURL + '/commercial/count/echecPaiement')
    }

    getNbNouveauxClients(){
        return this.http.get<number>(environment.apiNotURL + '/commercial/count/clients/recents')
    }

    getNbAchats(){
        return this.http.get<number>(environment.apiNotURL + '/commercial/count/achats')
    }

    getNbFinPack(){
        return this.http.get<number>(environment.apiNotURL + '/commercial/count/finPack');
    }

    getNbFinPeriodeEssai(){
        return this.http.get<number>(environment.apiNotURL + '/commercial/count/clients/periode-essai');
    }


}


