import {Component, Input, OnInit, WritableSignal} from '@angular/core';
import {NgClass} from "@angular/common";

@Component({
    selector: 'app-credits-pack',
    standalone: true,
    imports: [
        NgClass
    ],
    templateUrl: './credits-pack.component.html',
    styleUrl: './credits-pack.component.sass'
})
export class CreditsPackComponent implements OnInit {
    @Input() client !: any
    @Input() solde!: WritableSignal<number>;
    @Input() pourcentageConsommationPack!: number;
    @Input() couleur!: string;
    @Input() consommation!: number;

    ngOnInit(): void {
    }

}
