import {Component, EventEmitter, Input, OnInit, Output, WritableSignal} from '@angular/core';
import {AbstractControl, FormGroup, FormsModule, ReactiveFormsModule, Validators} from "@angular/forms";
import {MatError, MatFormField, MatLabel, MatSuffix} from "@angular/material/form-field";
import {MatIcon} from "@angular/material/icon";
import {MatInput} from "@angular/material/input";
import {AsyncPipe, NgClass, NgIf} from "@angular/common";
import {document} from "ngx-bootstrap/utils";
import {EditEventService} from "./services/edit-event.service";
import {MatDialog} from "@angular/material/dialog";
import {formateDateToPatchInputDateTime} from "../../../shared/functions/formateDateToPatchInputDateTime";
import {Observable} from "rxjs";
import {LoaderLogoComponent} from "../../../shared/components/loader-logo/loader-logo.component";
import {MatOption} from "@angular/material/autocomplete";
import {MatSelect} from "@angular/material/select";
import {InfosClientService} from "../../../clients/fiche-client/client/infos-client/services/infos-client.service";

@Component({
    selector: 'app-edit-event',
    standalone: true,
    imports: [
        FormsModule,
        MatFormField,
        MatIcon,
        MatInput,
        MatLabel,
        MatSuffix,
        MatError,
        NgIf,
        ReactiveFormsModule,
        AsyncPipe,
        LoaderLogoComponent,
        NgClass,
        MatOption,
        MatSelect
    ],
    templateUrl: './edit-event.component.html',
    styleUrl: './edit-event.component.sass'
})
export class EditEventComponent implements OnInit {

    @Input() data: any
    @Input() infosContactClient!: any;
    @Input() contextChargement!: string;
    @Output() goBackToShowMode = new EventEmitter<boolean>();

    constructor(private dialog: MatDialog, private editEventService: EditEventService, private infosClientService: InfosClientService) {
    }

    editEventForm: FormGroup = this.editEventService.editEventForm
    dateForm: FormGroup = this.editEventService.dateForm
    isFirefox = navigator.userAgent.toLowerCase().includes("firefox");

    context!: 'rdv' | 'commentaires'
    showDateError$: Observable<boolean> = this.editEventService.showDateError$;
    sendingLoading: WritableSignal<boolean> = this.editEventService.sendingLoading

    infosAllCommerciaux$: Observable<any> = this.infosClientService.infosAllCommerciaux$


    ngOnInit(): void {
        if (this.data.root_data) {
            this.context = this.data.type
            this.fillFormWithEventData()
            console.log(this.data.root_data)
        }

        this.infosClientService.getInfosAllCommerciaux()

        this.dateForm.get('debut')?.valueChanges.subscribe((debutValue) => {
            if (debutValue) {
                const debutDate = new Date(debutValue);
                const finDate = new Date(debutDate.getTime() + 15 * 60000);
                const finISO = this.toLocalDatetimeInputFormat(finDate).slice(0, 16);
                this.dateForm.get('fin')?.patchValue(finISO);
                this.editEventForm.updateValueAndValidity()
            }
        });
    }

    openCalendar(cible: number) {
        const elem = document.getElementById('agenda_date_' + cible) as HTMLInputElement
        elem.showPicker()
    }


    closeModal() {
        this.dialog.closeAll()
    }

    fillFormWithEventData() {
        const data = this.data.root_data
        this.editEventForm.get('sujet')?.patchValue(data.sujet)
        this.editEventForm.get('commentaire')?.patchValue(data.commentaire)
        this.editEventForm.get('categorie')!.patchValue(data.categorie)
        if (data.type === "rdv" || this.data.type === "rdv") {
            this.dateForm.get('debut')!.patchValue(formateDateToPatchInputDateTime(data.date_debut))
            this.dateForm.get('fin')!.patchValue(formateDateToPatchInputDateTime(data.date_fin))
            this.editEventForm.get('id_rendezvous')?.patchValue(data.id)
            this.editEventForm.get('attribue_a')?.patchValue(data.attribue_a.username)
            this.editEventForm.get('attribue_a')?.setValidators(Validators.required);
            this.editEventForm.get('attribue_a')?.updateValueAndValidity();
        } else {
            this.editEventForm.get('id_commentaire')?.patchValue(data.id)
            this.dateForm.clearValidators()
            this.dateForm.get('debut')?.clearValidators();
            this.dateForm.get('fin')?.clearValidators();
            this.dateForm.get('debut')?.updateValueAndValidity();
            this.dateForm.get('fin')?.updateValueAndValidity()
            this.dateForm.updateValueAndValidity();
        }

    }

    sendUpdate() {
        this.editEventService.sendUpdateAlerteOuRDV(this.context, this.contextChargement, this.data.root_data.id_client ? this.data.root_data.id_client : this.data.root_data.prospect_id, this.data.root_data.plateforme_client.libelle)
    }

    getFormControlErrorText(ctrl: AbstractControl) {
        if (ctrl.hasError('required')) {
            return 'ce champ est requis';
        } else if (ctrl.hasError('confirmDateValidator')) {
            return 'La date de début doit être inférieure à la date de fin'
        } else {
            return 'Ce champ contient une erreur';
        }
    }

    switchToShowMode() {
        this.goBackToShowMode.emit(true);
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
