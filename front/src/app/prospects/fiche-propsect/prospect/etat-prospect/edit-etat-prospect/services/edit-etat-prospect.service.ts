import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {FormControl} from "@angular/forms";
import {environment} from "../../../../../../../environment/environment";
import {ToolsService} from "../../../../../../shared/services/tools/tools.service";
import {MatDialog} from "@angular/material/dialog";
import {EtatProspectService} from "../../services/etat-prospect.service";

@Injectable({
    providedIn: 'root'
})
export class EditEtatProspectService {

    constructor(private http: HttpClient, private toolsService: ToolsService, private dialog: MatDialog, private etatProspectService: EtatProspectService) {
    }

    newEtatProspectForm: FormControl = new FormControl(null);
    loading: WritableSignal<boolean> = signal(false)


    sendNewEtatProspect(prospectId: number) {
        this.loading.set(true)
        this.http.post(environment.apiURL + '/api/edit-statut-prospect/' + prospectId, this.newEtatProspectForm.value).subscribe({
            next: (res) => {
                this.loading.set(false)
                this.etatProspectService.getStatutProspect(prospectId)
                this.toolsService.openSnackBar("success", "Changement de statut réalisé avec succès")
                this.dialog.closeAll()
            },
            error: (err) => {
                this.loading.set(false)
                this.toolsService.openSnackBar("error", "Une erreur est survenue lors de la modification du statut")
                this.dialog.closeAll()
            }
        })
    }
}
