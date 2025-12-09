import {Component, Input, OnInit, signal, WritableSignal} from '@angular/core';
import {
    HistoriqueCreditsAjoutesService
} from "../../gestion/historique-credits-ajoutes/services/historique-credits-ajoutes.service";
import {map} from "rxjs";
import {DatePipe} from "@angular/common";
import {UnslugPipe} from "../../../../shared/custom_pipes/unslug/unslug.pipe";
import {OffrirCreditsComponent} from "../../gestion/offrir-credits/offrir-credits.component";
import {MatDialog} from "@angular/material/dialog";
import {FicheClientService} from "../../services/fiche-client.service";


@Component({
    selector: 'app-offrir-credits-widget',
    standalone: true,
    imports: [
        DatePipe,
        UnslugPipe
    ],
    templateUrl: './offrir-credits-widget.component.html',
    styleUrl: './offrir-credits-widget.component.sass'
})
export class OffrirCreditsWidgetComponent implements OnInit {

    @Input() client !: any

    constructor(private historiqueCreditsAjoutesService: HistoriqueCreditsAjoutesService, private dialog: MatDialog, private ficheClientService: FicheClientService) {
    }

    historiqueCreditsOfferts = this.historiqueCreditsAjoutesService.historiqueCreditsAjoutes$

    listeCreditsOfferts: WritableSignal<any[]> = signal([])

    ngOnInit() {
        this.initData()
    }

    initData() {
        this.historiqueCreditsAjoutesService.getHistoriqueCreditsAjoutes(this.client.etude.id)
        this.historiqueCreditsOfferts.pipe(
            map((values: any) => {
                const newValues: any[] = [];
                for (const v of values) {
                    if (newValues.length >= 3) {
                        break;
                    }
                    newValues.push(v);
                }
                this.listeCreditsOfferts.set(newValues)
            })).subscribe();
    }

    openPopUp() {
        this.dialog.open(OffrirCreditsComponent, {
            data: {
                client: this.client,
            },
            width: '450px',
            maxHeight: '95vh',
            panelClass: 'offrir-credits-widget-pop-up',
        })
    }

    goToOffrirCredits() {
        this.ficheClientService.switchOngletToDisplay('gestion', 'offrir-credits')
    }
}
