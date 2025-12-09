import {Component, Input, OnInit, signal, WritableSignal} from '@angular/core';
import {DatePipe, DecimalPipe, NgIf, UpperCasePipe} from "@angular/common";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";
import {MatDatepicker, MatDatepickerInput, MatDatepickerToggle} from "@angular/material/datepicker";
import {MatError, MatFormField, MatLabel, MatSuffix} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {MatOption} from "@angular/material/core";
import {MatSelect} from "@angular/material/select";
import {AbstractControl, FormControl, FormGroup, ReactiveFormsModule, Validators} from "@angular/forms";
import {SplitPipe} from "../../../../shared/custom_pipes/split/split.pipe";
import {MatDialog} from "@angular/material/dialog";
import {ToolsService} from "../../../../shared/services/tools/tools.service";
import {
    ConfirmationDialogComponent
} from "../../../../shared/components/confirmation-dialog/confirmation-dialog.component";
import {ContratUrbanismeService} from "./services/contrat-urbanisme.service";

@Component({
  selector: 'app-contrat-urbanisme',
  standalone: true,
    imports: [
        DatePipe,
        DecimalPipe,
        LoaderLogoComponent,
        MatDatepicker,
        MatDatepickerInput,
        MatDatepickerToggle,
        MatError,
        MatFormField,
        MatInput,
        MatLabel,
        MatOption,
        MatSelect,
        MatSuffix,
        NgIf,
        ReactiveFormsModule,
        SplitPipe,
        UpperCasePipe
    ],
  templateUrl: './contrat-urbanisme.component.html',
  styleUrl: './contrat-urbanisme.component.sass'
})
export class ContratUrbanismeComponent implements OnInit  {
    @Input() client !: any

    today: Date = new Date();
    contratActif = this.contratUrbanismeService.contratActif
    loading: boolean = false;
    loaderContrat: WritableSignal<boolean> = this.contratUrbanismeService.loaderContrat

    constructor(
        private contratUrbanismeService: ContratUrbanismeService,
        private dialog: MatDialog,
        private toolsService: ToolsService
    ) {
    }

    contratForm: FormGroup = this.contratUrbanismeService.contratForm
    editView: WritableSignal<boolean> = signal(false)
    showInputDateCloture: boolean = false

    ngOnInit(): void {
        console.log('here')
        this.getContratActif()
    }

    sendEditContrat() {
        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: "Contrat",
                message: 'Etes vous certain de vouloir modifier ce contrat ?',
                btnOkText: 'Modifier',
                btnCancelText: 'Annuler'
            }
        }).afterClosed().subscribe((confirm: boolean) => {
            if (confirm) {
                this.loading = true;
                this.contratUrbanismeService.sendModificationContrat(this.client.etude.id)
                    .subscribe({
                        next: (v: any) => {
                            this.loading = false;
                            console.log(v)
                            if (v.success) {
                                this.toolsService.openSnackBar('success', v.message)
                                this.switchView()
                                this.getContratActif()
                            }
                        },
                        error: (e: Error) => {
                            this.loading = false;
                            this.toolsService.openSnackBar('error', 'Une erreur est survenue')
                        }
                    })
            }
        })
    }

    getFormControlErrorText(ctrl: AbstractControl) {
        if (ctrl.hasError('required')) {
            return 'ce champ est requis';
        } else if (ctrl.hasError('pattern')) {
            return 'ce champ doit contenir uniquement des chiffres'
        } else if (ctrl.hasError('invalidIban')) {
            return 'IBAN invalide'
        } else {
            return 'Ce champ contient une erreur';
        }
    }

    getContratActif() {
        this.contratUrbanismeService.getContratActifEtude(this.client.etude.id)
    }

    switchView() {
        this.editView.set(!this.editView());
        if (this.editView() && this.contratActif()) {
            this.contratUrbanismeService.fillEditableForm();
        }
    }


    toggleInputDateCloture() {
        this.showInputDateCloture = !this.showInputDateCloture;
    }
}
