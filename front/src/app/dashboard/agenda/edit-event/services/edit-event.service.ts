import {Injectable, signal, WritableSignal} from '@angular/core';
import {FormBuilder, FormControl, FormGroup, Validators} from "@angular/forms";
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../environment/environment";
import {
    compareDateValidator
} from "../../../../shared/validators/compareDateValidator";
import {map, Observable} from "rxjs";

import {MatDialog} from "@angular/material/dialog";
import {AgendaService} from "../../services/agenda.service";
import {ToolsService} from '../../../../shared/services/tools/tools.service';
import {
    AlertesCommentairesRdvService
} from "../../../../clients/fiche-client/alertes-commentaires-rdv/services/alertes-commentaires-rdv.service";


@Injectable({
    providedIn: 'root'
})
export class EditEventService {

    sendingLoading: WritableSignal<boolean> = signal(false);
    reloadAlerteCommentaire: WritableSignal<boolean> = this.alerteCommentaireRdvServices.reloadAlerteCommentaire
    reloadAgenda: WritableSignal<boolean> = this.alerteCommentaireRdvServices.reloadAgenda

    constructor(private http: HttpClient, private fb: FormBuilder, private toolsService: ToolsService, private dialog: MatDialog, private agendaService: AgendaService, private alerteCommentaireRdvServices: AlertesCommentairesRdvService) {
    }

    dateForm: FormGroup = this.fb.group(
        {
            debut: [null, [Validators.required]],
            fin: [null, [Validators.required]],
        },
        {
            validators: [compareDateValidator('debut', 'fin')],
            updateOn: 'blur'
        }
    )

    editEventForm: FormGroup = this.fb.group({
        sujet: [null, [Validators.required]],
        commentaire: [null, [Validators.required]],
        dates: this.dateForm,
        categorie: [null, [Validators.required]],
        masquer: [false],
        id_alerte: [null],
        id_rendezvous: [null],
        id_commentaire: [null],
        attribue_a: [null],
    })

    statutAlerteForm: FormControl = new FormControl()

    showDateError$: Observable<boolean> = this.dateForm.statusChanges.pipe(
        map(status => status === 'INVALID'
            && this.dateForm.get('debut')?.value
            && this.dateForm.get('fin')?.value
            && this.dateForm.hasError('confirmDateValidator'))
    );

    sendUpdateAlerteOuRDV(context: 'rdv' | 'commentaires', contextChargement: string, idClient: number, plateformeClient: string) {
        this.sendingLoading.set(true)
        const endpoint = context === "rdv" ? 'rendez-vous' : 'commentaire'
        const idConcerne = context === "rdv" ? this.editEventForm.get('id_rendezvous')?.value : this.editEventForm.get('id_commentaire')?.value
        this.http.post(environment.apiURL + '/api/update/' + endpoint + '/' + idConcerne, this.editEventForm.value).subscribe({
            next: (value: any) => {
                this.sendingLoading.set(false)
                if (value.success) {
                    this.toolsService.openSnackBar('success', 'la modification a bien été prise en compte')

                    this.dialog.closeAll()
                    this.agendaService.commercialSelect() ? this.agendaService.getEventsForCurrentUser(this.agendaService.commercialSelect()) : this.agendaService.getEventsForCurrentUser()
                    this.alerteCommentaireRdvServices.handleRefreshData(contextChargement, idClient, plateformeClient)
                    this.reloadAlerteCommentaire.set(true)
                    this.reloadAgenda.set(true)

                }
            },
            error: (e: Error) => {
                this.sendingLoading.set(true)
                this.toolsService.openSnackBar('error', e.message)

            }
        })
    }


}
