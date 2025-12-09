import {Component, WritableSignal} from '@angular/core';
import {MatError, MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {MatOption, MatSelect} from "@angular/material/select";
import {MatDialog} from "@angular/material/dialog";
import {GestionUtilisateursService} from "../services/gestion-utilisateurs.service";
import {AbstractControl, FormGroup, ReactiveFormsModule} from "@angular/forms";
import {LoaderLogoComponent} from "../../../shared/components/loader-logo/loader-logo.component";

@Component({
    selector: 'app-creation-utilisateur-commercial',
    standalone: true,
    imports: [
        MatFormField,
        MatLabel,
        MatInput,
        MatSelect,
        MatOption,
        ReactiveFormsModule,
        MatError,
        LoaderLogoComponent
    ],
    templateUrl: './creation-utilisateur-commercial.component.html',
    styleUrl: './creation-utilisateur-commercial.component.sass'
})
export class CreationUtilisateurCommercialComponent {

    constructor(private gestionUtilisateursService: GestionUtilisateursService, private dialog: MatDialog) {
    }

    createUtilisateurForm: FormGroup = this.gestionUtilisateursService.createUtilisateurForm;
    sendingCreationLoading: WritableSignal<boolean> = this.gestionUtilisateursService.sendingCreationLoading

    closeModal() {
        this.dialog.closeAll()
    }

    getFormControlErrorText(ctrl: AbstractControl): string {
        if (ctrl.hasError('pattern')) {
            return 'le champ doit etre une adresse mail valide'
        }
        return ''
    }

    sendFormCreationUtilisateur() {
        console.log(this.createUtilisateurForm.value)
        this.gestionUtilisateursService.sendCreationFormUtilisateur()
    }
}
