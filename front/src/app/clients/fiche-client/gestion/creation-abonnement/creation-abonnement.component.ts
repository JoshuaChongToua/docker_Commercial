import {Component, Input, OnInit, signal, WritableSignal} from '@angular/core';
import {MatDatepicker, MatDatepickerInput, MatDatepickerToggle} from "@angular/material/datepicker";
import {MatError, MatFormField, MatLabel, MatSuffix} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {MatOption, MatSelect} from "@angular/material/select";
import {AbstractControl, FormControl, FormGroup, ReactiveFormsModule, Validators} from "@angular/forms";
import {CreationAbonnementService} from "./services/creation-abonnement.service";
import {MatDialog} from "@angular/material/dialog";
import {
    ConfirmationDialogComponent
} from "../../../../shared/components/confirmation-dialog/confirmation-dialog.component";
import {DatePipe, DecimalPipe, NgIf, UpperCasePipe} from "@angular/common";
import {ToolsService} from "../../../../shared/services/tools/tools.service";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";
import {SplitPipe} from "../../../../shared/custom_pipes/split/split.pipe";

@Component({
    selector: 'app-creation-abonnement',
    standalone: true,
    imports: [
        MatDatepicker,
        MatDatepickerInput,
        MatDatepickerToggle,
        MatFormField,
        MatInput,
        MatLabel,
        MatOption,
        MatSelect,
        MatSuffix,
        MatError,
        ReactiveFormsModule,
        DatePipe,
        NgIf,
        UpperCasePipe,
        LoaderLogoComponent,
        SplitPipe,
        DecimalPipe
    ],
    templateUrl: './creation-abonnement.component.html',
    styleUrl: './creation-abonnement.component.sass'
})
export class CreationAbonnementComponent implements OnInit {

    @Input() client !: any

    today: Date = new Date();
    aboActif = this.creationAbonnementService.aboActif
    loading: boolean = false;
    date_cloture: FormControl = new FormControl(null, [Validators.required]);
    loaderAbo: WritableSignal<boolean> = this.creationAbonnementService.loaderAbo

    constructor(private creationAbonnementService: CreationAbonnementService, private dialog: MatDialog, private toolsService: ToolsService) {
    }

    creationAbonnementForm: FormGroup = this.creationAbonnementService.creationAbonnementForm
    editView: WritableSignal<boolean> = signal(false)
    showInputDateCloture: boolean = false

    /**
     * Méthode Angular lifecycle hook appelée après la création du composant.
     * Elle initialise la logique nécessaire au composant en cours.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    ngOnInit(): void {
        this.getAbonnementActif()
    }

    /**
     * Envoie les données du formulaire de création d'abonnement au serveur.
     * Cette méthode est utilisée pour transmettre les informations saisies par l'utilisateur
     * concernant un nouvel abonnement afin de les traiter ou de les enregistrer.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    sendCreationAbonnement() {
        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: "Creation Abonnement",
                message: 'Etes vous certain de vouloir créer cet abonnement ?',
                btnOkText: 'Créer',
                btnCancelText: 'Annuler'
            }
        }).afterClosed().subscribe((confirm: boolean) => {
            if (confirm) {
                this.loading = true;
                this.creationAbonnementService.sendCreationAbonnement(this.client.etude.id).subscribe({
                    next: (v: any) => {
                        this.loading = false;
                        console.log(v)
                        if (v.success) {
                            this.toolsService.openSnackBar('success', v.message)
                            this.getAbonnementActif()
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

    sendEditAbonnement() {
        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: "Creation Abonnement",
                message: 'Etes vous certain de vouloir modifier cet abonnement ?',
                btnOkText: 'Modifier',
                btnCancelText: 'Annuler'
            }
        }).afterClosed().subscribe((confirm: boolean) => {
            if (confirm) {
                this.loading = true;
                this.creationAbonnementService.sendModificationAbonnement()
                    .subscribe({
                        next: (v: any) => {
                            this.loading = false;
                            console.log(v)
                            if (v.success) {
                                this.toolsService.openSnackBar('success', v.message)
                                this.switchView()
                                this.getAbonnementActif()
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

    getAbonnementActif() {
        this.creationAbonnementService.getAbonnementActifEtude(this.client.etude.id)
    }

    switchView() {
        this.editView.set(!this.editView());
        if (this.editView() && this.aboActif()) {
            this.creationAbonnementService.fillEditableForm();
            this.creationAbonnementService.disableNonEditableFields();
        }
    }

    cloturerAbonnement() {
        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: "Clôture d'un abonnement",
                message: 'Etes vous certain de vouloir clôturer cet abonnement ?',
                btnOkText: 'Clôturer',
                btnCancelText: 'Annuler'
            }
        }).afterClosed().subscribe((confirm: boolean) => {
            if (confirm) {
                this.creationAbonnementService.cloturerAbonnement(this.client.abonnement.id, this.date_cloture.value, this.client.etude.id)
            }
        })
    }

    toggleInputDateCloture() {
        this.showInputDateCloture = !this.showInputDateCloture;
    }

}
