import {Component, Input, OnInit} from '@angular/core';
import {DatePipe} from "@angular/common";

@Component({
    selector: 'app-credits-abonnement',
    standalone: true,
    imports: [
        DatePipe
    ],
    templateUrl: './credits-abonnement.component.html',
    styleUrl: './credits-abonnement.component.sass'
})
export class CreditsAbonnementComponent implements OnInit {
    @Input() client !: any
    @Input() pourcentageConsommationAbo!: number;
    @Input() positionnementBarreAbo!: number;
    @Input() consommation!: number;
    @Input() creditsAbonnement!: number;
    @Input() baseAboNbCredits!: number;

    ngOnInit() {
        console.log(this.client)
    }
}
