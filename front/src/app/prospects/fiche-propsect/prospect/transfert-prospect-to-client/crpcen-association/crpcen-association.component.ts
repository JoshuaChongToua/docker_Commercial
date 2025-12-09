import {Component, ViewEncapsulation, WritableSignal} from '@angular/core';
import {MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {ReactiveFormsModule} from "@angular/forms";
import {TransfertProspectToClientService} from "../services/transfert-prospect-to-client.service";
import {LoaderLogoComponent} from "../../../../../shared/components/loader-logo/loader-logo.component";

@Component({
    selector: 'app-crpcen-association',
    standalone: true,
    imports: [
        MatFormField,
        MatInput,
        MatLabel,
        ReactiveFormsModule,
        LoaderLogoComponent
    ],
    templateUrl: './crpcen-association.component.html',
    styleUrl: './crpcen-association.component.sass',
    encapsulation: ViewEncapsulation.None,
})
export class CrpcenAssociationComponent {
    constructor(private transfertProspectToClient: TransfertProspectToClientService) {
    }

    ngOnInit() {
        this.crpcenControl.valueChanges.subscribe(() => {
            this.crpcenIsValid.set(false);
        });
    }

    crpcenIsValid: WritableSignal<boolean> = this.transfertProspectToClient.crpcenIsValid;
    loaderValider: WritableSignal<boolean> = this.transfertProspectToClient.loaderValider;

    crpcenControl = this.transfertProspectToClient.crpcenControl;

    checkCrpcen() {
        this.transfertProspectToClient.checkCrpcen()
    }
}
