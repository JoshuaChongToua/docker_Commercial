import {Component, Input} from '@angular/core';
import {FicheClientService} from "../../services/fiche-client.service";
import {DatePipe} from "@angular/common";

@Component({
    selector: 'app-etat-compte',
    standalone: true,
    imports: [
        DatePipe
    ],
    templateUrl: './etat-compte.component.html',
    styleUrl: './etat-compte.component.sass'
})
export class EtatCompteComponent {

    @Input() client !: any

    constructor(private ficheClientService: FicheClientService) {
    }

    switchOngletToDisplay(onglet: string) {
        this.ficheClientService.switchOngletToDisplay(onglet)
    }
}
