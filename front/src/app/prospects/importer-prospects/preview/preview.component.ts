import {Component, Inject, OnInit} from '@angular/core';
import {MAT_DIALOG_DATA, MatDialogRef} from "@angular/material/dialog";

@Component({
    selector: 'app-preview',
    standalone: true,
    imports: [],
    templateUrl: './preview.component.html',
    styleUrl: './preview.component.sass'
})
export class PreviewComponent implements OnInit {
    constructor(@Inject(MAT_DIALOG_DATA) public data: any, private dialogRef: MatDialogRef<PreviewComponent>) {
    }

    ngOnInit(): void {
        console.log(this.data);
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
