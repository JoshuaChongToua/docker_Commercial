import {Component, effect, OnInit} from '@angular/core';
import {DatePipe, NgClass} from "@angular/common";
import {EtatProspectService} from "../etat-prospect/services/etat-prospect.service";

@Component({
    selector: 'app-histo-etat-prospect',
    standalone: true,
    imports: [
        DatePipe,
        NgClass
    ],
    templateUrl: './histo-etat-prospect.component.html',
    styleUrl: './histo-etat-prospect.component.sass'
})
export class HistoEtatProspectComponent implements OnInit {

    constructor(private etatProspectService: EtatProspectService) {
    }

    suiviStatutProspect = this.etatProspectService.suiviStatutProspect;


    ngOnInit(): void {
    }

}
