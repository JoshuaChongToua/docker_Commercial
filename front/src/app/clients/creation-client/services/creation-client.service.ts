import {Injectable} from '@angular/core';
import {FormControl} from "@angular/forms";

@Injectable({
    providedIn: 'root'
})
export class CreationClientService {

    constructor() {
    }


    plateformeControl: FormControl = new FormControl();


}
