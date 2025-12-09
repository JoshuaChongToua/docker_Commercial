import {
    Component,
    Input,
    OnChanges,
    OnInit,
    SimpleChanges,
    WritableSignal
} from '@angular/core';
import {CommonModule} from "@angular/common";
import {FullCalendarModule} from "@fullcalendar/angular";
import {ClientService} from "./services/client.service";
import {AbstractControl, ReactiveFormsModule} from "@angular/forms";
import {MatFormFieldModule} from "@angular/material/form-field";
import {MatInputModule} from "@angular/material/input";
import {MatCheckboxModule} from '@angular/material/checkbox';
import {LoginService} from "../../../login/services/login-service.service";
import {ViewEncapsulation} from '@angular/core';
import {CreditsComponent} from "./credits/credits.component";
import {EtatCompteComponent} from "./etat-compte/etat-compte.component";
import {OffrirCreditsWidgetComponent} from "./offrir-credits-widget/offrir-credits-widget.component";
import {AgendaComponent} from "./agenda/agenda.component";
import {InfosClientComponent} from "./infos-client/infos-client.component";
import {EditInfosClientComponent} from "./edit-infos-client/edit-infos-client.component";
import {
    AjoutAlertesCommentairesRdvComponent
} from "../alertes-commentaires-rdv/ajout-alertes-commentaires-rdv/ajout-alertes-commentaires-rdv.component";
import {AlertesCommentairesRdvComponent} from "../alertes-commentaires-rdv/alertes-commentaires-rdv.component";


@Component({
    selector: 'app-client',
    standalone: true,
    imports: [
        CommonModule,
        FullCalendarModule,
        ReactiveFormsModule,
        MatFormFieldModule,
        MatInputModule,
        MatCheckboxModule,
        CreditsComponent,
        EtatCompteComponent,
        OffrirCreditsWidgetComponent,
        AgendaComponent,
        InfosClientComponent,
        EditInfosClientComponent,
        AjoutAlertesCommentairesRdvComponent,
        AlertesCommentairesRdvComponent,

    ],
    encapsulation: ViewEncapsulation.None,
    templateUrl: './client.component.html',
    styleUrl: './client.component.sass',
})


export class ClientComponent implements OnInit, OnChanges {

    @Input() client: any;
    @Input() rerender!: number;
    editInfoUser: WritableSignal<boolean> = this.clientService.editInfoUser
    // calendarOptions: WritableSignal<CalendarOptions> = this.clientService.calendarOptions


    user !: any;

    constructor(
        private clientService: ClientService,
        private loginService: LoginService,
    ) {

    }


    /**
     * Méthode appelée automatiquement après l'initialisation du composant.
     * Elle souscrit au flux userConnected$ du service loginService pour mettre à jour la propriété user
     * avec les informations de l'utilisateur connecté.
     *
     * @return {void} Ne retourne pas de valeur.
     */
    ngOnInit() {
        // this.initialiseConsoBarre()
        this.loginService.userConnected$.subscribe((userData) => {
            this.user = userData;
        });
    }

    /**
     * Méthode appelée lorsqu'une ou plusieurs propriétés liées aux données d'entrée (Input) du composant
     * subissent des modifications. Cela permet de réagir aux changements et d'exécuter la logique nécessaire.
     *
     * @param changes Un objet de type SimpleChanges qui contient les anciennes et nouvelles valeurs
     * des propriétés d'entrée modifiées ainsi que leurs statuts correspondants.
     * @return void
     */
    ngOnChanges(changes: SimpleChanges) {
        // this.initialiseConsoBarre()
        this.clientService.currentClientId = this.client.etude.id
    }

    /**
     * Change le mode d'édition de l'information utilisateur.
     * Bascule entre le mode lecture et le mode édition.
     * Si le mode édition est activé, remplit le formulaire avec les informations actuelles de l'utilisateur.
     *
     * @return {void} Ne retourne rien.
     */
    switchMode() {
        this.editInfoUser.set(!this.editInfoUser());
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
}
