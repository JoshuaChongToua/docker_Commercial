import {Component} from '@angular/core';
import {CreationClientService} from "./services/creation-client.service";
import {FormControl, ReactiveFormsModule} from "@angular/forms";
import {CreationClientNotComponent} from "./creation-client-not/creation-client-not.component";
import {CreationClientEpComponent} from "./creation-client-ep/creation-client-ep.component";
import {CreationClientNrComponent} from "./creation-client-nr/creation-client-nr.component";

@Component({
    selector: 'app-creation-client',
    standalone: true,
    imports: [
        ReactiveFormsModule,
        CreationClientNotComponent,
        CreationClientEpComponent,
        CreationClientNrComponent
    ],
    templateUrl: './creation-client.component.html',
    styleUrl: './creation-client.component.sass'
})
export class CreationClientComponent {

    constructor(private creationClientService: CreationClientService) {
    }

    plateformeControl: FormControl = this.creationClientService.plateformeControl;

}
