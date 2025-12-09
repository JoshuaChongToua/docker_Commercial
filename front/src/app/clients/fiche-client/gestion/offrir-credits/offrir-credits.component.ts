import {Component, Inject, Input, OnInit, Optional, WritableSignal} from '@angular/core';
import {MatError, MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {MatOption, MatSelect} from "@angular/material/select";
import {OffrirCreditsService} from "./services/offrir-credits.service";
import {AbstractControl, FormGroup, ReactiveFormsModule} from "@angular/forms";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";
import {MAT_DIALOG_DATA, MatDialog} from "@angular/material/dialog";
import {
    ConfirmationDialogComponent
} from "../../../../shared/components/confirmation-dialog/confirmation-dialog.component";

@Component({
    selector: 'app-offrir-credits',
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
    templateUrl: './offrir-credits.component.html',
    styleUrl: './offrir-credits.component.sass'
})
export class OffrirCreditsComponent implements OnInit {
    @Input() client!: any;

    offrirCreditsForm: FormGroup = this.offrirCreditService.offrirCreditsForm;
    loading: WritableSignal<boolean> = this.offrirCreditService.loadingSendingOffrirCredits

    constructor(private offrirCreditService: OffrirCreditsService, private dialog: MatDialog, @Optional() @Inject(MAT_DIALOG_DATA) public data?: any) {
    }

    ngOnInit(): void {
        console.log(this.data)
    }

    getFormControlErrorText(ctrl: AbstractControl) {
        if (ctrl.hasError('required')) {
            return 'ce champ est requis';
        } else if (ctrl.hasError('pattern')) {
            return 'ce champ doit contenir uniquement des chiffres'
        } else {
            return 'Ce champ contient une erreur';
        }
    }


    sendOffrirCreditsForm() {
        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: "Confirmer les crédits offers",
                message: "Êtes vous certains de vouloir offrir ces crédits ?",
                btnOkText: "Offrir",
                btnCancelText: "Annuler"
            }
        }).afterClosed().subscribe((confirm: boolean) => {
            if (confirm) {
                this.offrirCreditService.sendOffrirCreditsForm(this.client ? this.client.etude.id : this.data.client.etude.id)
            }
            //dans le cas ou le component est ouvert dans la popUp
            if (this.data.client.etude.id) {
                this.dialog.closeAll()
            }
        })
    }
}
