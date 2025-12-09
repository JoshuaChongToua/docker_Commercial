import {Component, Inject, OnInit} from '@angular/core';
import {MAT_DIALOG_DATA, MatDialog} from "@angular/material/dialog";
import {NgClass, NgStyle} from "@angular/common";
import {
    ProgressBarCirculaireComponent
} from "../../../shared/components/progress-bar-circulaire/progress-bar-circulaire.component";

@Component({
    selector: 'app-recapitulatif-import',
    standalone: true,
    imports: [
        NgClass,
        NgStyle,
        ProgressBarCirculaireComponent
    ],
    templateUrl: './recapitulatif-import.component.html',
    styleUrl: './recapitulatif-import.component.sass'
})
export class RecapitulatifImportComponent implements OnInit {

    constructor(@Inject(MAT_DIALOG_DATA) public data: any, private dialog: MatDialog) {
    }

    incrementPourcentage: number = 0
    pourcentageSuccesImport = this.data.nb_saved == 0 ? 0 : Math.round((this.data.nb_saved / this.data.nb_initial) * 100)

    ngOnInit(): void {

        this.startIncrement()
    }

    closeModal() {
        this.dialog.closeAll()
    }

    startIncrement() {

        const interval = setInterval(() => {
            if (this.incrementPourcentage < this.pourcentageSuccesImport) {
                this.incrementPourcentage++;
            } else {
                clearInterval(interval);
            }
        }, 20)
    }
}
