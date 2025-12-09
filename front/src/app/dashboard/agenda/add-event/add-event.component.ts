import {Component} from '@angular/core';
import {MatFormField} from "@angular/material/form-field";

@Component({
    selector: 'app-add-event',
    standalone: true,
    imports: [
        MatFormField
    ],
    templateUrl: './add-event.component.html',
    styleUrl: './add-event.component.sass'
})
export class AddEventComponent {

}
