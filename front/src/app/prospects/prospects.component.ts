import {Component} from '@angular/core';
import {RouterLink, RouterLinkActive, RouterOutlet} from "@angular/router";
import {RechercheProspectsService} from "./recherche-prospects/services/recherche-prospects.service";

@Component({
    selector: 'app-prospects',
    standalone: true,
    imports: [
        RouterLink,
        RouterOutlet,
        RouterLinkActive
    ],
    templateUrl: './prospects.component.html',
    styleUrl: './prospects.component.sass'
})
export class ProspectsComponent {

    constructor(private rechercheProspectService: RechercheProspectsService) {
    }
    
    currentView = this.rechercheProspectService.view

}
