import {Component, Inject, Input, OnInit, Optional, ViewEncapsulation, WritableSignal} from '@angular/core';
import {AbstractControl, FormGroup, FormsModule, ReactiveFormsModule, Validators} from "@angular/forms";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";
import {MatError, MatFormField, MatLabel, MatSuffix} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {AlertesCommentairesRdvService} from "../services/alertes-commentaires-rdv.service";
import {MAT_DIALOG_DATA, MatDialog} from "@angular/material/dialog";
import {AsyncPipe, NgClass, NgIf} from "@angular/common";
import {MatIcon} from "@angular/material/icon";
import {Observable} from "rxjs";
import {InfosClientService} from "../../client/infos-client/services/infos-client.service";
import {MatOption} from "@angular/material/autocomplete";
import {MatSelectModule} from '@angular/material/select';
import {compareDateValidator} from "../../../../shared/validators/compareDateValidator";

@Component({
    selector: 'app-ajout-alertes-commentaires-rdv',
    standalone: true,
    imports: [
        FormsModule,
        LoaderLogoComponent,
        MatError,
        MatFormField,
        MatInput,
        MatLabel,
        ReactiveFormsModule,
        NgClass,
        MatIcon,
        MatSuffix,
        NgIf,
        MatOption,
        MatSelectModule,
        AsyncPipe
    ],
    encapsulation: ViewEncapsulation.None,
    templateUrl: './ajout-alertes-commentaires-rdv.component.html',
    styleUrl: './ajout-alertes-commentaires-rdv.component.sass'
})
export class AjoutAlertesCommentairesRdvComponent implements OnInit {

    @Input() client!: any;
    @Input() prospect!: any
    @Input() onPageClient: boolean = false;
    @Input() contextChargement !: 'client_widget' | 'client' | 'prospect' | 'prospect_widget'

    constructor(
        private alerteCommentaireService: AlertesCommentairesRdvService,
        private dialog: MatDialog,
        private infosClientService: InfosClientService,
        @Optional() @Inject(MAT_DIALOG_DATA) public clientData: any,
    ) {
        if (clientData?.client) {
            this.client = clientData.client;
        }
        if (clientData?.prospect) {
            this.prospect = clientData.prospect;
        }
        if (clientData?.contextChargement) {
            this.contextChargement = clientData?.contextChargement;
        }
    }

    alerteCreateLoader: WritableSignal<boolean> = this.alerteCommentaireService.alerteCreateLoader
    activeForm: FormGroup = this.alerteCommentaireService.eventForm
    dateForm: FormGroup = this.alerteCommentaireService.dateForm
    showDateError$: Observable<boolean> = this.alerteCommentaireService.showDateError$;

    showDate = true
    typeSelected = "alertes"

    isFirefox = false

    infosAllClient$: Observable<any> = this.infosClientService.infosAllClient$
    infosAllCommerciaux$: Observable<any> = this.infosClientService.infosAllCommerciaux$
    clientList: any[] = []
    commerciaux: any[] = []
    todayDate: any
    todayDateTime: any


    ngOnInit() {
        this.infosClientService.getInfosAllCommerciaux()

        if (this.client) {
            this.infosClientService.getInfosAllClientOfThisEtude(this.client.etude.id)
        }
        const date = new Date()
        const pad = (n: number) => n.toString().padStart(2, '0');
        this.todayDate = date.toISOString().split("T")[0]
        this.todayDateTime = `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`

        this.isFirefox = navigator.userAgent.toLowerCase().includes("firefox");
        this.infosAllClient$.subscribe((v: any) => {
            if (v) {
                this.clientList = v.usersOfEtude
            }
        })

        this.infosAllCommerciaux$.subscribe((v: any) => {
            if (v) {
                this.commerciaux = v
            }
        })

        // Remplit dateForm fin avec la date de début + 15 minutes
        this.dateForm.get('debut')?.valueChanges.subscribe((debutValue) => {
            if (debutValue) {
                const debutDate = new Date(debutValue);
                const finDate = new Date(debutDate.getTime() + 15 * 60000);
                const finISO = this.toLocalDatetimeInputFormat(finDate).slice(0, 16);
                this.dateForm.get('fin')?.patchValue(finISO);
                this.activeForm.updateValueAndValidity()
            }
        });

        this.alerteCommentaireService.contextChargement = this.contextChargement

    }

    /**
     * Retourne le message d'erreur correspondant à l'erreur présente dans un AbstractControl donné.
     *
     * @param {AbstractControl} ctrl - Le contrôle du formulaire à vérifier pour les erreurs.
     * @return {string} Le message d'erreur correspondant à l'erreur détectée dans le contrôle ou un message d'erreur générique si aucune erreur spécifique n'est trouvée.
     */
    getFormControlErrorText(ctrl: AbstractControl) {
        if (ctrl.hasError('required')) {
            return 'ce champ est requis';
        } else if (ctrl.hasError('pattern')) {
            return 'ce champ doit contenir uniquement des lettres'
        } else if (ctrl.hasError('minlength')) {
            return 'ce champ doit contenir un maximum 5 caracteres'
        } else if (ctrl.hasError('doublons')) {
            return 'Une ou plusieurs parcelles identiques ont déjà été ajoutées'
        } else if (ctrl.hasError('confirmDateValidator')) {
            return 'La date de début doit être inférieure à la date de fin'
        } else {
            return 'Ce champ contient une erreur';
        }
    }

    createEvent() {
        this.alerteCommentaireService.createEvent(this.client ? this.client : this.prospect, this.typeSelected, this.contextChargement)
    }

    /**
     * Retire ou ajoute les validateurs du formulaire actif et du formulaire
     * de date en fonction du type sélectionné.
     */
    showForm(showDate: boolean, typeSelected: string, prospect: any = null) {
        this.showDate = showDate;
        this.activeForm.reset()
        this.activeForm.get('emailClient')?.clearValidators();
        this.activeForm.get('attribue_a')?.clearValidators();
        this.dateForm.clearValidators()
        this.dateForm.get('debut')?.clearValidators();
        this.dateForm.get('fin')?.clearValidators();
        if (typeSelected !== 'commentaires') {
            this.dateForm.get('debut')?.setValidators(Validators.required)
            this.dateForm.get('fin')?.setValidators(Validators.required)
            this.dateForm.setValidators(compareDateValidator('debut', 'fin'));
            if (typeSelected === 'rdv') {
                this.activeForm.get('attribue_a')?.setValidators(Validators.required);
                this.activeForm.get('emailClient')?.setValidators(Validators.required);
                if (this.contextChargement === "prospect_widget" || this.contextChargement === "prospect") {
                    this.activeForm.get('emailClient')?.patchValue([prospect.email])
                }
            }
        }
        this.activeForm.get('attribue_a')?.updateValueAndValidity();
        this.activeForm.get('emailClient')?.updateValueAndValidity();
        this.dateForm.get('debut')?.updateValueAndValidity();
        this.dateForm.get('fin')?.updateValueAndValidity();
        this.dateForm.updateValueAndValidity();

        this.activeForm.get('id_client')?.setValue(this.alerteCommentaireService.clientEtudeId)
        this.activeForm.get('departement')?.setValue(this.alerteCommentaireService.clientDepartement)
        this.typeSelected = typeSelected
    }

    /**
     * Ferme le formulaire
     */
    closeDialog() {
        this.dialog.closeAll()
    }

    /**
     * Ouvre le calendrier pour choisir une date
     * @param calendarToOpen id du calendrier à ouvrir
     */
    openCalendar(calendarToOpen: string) {
        const elem = document.getElementById('date_' + calendarToOpen) as HTMLInputElement
        elem.showPicker()
    }

    /**
     * Convertit une date JavaScript en format ISO local pour les champs de saisie de date et heure.
     * @param {Date} date - La date à convertir.
     * @return {string} La date au format ISO local, compatible avec les champs de saisie de date et heure.
     */
    toLocalDatetimeInputFormat(date: Date): string {
        const pad = (n: number) => n.toString().padStart(2, '0');

        const year = date.getFullYear();
        const month = pad(date.getMonth() + 1);
        const day = pad(date.getDate());
        const hours = pad(date.getHours());
        const minutes = pad(date.getMinutes());

        return `${year}-${month}-${day}T${hours}:${minutes}`;
    }
}
