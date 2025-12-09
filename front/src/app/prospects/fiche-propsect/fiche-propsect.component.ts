import {Component, OnInit, signal, WritableSignal} from '@angular/core';
import {NgClass, NgIf} from "@angular/common";
import {map, Observable} from "rxjs";
import {HistoriqueRecherchesService} from "../../top-bar/historiques-fiches/services/historique-recherches.service";
import {FicheProspectService} from "./services/fiche-prospect.service";
import {ProspectComponent} from "./prospect/prospect.component";
import {ThemeService} from "../../shared/services/theme-service/theme.service";
import {
    AlertesCommentairesRdvComponent
} from "../../clients/fiche-client/alertes-commentaires-rdv/alertes-commentaires-rdv.component";

@Component({
    selector: 'app-fiche-propsect',
    standalone: true,
    imports: [
        NgIf,
        NgClass,
        ProspectComponent,
        AlertesCommentairesRdvComponent
    ],
    templateUrl: './fiche-propsect.component.html',
    styleUrl: './fiche-propsect.component.sass'
})
export class FichePropsectComponent implements OnInit {

    constructor(private historiqueRecherchesService: HistoriqueRecherchesService, private ficheProspectService: FicheProspectService, private themeService: ThemeService) {
    }

    ngOnInit(): void {
        this.handleSelectedFiche()
    }

    selectedFiche$: Observable<any> = this.historiqueRecherchesService.selectedFiche$;
    ongletToDisplay: WritableSignal<string> = this.ficheProspectService.ongletToDisplay
    ficheToDisplay: WritableSignal<any> = signal(null)
    switchingFiche = this.historiqueRecherchesService.switchingFiche

    libellePlateForme!: 'NOTA-RISQUES-URBA' | 'ERE-PRO' | 'NATURAL-RISKS' | 'NON-SPECIFIE'
    colorPlateforme!: '#155979' | '#cfa806' | '#3AAA35' | '#FF8300FF' | '#C8C8C8FF'

    displayOnglet(fiche: string): void {
        this.ongletToDisplay.set(fiche)
    }

    handleSelectedFiche() {
        this.selectedFiche$.pipe(
            map((e) => {
                if (e) {
                    this.ficheToDisplay.set(e)
                }
                this.initCouleurAndLibelle()
            }),
        ).subscribe()
    }

    /**
     * Initialise la couleur et le libellé associés à la plateforme affichée (ficheToDisplay.plateforme),
     * en fonction de la valeur de la plateforme et du mode sombre ou clair.
     *
     * Met à jour les propriétés internes `colorPlateforme` et `libellePlateForme`
     * en fonction des valeurs pré-définies pour chaque type de plateforme (NOT, EP, NR).
     *
     * @return {void} Aucun retour, les modifications sont appliquées aux propriétés internes.
     */
    private initCouleurAndLibelle() {
        switch (this.ficheToDisplay().plateforme) {
            case 'NOT':
                this.themeService.isDarkMode() ? this.colorPlateforme = '#cfa806' : this.colorPlateforme = '#155979'
                this.libellePlateForme = 'NOTA-RISQUES-URBA'
                break
            case 'EP':
                this.colorPlateforme = '#3AAA35'
                this.libellePlateForme = 'ERE-PRO'
                break
            case 'NR':
                this.colorPlateforme = '#FF8300FF'
                this.libellePlateForme = 'NATURAL-RISKS'
                break
        }
    }
}
