import {Component, OnInit, signal, WritableSignal} from '@angular/core';
import {HistoriqueRecherchesService} from "../../top-bar/historiques-fiches/services/historique-recherches.service";
import {ClientComponent} from "./client/client.component";
import {HistoErpComponent} from "./histo-erp/histo-erp.component";
import {NgClass, NgIf} from "@angular/common";
import {FicheClientService} from "./services/fiche-client.service";
import {HistoUrbaComponent} from "./histo-urba/histo-urba.component";
import {GestionComponent} from "./gestion/gestion.component";
import {MessagerieComponent} from "./messagerie/messagerie.component";
import {ThemeService} from "../../shared/services/theme-service/theme.service";
import {ComptesEtudeComponent} from './utilisateurs/comptes-etude/comptes-etude.component';
import {map, Observable} from "rxjs";
import {HistoLogsComponent} from "./histo-logs/histo-logs.component";
import {FacturesComponent} from "./factures/factures.component";
import {LoginService} from "../../login/services/login-service.service";
import {HandleNavigationService} from "../../shared/services/handle-navigation/handle-navigation.service";
import {AlertesCommentairesRdvComponent} from "./alertes-commentaires-rdv/alertes-commentaires-rdv.component";

@Component({
    selector: 'app-fiche-client',
    standalone: true,
    imports: [
        ClientComponent,
        HistoErpComponent,
        NgClass,
        HistoUrbaComponent,
        HistoLogsComponent,
        GestionComponent,
        MessagerieComponent,
        ComptesEtudeComponent,
        NgIf,
        FacturesComponent,
        AlertesCommentairesRdvComponent,
    ],
    templateUrl: './fiche-client.component.html',
    styleUrl: './fiche-client.component.sass'
})
export class FicheClientComponent implements OnInit {


    constructor(private historiqueRecherchesService: HistoriqueRecherchesService,
                private ficheClientService: FicheClientService,
                private themeService: ThemeService,
                private loginService: LoginService,
                private handleNavService: HandleNavigationService
    ) {
    }

    userConnected$ = this.loginService.userConnected$;

    selectedFiche$: Observable<any> = this.historiqueRecherchesService.selectedFiche$;
    ongletToDisplay: WritableSignal<string> = this.ficheClientService.ongletToDisplay
    ficheToDisplay: WritableSignal<any> = signal(null)
    colorPlateforme!: '#155979' | '#cfa806' | '#3AAA35' | '#FF8300FF'
    libellePlateForme!: 'NOTA-RISQUES-URBA' | 'ERE-PRO' | 'NATURAL-RISKS'
    userRoles: string[] = [];


    switchingFiche = this.historiqueRecherchesService.switchingFiche

    /**
     * Méthode appelée automatiquement après l'initialisation du composant.
     * Elle initialise les données et paramètres nécessaires pour le composant.
     * Abonne une propriété observable pour mettre à jour les valeurs courantes.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    ngOnInit(): void {
        this.handleSelectedFiche()
        this.handleUserRoles()
    }

    ngOnDestroy(): void {
        console.log('destroy')
    }

    /**
     * Affiche l'onglet correspondant à la fiche spécifiée.
     *
     * @param {string} fiche - Le nom ou l'identifiant de la fiche à afficher dans l'onglet.
     * @return {void} - Ne retourne aucune valeur.
     */
    displayOnglet(fiche: string): void {
        this.ongletToDisplay.set(fiche)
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

    hasAnyRole(user: any, roles: string[]): boolean {
        return user.some((role: string) => roles.includes(role));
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

    handleUserRoles() {
        if (!this.loginService._userConnected$.getValue()) {
            this.loginService.getConnectedUser();
            this.loginService.userConnected$.subscribe(user => {
                if (user) {
                    this.userRoles = user.roles;
                }
            });
        } else {
            this.userRoles = this.loginService._userConnected$.getValue()!.roles;
        }
    }
}
