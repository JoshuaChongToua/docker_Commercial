import {Component, Input} from '@angular/core';
import {FacturesErpComponent} from "./factures-erp/factures-erp.component";
import {FacturesUrbaComponent} from "./factures-urba/factures-urba.component";
import {AdresseFacturationComponent} from "./adresse-facturation/adresse-facturation.component";

@Component({
    selector: 'app-factures',
    standalone: true,
    imports: [FacturesErpComponent, FacturesUrbaComponent, AdresseFacturationComponent],
    templateUrl: './factures.component.html',
    styleUrl: './factures.component.sass'
})
export class FacturesComponent {
    @Input() client!: any;
    
}
