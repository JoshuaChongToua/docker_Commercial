import {Component, EventEmitter, Input, OnInit, Output, WritableSignal} from '@angular/core';
import {AbstractControl, FormGroup, ReactiveFormsModule} from "@angular/forms";
import {MatError, MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {MatOption, MatSelect} from "@angular/material/select";
import {
    ConfirmationDialogComponent
} from "../../../../shared/components/confirmation-dialog/confirmation-dialog.component";
import {MatDialog} from "@angular/material/dialog";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";
import {EditInfosClientService} from "./services/edit-infos-client.service";
import {Subscription} from "rxjs";
import {InfosClientService} from "../infos-client/services/infos-client.service";
import {FicheClientService} from "../../services/fiche-client.service";
import {Logiciel} from "../../../../shared/interfaces/logiciel.interface";
import {ClientService} from "../services/client.service";
import {
    InfosProspectService
} from "../../../../prospects/fiche-propsect/prospect/infos-prospect/services/infos-prospect.service";

@Component({
    selector: 'app-edit-infos-client',
    standalone: true,
    imports: [
        ReactiveFormsModule,
        MatFormField,
        MatInput,
        MatLabel,
        MatOption,
        MatError,
        MatSelect,
        LoaderLogoComponent,
    ],
    templateUrl: './edit-infos-client.component.html',
    styleUrl: './edit-infos-client.component.sass'
})
export class EditInfosClientComponent implements OnInit {

    @Input() client: any
    @Output() switchMode = new EventEmitter()
    subscriptionToInfosClient!: Subscription
    logiciels !: Logiciel[]

    constructor(
        private editInfosClientService: EditInfosClientService,
        private dialog: MatDialog,
        private infosClientService: InfosClientService,
        private ficheClientService: FicheClientService,
        private clientService: ClientService,
        private infosProspectService: InfosProspectService,
    ) {
    }

    editInfosEtudeForm: FormGroup = this.editInfosClientService.editInfosEtudeForm
    sendingInfosLoader: WritableSignal<boolean> = this.editInfosClientService.sendingLoader

    ngOnInit() {
        this.subscriptionToInfosClient = this.infosClientService.infosClient$.subscribe(infosClient => {
            this.editInfosClientService.fillFormToEdit(infosClient);
        })
        this.ficheClientService.getALlLogiciels().subscribe({
            next: (logiciels) => {
                this.logiciels = logiciels
            }
        });
        if (this.client.plateforme === "NOT") {
            this.infosProspectService.infosListeActivites$.subscribe(activites => {
                if (activites && activites.length > 0) {
                    const activiteNotaire = activites.find((a: any) => a.id === 1);
                    this.editInfosEtudeForm.get('activite')?.patchValue(activiteNotaire.nom)
                    this.editInfosEtudeForm.get('activite')?.disable()
                }
            });
        }
    }

    ngOnDestroy() {
        this.subscriptionToInfosClient.unsubscribe()
        this.clientService.editInfoUser.set(false)

    }

    /**
     * Envoie les informations modifiées via le service client.
     *
     * @return {void} Retourne rien. La méthode effectue une action sans produire de résultat.
     */
    sendEditInfos(): void {
        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: "Modification Client",
                message: "Etes vous certain d'effectuer les modifications sur le client ?",
                btnOkText: "Valider",
                btnCancelText: "Annuler",
            }
        }).afterClosed().subscribe((confirm: boolean) => {
            if (confirm) {
                this.editInfosClientService.sendEditInfos(this.client.plateforme)
            }
        })
    }

    /**
     * Retourne le message d'erreur correspondant à l'erreur présente dans un AbstractControl donné.
     *
     * @param {AbstractControl} ctrl - Le contrôle du formulaire à vérifier pour les erreurs.
     * @return {string} Le message d'erreur correspondant à l'erreur détectée dans le contrôle ou un message d'erreur générique si aucune erreur spécifique n'est trouvée.
     */
    getFormControlErrorText(ctrl: AbstractControl): string {
        if (ctrl.hasError('required')) {
            return 'ce champ est requis';
        } else if (ctrl.hasError('pattern')) {
            return 'ce champ doit contenir uniquement des lettres'
        } else if (ctrl.hasError('minlength')) {
            return 'ce champ doit contenir un maximum 5 caracteres'
        } else {
            return 'Ce champ contient une erreur';
        }
    }

    switchToInfosNonEditableMode() {
        this.switchMode.emit(true);
    }

}
