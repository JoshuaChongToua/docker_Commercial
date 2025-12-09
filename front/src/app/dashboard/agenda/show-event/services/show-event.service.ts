import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../environment/environment";
import {MatDialog} from "@angular/material/dialog";
import {AgendaService} from "../../services/agenda.service";
import {
    AlertesCommentairesRdvService
} from "../../../../clients/fiche-client/alertes-commentaires-rdv/services/alertes-commentaires-rdv.service";
import {ToolsService} from '../../../../shared/services/tools/tools.service';

@Injectable({
    providedIn: 'root'
})
export class ShowEventService {

    infosContactClient: WritableSignal<any> = signal(null);
    loadingInfosContact: WritableSignal<boolean> = signal(false);
    sendingMasquerLoading: WritableSignal<boolean> = signal(false);
    reloadAlerteCommentaire: WritableSignal<boolean> = this.alerteCommentaireService.reloadAlerteCommentaire
    reloadAgenda: WritableSignal<boolean> = this.alerteCommentaireService.reloadAgenda

    constructor(private http: HttpClient, private agendaService: AgendaService, private dialog: MatDialog, private alerteCommentaireService: AlertesCommentairesRdvService, private toolsService: ToolsService) {
    }

    getInfosClient(id_client: string | number, libellePlateforme: string, prospect: boolean | null = null) {
        this.loadingInfosContact.set(true)
        const request = prospect ? this.http.get(environment.apiURL + '/api/getInfosProspect/' + id_client)
            : this.http.get(environment.apiNotURL + '/commercial/getInfosContactEtude/' + id_client)
        switch (libellePlateforme) {
            case 'NOT':
                request.subscribe({
                    next: (result) => {
                        this.loadingInfosContact.set(false)
                        this.infosContactClient.set(result)
                    },
                    error: (e: Error) => {
                        this.loadingInfosContact.set(false)
                    }
                })
                break;
            case 'EP':
                //TODO
                break;
            case 'NR':
                //TODO
                break;
        }
    }

    masquerEvent(event: any) {
        this.sendingMasquerLoading.set(true)
        const type = event.type === 'rdv' ? 'RendezVous' : 'Commentaire'
        this.http.get(environment.apiURL + '/api/masquer' + type + '/' + event.id).subscribe({
            next: (result: any) => {
                this.sendingMasquerLoading.set(false)
                if (result.success) {
                    this.toolsService.openSnackBar('success', 'le ' + type + ' a bien été masqué')

                    this.agendaService.getEventsForCurrentUser()
                    this.dialog.closeAll()
                    this.reloadAlerteCommentaire.set(true)
                    this.reloadAgenda.set(true)
                }
            },
            error: (e: Error) => {
                this.sendingMasquerLoading.set(false)
                this.toolsService.openSnackBar('error', 'une erreur est survenue lors de la suppression du ' + type + e.message)

            }
        })
    }

}
