import {Component, Input} from '@angular/core';
import {CommonModule} from "@angular/common";

@Component({
    selector: 'app-loader',
    standalone: true,
    imports: [CommonModule],
    templateUrl: './loader.component.html',
    styleUrl: './loader.component.sass'
})
export class LoaderComponent {
    @Input() overlay: boolean = false
    @Input() position: 'relative' | 'absolute' = 'relative'
}
