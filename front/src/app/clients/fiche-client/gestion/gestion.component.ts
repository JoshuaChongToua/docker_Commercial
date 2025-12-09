import {ChangeDetectorRef, Component, Input, OnInit} from '@angular/core';
import {FormsModule, ReactiveFormsModule} from "@angular/forms";
import {GestionService} from "./services/gestion.service";
import {
    MatDatepickerModule,
} from "@angular/material/datepicker";
import {MatNativeDateModule} from "@angular/material/core";
import {MatIconModule} from "@angular/material/icon";
import {MatDialog} from "@angular/material/dialog";
import {CreationAbonnementComponent} from "./creation-abonnement/creation-abonnement.component";
import {CreditsComponent} from "./credits/credits.component";
import {PeriodeEssaiErpComponent} from "./periode-essai-erp/periode-essai-erp.component";
import {PeriodeEssaiUrbaComponent} from "./periode-essai-urba/periode-essai-urba.component";
import {GenerationAchatPackComponent} from "./generation-achat-pack/generation-achat-pack.component";
import {OffrirCreditsComponent} from "./offrir-credits/offrir-credits.component";
import {HistoriqueCreditsAjoutesComponent} from "./historique-credits-ajoutes/historique-credits-ajoutes.component";
import {OffrePersonnaliseeComponent} from "./offre-personnalisee/offre-personnalisee.component";
import {OffreEnCoursComponent} from "./offre-en-cours/offre-en-cours.component";
import {LiaisonGenapiComponent} from './liaison-genapi/liaison-genapi.component';
import {ContratUrbanismeComponent} from "./contrat-urbanisme/contrat-urbanisme.component";


@Component({
    selector: 'app-gestion',
    standalone: true,
    imports: [
        ReactiveFormsModule,
        FormsModule,
        MatDatepickerModule,
        MatNativeDateModule,
        MatIconModule,
        CreationAbonnementComponent,
        CreditsComponent,
        PeriodeEssaiErpComponent,
        PeriodeEssaiUrbaComponent,
        GenerationAchatPackComponent,
        OffrirCreditsComponent,
        HistoriqueCreditsAjoutesComponent,
        OffrePersonnaliseeComponent,
        OffreEnCoursComponent,
        LiaisonGenapiComponent,
        ContratUrbanismeComponent
    ],
    templateUrl: './gestion.component.html',
    styleUrl: './gestion.component.sass'
})
export class GestionComponent implements OnInit {

    @Input() client!: any;
    aDejaEffectueUnAchat!: boolean;

    constructor() {

    }

    ngOnInit() {
        this.aDejaEffectueUnAchat = this.client.aDejaEffectueUnAchat;
    }

}
