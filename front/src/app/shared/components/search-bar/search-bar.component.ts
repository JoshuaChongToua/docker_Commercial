import {Component, EventEmitter, Input, OnInit, Output} from '@angular/core';
import {FormControl, ReactiveFormsModule} from "@angular/forms";

@Component({
    selector: 'app-search-bar',
    standalone: true,
    imports: [
        ReactiveFormsModule
    ],
    templateUrl: './search-bar.component.html',
    styleUrl: './search-bar.component.sass'
})
export class SearchBarComponent implements OnInit {

    @Input() customCtrl!: FormControl;
    @Output() searchChange = new EventEmitter();
    searchCtrl: FormControl = new FormControl('');

    iscustom: boolean = false;

    ngOnInit(): void {
        if (this.customCtrl) {
            this.iscustom = true
        }
    }

    get activeControl() {
        return this.customCtrl ?? this.searchCtrl;
    }
    
    /**
     * Effectue une recherche en fonction de la valeur actuelle du champ de contrôle de recherche.
     * Émet un événement lorsque la recherche est exécutée.
     *
     * @return {void} Ne retourne rien, mais émet un événement avec la valeur actuelle du contrôle de recherche.
     */
    search() {
        this.searchChange.emit(this.iscustom ? this.customCtrl.value : this.searchCtrl.value);
    }
}
