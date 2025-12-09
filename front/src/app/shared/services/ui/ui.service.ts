import {Injectable, signal, WritableSignal} from '@angular/core';
import {MatSnackBar} from "@angular/material/snack-bar";

@Injectable({
    providedIn: 'root'
})
export class UiService {

    loadingBtnAction: WritableSignal<{ action: string | null, etat: boolean, target: number | null }> = signal({
        action: null,
        etat: false,
        target: null,
    })

    constructor(private snackBar: MatSnackBar) {
    }

    message(msg: string, action: string, config: any) {
        this.snackBar.open(msg, action, config);
    }


}
