import {Component, Input, OnInit, WritableSignal} from '@angular/core';
import {MatError, MatFormField, MatLabel, MatSuffix} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {AbstractControl, FormControl, FormGroup, FormsModule, ReactiveFormsModule, Validators} from "@angular/forms";
import {MatDatepicker, MatDatepickerInput, MatDatepickerToggle} from "@angular/material/datepicker";
import {OffrePersonnaliseeService} from "./services/offre-personnalisee.service";
import {Observable} from "rxjs";
import {AsyncPipe} from "@angular/common";
import {MatOption, MatSelect} from "@angular/material/select";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";
import {
    ConfirmationDialogComponent
} from "../../../../shared/components/confirmation-dialog/confirmation-dialog.component";
import {MatDialog} from "@angular/material/dialog";

@Component({
    selector: 'app-offre-personnalisee',
    standalone: true,
    imports: [
        MatFormField,
        MatLabel,
        MatInput,
        FormsModule,
        MatDatepicker,
        MatDatepickerInput,
        MatDatepickerToggle,
        MatSuffix,
        ReactiveFormsModule,
        MatError,
        AsyncPipe,
        MatSelect,
        MatOption,
        LoaderLogoComponent
    ],
    templateUrl: './offre-personnalisee.component.html',
    styleUrl: './offre-personnalisee.component.sass'
})
export class OffrePersonnaliseeComponent implements OnInit {

    constructor(private offrePersonnaliseeService: OffrePersonnaliseeService, private dialog: MatDialog) {
    }

    @Input() client!: any;
    today: Date = new Date();
    type: FormControl = this.offrePersonnaliseeService.type;
    duree_engaement = this.offrePersonnaliseeService.duree_engaement;
    date_debut_abonnement = this.offrePersonnaliseeService.date_debut_abonnement;
    offrePersonnaliseeForm: FormGroup = this.offrePersonnaliseeService.offrePersonnaliseeForm;
    datesForm: FormGroup = this.offrePersonnaliseeService.datesForm;
    showDateError$: Observable<boolean> = this.offrePersonnaliseeService.showDateError$;
    loadingSendingOffrePersonnalisee: WritableSignal<boolean> = this.offrePersonnaliseeService.loadingSendingOffrePersonnalisee;

    ngOnInit() {
        this.handleChangeTypeOffre()
    }

    sendOffrePersonnaliseeForm() {
        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: 'Création d\'une offre personnalisée',
                message: 'Etes vous certain de créer cette offre personnalisée ?',
                btnOkText: 'Valider',
                btnCancelText: 'Annuler'
            }
        }).afterClosed().subscribe((confirm: boolean) => {
            if (confirm) {
                this.offrePersonnaliseeService.sendOffrePersonnaliseeForm(this.client.etude.id)
            }
        })
    }

    handleChangeTypeOffre() {
        this.offrePersonnaliseeForm.get('type')?.valueChanges.subscribe((value) => {
            if (value == 'pack') {
                this.duree_engaement.clearValidators()
                this.date_debut_abonnement.clearValidators()
                this.duree_engaement.reset()
                this.date_debut_abonnement.reset()
            } else {
                this.duree_engaement.addValidators(Validators.required)
                this.date_debut_abonnement.addValidators(Validators.required)
            }
            this.duree_engaement.updateValueAndValidity()
            this.date_debut_abonnement.updateValueAndValidity()
        })
    }

    getFormControlErrorText(ctrl: AbstractControl) {
        if (ctrl.hasError('required')) {
            return 'ce champ est requis';
        } else if (ctrl.hasError('pattern')) {
            return 'ce champ doit contenir uniquement des chiffres'
        } else if (ctrl.hasError('confirmDateValidator')) {
            return 'La date de début doit être inférieure à la date de fin'
        } else {
            return 'Ce champ contient une erreur';
        }
    }
}
