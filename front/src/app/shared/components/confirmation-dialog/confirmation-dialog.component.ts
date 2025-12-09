import {Component, Inject, WritableSignal} from '@angular/core';
import {
    MAT_DIALOG_DATA,
    MatDialogActions,
    MatDialogClose,
    MatDialogContent,
    MatDialogRef,
    MatDialogTitle,
} from '@angular/material/dialog';
import {MatButton} from "@angular/material/button";
import {NgClass, TitleCasePipe} from "@angular/common";
import {ReactiveFormsModule} from "@angular/forms";
import {
    CrpcenAssociationComponent
} from "../../../prospects/fiche-propsect/prospect/transfert-prospect-to-client/crpcen-association/crpcen-association.component";
import {
    TransfertProspectToClientService
} from "../../../prospects/fiche-propsect/prospect/transfert-prospect-to-client/services/transfert-prospect-to-client.service";

@Component({
    selector: 'app-confirmation-ajout-alertes-commentaires-rdv',
    standalone: true,
    imports: [
        MatDialogContent,
        MatDialogActions,
        MatButton,
        MatDialogClose,
        MatDialogTitle,
        TitleCasePipe,
        ReactiveFormsModule,
        CrpcenAssociationComponent,
        NgClass
    ],
    templateUrl: './confirmation-dialog.component.html',
    styleUrl: './confirmation-dialog.component.sass'
})
export class ConfirmationDialogComponent {

    title!: string;
    message!: string;
    btnOkText!: string;
    btnCancelText!: string;
    crpcen: boolean | null = null;

    crpcenIsValid: WritableSignal<boolean> = this.transfertProspectToClient.crpcenIsValid

    constructor(@Inject(MAT_DIALOG_DATA) public data: any, private dialogRef: MatDialogRef<ConfirmationDialogComponent>, private transfertProspectToClient: TransfertProspectToClientService) {
        console.log(this.data);
        this.title = this.data.title;
        this.message = this.data.message;
        this.btnOkText = this.data.btnOkText;
        this.btnCancelText = this.data.btnCancelText;
        this.crpcen = this.data.crpcen ?? null;
    }

    /**
     * Méthode confirm qui ferme une boîte de dialogue avec une réponse de confirmation.
     *
     * @return {boolean} Retourne `true` pour indiquer qu'une confirmation a été effectuée.
     */
    confirm() {
        this.dialogRef.close(true); // Retourne `true` pour la confirmation
    }

    /**
     * Annule l'opération en cours et ferme la boîte de dialogue.
     *
     * @return {boolean} Retourne toujours `false` pour indiquer que l'annulation a été effectuée.
     */
    cancel() {
        this.dialogRef.close(false); // Retourne `false` pour l'annulation
    }

}
