import {Component, Input, OnInit, WritableSignal} from '@angular/core';
import {DatePipe, NgClass} from "@angular/common";
import {FicheClientService} from "../../../services/fiche-client.service";

@Component({
    selector: 'app-credits-periode-essai',
    standalone: true,
    imports: [
        DatePipe,
        NgClass
    ],
    templateUrl: './credits-periode-essai.component.html',
    styleUrl: './credits-periode-essai.component.sass'
})
export class CreditsPeriodeEssaiComponent implements OnInit {

    constructor(private ficheClientService: FicheClientService) {
    }

    @Input() client!: any;
    @Input() jourRestantsPeriodeEssaiErp!: number;
    @Input() pourcentageConsommationPack!: number;
    @Input() couleur!: string;
    @Input() consommation!: number;
    @Input() solde!: WritableSignal<number>;

    ngOnInit(): void {
    }

    switchOngletToDisplay(onglet: string) {
        this.ficheClientService.switchOngletToDisplay(onglet)
    }
}
