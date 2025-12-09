import {Component, Inject, OnInit} from '@angular/core';
import {MatFormField, MatLabel} from "@angular/material/form-field";
import {MatOption, MatSelect} from "@angular/material/select";
import {MAT_DIALOG_DATA, MatDialog} from "@angular/material/dialog";
import {EditEtatProspectService} from "./services/edit-etat-prospect.service";
import {ReactiveFormsModule} from "@angular/forms";
import {RechercheProspectsService} from "../../../../recherche-prospects/services/recherche-prospects.service";

@Component({
    selector: 'app-edit-etat-prospect',
    standalone: true,
    imports: [
        MatFormField,
        MatSelect,
        MatLabel,
        MatOption,
        ReactiveFormsModule
    ],
    templateUrl: './edit-etat-prospect.component.html',
    styleUrl: './edit-etat-prospect.component.sass'
})
export class EditEtatProspectComponent implements OnInit {

    constructor(@Inject(MAT_DIALOG_DATA) public data: any, private editEtatProspectService: EditEtatProspectService, private dialog: MatDialog, private rechercheProspectService: RechercheProspectsService) {
    }

    newEtatProspectForm = this.editEtatProspectService.newEtatProspectForm
    listeStatus = this.rechercheProspectService.listeStatus

    ngOnInit(): void {
        if (!this.listeStatus() || this.listeStatus().length === 0) {
            this.rechercheProspectService.getListeStatus()
        }
        console.log(this.data)
        this.fillForm()
    }

    closeModal() {
        this.dialog.closeAll()
    }

    sendNewEtat() {
        this.editEtatProspectService.sendNewEtatProspect(this.data.id)
    }

    fillForm() {
        this.newEtatProspectForm.patchValue(this.data.statut_prospect.id)
    }
}
