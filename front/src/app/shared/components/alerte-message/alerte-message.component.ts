import {Component, Inject, OnInit} from '@angular/core';
import {
    MAT_DIALOG_DATA,
    MatDialog,
    MatDialogActions,
    MatDialogClose,
    MatDialogContent, MatDialogRef,
    MatDialogTitle
} from "@angular/material/dialog";
import {MatButton} from "@angular/material/button";
import {TitleCasePipe} from "@angular/common";

@Component({
    selector: 'app-alerte-message',
    standalone: true,
    imports: [
        MatButton,
        MatDialogActions,
        MatDialogClose,
        MatDialogContent,
        MatDialogTitle,
        TitleCasePipe
    ],
    templateUrl: './alerte-message.component.html',
    styleUrl: './alerte-message.component.sass'
})
export class AlerteMessageComponent implements OnInit {

    constructor(@Inject(MAT_DIALOG_DATA) public data: any, private dialogRef: MatDialogRef<AlerteMessageComponent>) {
    }

    ngOnInit() {
        console.log(this.data)
    }

    close() {
        this.dialogRef.close();
    }
}
