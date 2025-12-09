import {Component} from '@angular/core';
import {ICellRendererParams} from "ag-grid-community";
import {DatePipe, NgClass, NgIf} from "@angular/common";
import {MatTooltip} from "@angular/material/tooltip";
import {ICellRendererAngularComp} from "ag-grid-angular";
import {AbsolutePipe} from "../../../../shared/custom_pipes/absolute/absolute.pipe";

@Component({
    selector: 'app-card-alerte-rdv-commentaire-ag-grid',
    standalone: true,
    imports: [
        DatePipe,
        MatTooltip,
        NgIf,
        NgClass,
        AbsolutePipe,
    ],
    templateUrl: './card-alerte-rdv-commentaire-ag-grid.component.html',
    styleUrl: './card-alerte-rdv-commentaire-ag-grid.component.sass'
})
export class CardAlerteRdvCommentaireAgGridComponent implements ICellRendererAngularComp {


    constructor() {
    }

    params!: ICellRendererParams;
    donnees!: any;
    private componentParent!: any;


    agInit(params: ICellRendererParams): void {
        this.params = params;
        this.donnees = params.data;
        this.componentParent = this.params.context.componentParent;
    }

    refresh(params: ICellRendererParams): boolean {
        this.params = params;
        this.donnees = params.data;
        return true;
    }

    traiterAlerte(alerte: any) {
        this.componentParent.marquerAlerteCommeTraitee(alerte)
    }

    reporterAlerte(alerte: any) {
        this.componentParent.reporterAlerte(alerte)
    }

    openEditCommentaire(commentaire: any) {
        this.componentParent.openEditCommentaire(commentaire)
    }

    openEditRdv(rdv: any) {
        this.componentParent.openEditRdv(rdv)
    }
}
