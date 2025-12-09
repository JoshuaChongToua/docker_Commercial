import {Component, Input} from '@angular/core';
import {NgClass, NgStyle} from "@angular/common";

@Component({
    selector: 'app-progress-bar-circulaire',
    standalone: true,
    imports: [
        NgStyle,
        NgClass
    ],
    templateUrl: './progress-bar-circulaire.component.html',
    styleUrl: './progress-bar-circulaire.component.sass'
})
export class ProgressBarCirculaireComponent {
    @Input() incrementPourcentage!: number;

}
