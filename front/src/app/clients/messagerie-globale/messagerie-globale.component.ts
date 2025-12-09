import {Component} from '@angular/core';
import {FormsModule, ReactiveFormsModule} from "@angular/forms";
import {MessagerieComponent} from "../fiche-client/messagerie/messagerie.component";

@Component({
    selector: 'app-messagerie-globale',
    standalone: true,
    imports: [
        ReactiveFormsModule,
        FormsModule,
        MessagerieComponent
    ],
    templateUrl: './messagerie-globale.component.html',
    styleUrl: './messagerie-globale.component.sass'
})
export class MessagerieGlobaleComponent {

}
