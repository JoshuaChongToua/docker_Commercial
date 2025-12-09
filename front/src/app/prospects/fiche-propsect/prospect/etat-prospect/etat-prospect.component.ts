import {Component, Input, OnInit} from '@angular/core';
import {EtatProspectService} from "./services/etat-prospect.service";
import {DatePipe, NgClass, NgIf} from "@angular/common";
import {MatDialog} from "@angular/material/dialog";
import {EditEtatProspectComponent} from "./edit-etat-prospect/edit-etat-prospect.component";

@Component({
    selector: 'app-etat-prospect',
    standalone: true,
    imports: [
        DatePipe,
        NgClass,
        NgIf
    ],
    templateUrl: './etat-prospect.component.html',
    styleUrl: './etat-prospect.component.sass'
})
export class EtatProspectComponent implements OnInit {

    @Input() prospect!: any;

    constructor(private etatProspectService: EtatProspectService, private dialog: MatDialog) {
    }

    suiviStatutProspect = this.etatProspectService.suiviStatutProspect;

    ngOnInit(): void {
        this.getStatutProspect()
    }

    openEditStatut() {
        this.dialog.open(EditEtatProspectComponent, {
            data: this.prospect,
            maxHeight: '95vh',
            minWidth: '450px'
        })
    }

    getStatutProspect() {
        this.etatProspectService.getStatutProspect(this.prospect.id)
    }
}
