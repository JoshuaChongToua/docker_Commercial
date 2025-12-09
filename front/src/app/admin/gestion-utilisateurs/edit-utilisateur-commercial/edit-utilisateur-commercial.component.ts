import {Component, Inject, OnInit, WritableSignal} from '@angular/core';
import {AbstractControl, FormGroup, FormsModule, ReactiveFormsModule} from "@angular/forms";
import {LoaderLogoComponent} from "../../../shared/components/loader-logo/loader-logo.component";
import {MatError, MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {MatOption} from "@angular/material/core";
import {MatSelect} from "@angular/material/select";
import {MAT_DIALOG_DATA, MatDialog} from "@angular/material/dialog";
import {GestionUtilisateursService} from "../services/gestion-utilisateurs.service";
import {UserCommercial} from "../../../shared/interfaces/userCommercial.interface";

@Component({
    selector: 'app-edit-utilisateur-commercial',
    standalone: true,
    imports: [
        FormsModule,
        LoaderLogoComponent,
        MatError,
        MatFormField,
        MatInput,
        MatLabel,
        MatOption,
        MatSelect,
        ReactiveFormsModule
    ],
    templateUrl: './edit-utilisateur-commercial.component.html',
    styleUrl: './edit-utilisateur-commercial.component.sass'
})
export class EditUtilisateurCommercialComponent implements OnInit {


    constructor(private gestionUtilisateursService: GestionUtilisateursService, @Inject(MAT_DIALOG_DATA) public data: any, private dialog: MatDialog) {
    }

    ngOnInit(): void {

        this.fillFormToEdit(this.data)
    }

    editUtilisateurForm: FormGroup = this.gestionUtilisateursService.editUtilisateurForm
    sendingEditFormLoader: WritableSignal<boolean> = this.gestionUtilisateursService.sendingEditFormLoader

    closeModal() {
        this.dialog.closeAll()
    }

    sendingEditForm() {
        const userId = this.data.id
        this.gestionUtilisateursService.sendEditionUtilisateurCommercial(userId)
    }

    getFormControlErrorText(ctrl: AbstractControl): string {
        if (ctrl.hasError('pattern')) {
            return 'le champ doit etre une adresse mail valide'
        }
        return ''
    }


    fillFormToEdit(commercialInfos: UserCommercial) {
        this.editUtilisateurForm.get('prenom')?.patchValue(commercialInfos.prenom)
        this.editUtilisateurForm.get('nom')?.patchValue(commercialInfos.nom)
        this.editUtilisateurForm.get('email')?.patchValue(commercialInfos.mail)
        this.editUtilisateurForm.get('roles')?.patchValue(commercialInfos.roles[0])
    }
}
