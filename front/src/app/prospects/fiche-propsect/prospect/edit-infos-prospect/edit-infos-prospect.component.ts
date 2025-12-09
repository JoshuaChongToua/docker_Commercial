import {Component, EventEmitter, Input, OnInit, Output, WritableSignal} from '@angular/core';
import {AbstractControl, FormGroup, FormsModule, ReactiveFormsModule, Validators} from "@angular/forms";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";
import {MatError, MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {MatOption} from "@angular/material/core";
import {MatSelect} from "@angular/material/select";
import {Subscription} from "rxjs";
import {EditInfosProspectService} from "./services/edit-infos-prospect.service";
import {InfosProspectService} from "../infos-prospect/services/infos-prospect.service";
import {
    ConfirmationDialogComponent
} from "../../../../shared/components/confirmation-dialog/confirmation-dialog.component";
import {MatDialog} from "@angular/material/dialog";
import {AsyncPipe} from "@angular/common";
import {ProspectService} from "../services/prospect.service";

@Component({
    selector: 'app-edit-infos-prospect',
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
        ReactiveFormsModule,
        AsyncPipe
    ],
    templateUrl: './edit-infos-prospect.component.html',
    styleUrl: './edit-infos-prospect.component.sass'
})
export class EditInfosProspectComponent implements OnInit {

    @Input() prospect: any
    @Output() switchMode = new EventEmitter()

    constructor(private editInfosProspectService: EditInfosProspectService, private infosProspectService: InfosProspectService, private dialog: MatDialog, private prospectService: ProspectService) {
    }

    editInfosProspectForm: FormGroup = this.editInfosProspectService.editInfosProspectForm;
    subscriptionInfosProspect!: Subscription
    sendingLoader: WritableSignal<boolean> = this.editInfosProspectService.sendingLoader

    allPlateformes = this.infosProspectService.infosAllPlateformes$
    listeActivites = this.infosProspectService.infosListeActivites$
    listeLogiciels = this.infosProspectService.infosListeLogiciels$
    listeFormesJuridiques = this.infosProspectService.infosListeFormesJuridiques$


    ngOnInit(): void {
        this.infosProspectService.getAllPlateformes()
        this.infosProspectService.getListeActivites()
        this.infosProspectService.getListeLogiciels()
        this.subscriptionInfosProspect = this.infosProspectService.infosProspect$.subscribe(infosProspect => {
            this.editInfosProspectService.fillFormToEdit(infosProspect);
        })
        this.handleValidatorForm()
    }

    sendEditInfos(): void {
        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: "Modification Prospect",
                message: "Etes vous certain d'effectuer les modifications sur le prospect ?",
                btnOkText: "Valider",
                btnCancelText: "Annuler",
            }
        }).afterClosed().subscribe((confirm: boolean) => {
            if (confirm) {
                this.editInfosProspectService.sendEditInfos()
            }
        })
    }

    switchToInfosNonEditableMode() {
        this.switchMode.emit(true);
    }

    getFormControlErrorText(ctrl: AbstractControl): string {
        if (ctrl.hasError('required')) {
            return 'ce champ est requis';
        } else if (ctrl.hasError('pattern')) {
            return 'Veuillez entrer un numéro de téléphone valide';
        } else if (ctrl.hasError('minlength')) {
            return 'ce champ doit contenir un maximum 5 caracteres'
        } else {
            return 'Ce champ contient une erreur';
        }
    }

    handleValidatorForm() {
        const activiteControl = this.editInfosProspectForm.get('activite')
        const crpcenControl = this.editInfosProspectForm.get('crpcen')
        const logicielControl = this.editInfosProspectForm.get('logiciel')

        this.editInfosProspectForm.get('plateforme')?.valueChanges.subscribe((v) => {
            activiteControl?.disable()
            crpcenControl?.disable()
            logicielControl?.disable()
            crpcenControl?.clearValidators()
            //NOTA RISQUES
            if (v == '1') {
                activiteControl?.patchValue(1)
                logicielControl?.enable()
                crpcenControl?.enable()
                crpcenControl?.setValidators(Validators.required)
            }
            //NATURAL RISKS
            else if (v == '2') {
                activiteControl?.patchValue(2)
                logicielControl?.patchValue(null)
                crpcenControl?.patchValue(null)
            }
            //ERE PRO
            else if (v == '3') {
                activiteControl?.enable()
                logicielControl?.patchValue(null)
                crpcenControl?.patchValue(null)
            }
            //NON SPECIFIE
            else {
                activiteControl?.enable()
                logicielControl?.patchValue(null)
                crpcenControl?.patchValue(null)
            }
            crpcenControl?.updateValueAndValidity()
            activiteControl?.updateValueAndValidity()
        })
    }

    ngOnDestroy() {
        this.subscriptionInfosProspect.unsubscribe()
        this.prospectService.editInfoProspect.set(false)
    }

}
