import {Component, Input, OnInit, WritableSignal} from '@angular/core';
import {InfosProspectComponent} from "./infos-prospect/infos-prospect.component";
import {EtatProspectComponent} from "./etat-prospect/etat-prospect.component";
import {EditInfosProspectComponent} from "./edit-infos-prospect/edit-infos-prospect.component";
import {HistoEtatProspectComponent} from "./histo-etat-prospect/histo-etat-prospect.component";
import {
    TransfertProspectToClientComponent
} from "./transfert-prospect-to-client/transfert-prospect-to-client.component";
import {
    AlertesCommentairesRdvComponent
} from "../../../clients/fiche-client/alertes-commentaires-rdv/alertes-commentaires-rdv.component";
import {
    AjoutAlertesCommentairesRdvComponent
} from "../../../clients/fiche-client/alertes-commentaires-rdv/ajout-alertes-commentaires-rdv/ajout-alertes-commentaires-rdv.component";
import {NgStyle} from "@angular/common";
import {AgendaComponent} from "../../../clients/fiche-client/client/agenda/agenda.component";
import {SuppressionProspectComponent} from "./suppression-prospect/suppression-prospect.component";
import {ProspectService} from "./services/prospect.service";
import {InfosClientService} from "../../../clients/fiche-client/client/infos-client/services/infos-client.service";

@Component({
    selector: 'app-prospect',
    standalone: true,
    imports: [
        InfosProspectComponent,
        EtatProspectComponent,
        EditInfosProspectComponent,
        HistoEtatProspectComponent,
        TransfertProspectToClientComponent,
        NgStyle,
        AgendaComponent,
        AlertesCommentairesRdvComponent,
        AjoutAlertesCommentairesRdvComponent,
        SuppressionProspectComponent
    ],
    templateUrl: './prospect.component.html',
    styleUrl: './prospect.component.sass'
})
export class ProspectComponent implements OnInit {

    editInfosProspect: WritableSignal<boolean> = this.prospectService.editInfoProspect

    constructor(private prospectService: ProspectService) {
    }

    @Input() prospect!: any;

    ngOnInit() {
    }

    switchMode() {
        this.editInfosProspect.set(!this.editInfosProspect());
    }
}
