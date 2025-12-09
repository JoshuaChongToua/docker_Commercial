import {Component, Input} from '@angular/core';
import {
    ConfirmationDialogComponent
} from "../../../../shared/components/confirmation-dialog/confirmation-dialog.component";
import {MatDialog} from "@angular/material/dialog";
import {SuppressionProspectService} from "./services/suppression-prospect.service";

@Component({
    selector: 'app-suppression-prospect',
    standalone: true,
    imports: [],
    templateUrl: './suppression-prospect.component.html',
    styleUrl: './suppression-prospect.component.sass'
})
export class SuppressionProspectComponent {

    @Input() prospect!: any;

    constructor(private suppressionProspectService: SuppressionProspectService, private dialog: MatDialog) {
    }

    openConfirm() {
        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: 'Supprimer le prospect',
                message: 'Êtes vous certain de vouloir supprimer ce prospect ?',
                btnOkText: 'Supprimer',
                btnCancelText: 'Annuler'
            }
        }).afterClosed().subscribe((confirm: boolean) => {
            if (confirm) {
                this.suppressionProspectService.masquerProspect(this.prospect.id)
            }
        })
    }
}
