import {Component, Inject} from '@angular/core';
import {MAT_DIALOG_DATA, MatDialog} from "@angular/material/dialog";
import {TransfertProspectToClientService} from "../services/transfert-prospect-to-client.service";
import {NgStyle} from "@angular/common";
import {AnimationOptions, LottieComponent} from "ngx-lottie";
import {NavigationService} from "../../../../../shared/services/navigation.service";
import {
    HistoriqueRecherchesService
} from "../../../../../top-bar/historiques-fiches/services/historique-recherches.service";

@Component({
    selector: 'app-etat-transfert',
    standalone: true,
    imports: [
        NgStyle,
        LottieComponent
    ],
    templateUrl: './etat-transfert.component.html',
    styleUrl: './etat-transfert.component.sass'
})
export class EtatTransfertComponent {
    constructor(
        @Inject(MAT_DIALOG_DATA) public data: any,
        private tranfertProspectToClientService: TransfertProspectToClientService,
        private dialog: MatDialog,
        private navigationService: NavigationService,
        private historiqueFicheService: HistoriqueRecherchesService) {
    }

    currentExecutedTask = this.tranfertProspectToClientService.currentExecutedTask;
    progression = this.tranfertProspectToClientService.progression;
    newEtudeId = this.tranfertProspectToClientService.newClientId;
    clientIdAssocie = this.tranfertProspectToClientService.clientIdAssocie;

    options: AnimationOptions = {
        path: '/assets/lotties/transfer.json',
    };

    ngOnInit() {
        console.log(this.data)
    }


    closeModal() {
        this.dialog.closeAll()
    }

    goToNewClient() {
        if (this.data.plateforme) {
            switch (this.data.plateforme.id) {
                case 1:
                    //On ferme la fiche prospect avant d'ouvrir la fiche du client qui vient d'être crée
                    const updatedArray = this.historiqueFicheService._historiqueResultatsRecherches$
                        .getValue()
                        .filter(value => !(value.type === 'prospect' && value.id === this.data.idProspect));
                    this.historiqueFicheService._historiqueResultatsRecherches$.next(updatedArray);
                    this.dialog.closeAll()
                    this.navigationService.getClientNOT(this.newEtudeId()! ? this.newEtudeId()! : this.clientIdAssocie()!)
                    break
                default:
                    break;
            }
        }
    }
}
