import {Component, OnInit, WritableSignal} from '@angular/core';
import {MatSidenavModule} from "@angular/material/sidenav";
import {MatExpansionModule} from "@angular/material/expansion";
import {RouterLink, RouterLinkActive, RouterOutlet} from "@angular/router";
import {LoginService} from "../login/services/login-service.service";
import {CommonModule} from "@angular/common";
import {TopBarComponent} from "../top-bar/top-bar.component";
import {ThemeService} from "../shared/services/theme-service/theme.service";
import {RechercheRapideClientService} from "../clients/recherche-rapide/services/recherche-rapide-client.service";
import {LoaderLogoComponent} from '../shared/components/loader-logo/loader-logo.component';
import {RechercheProspectsService} from "../prospects/recherche-prospects/services/recherche-prospects.service";

@Component({
    selector: 'app-side-nav',
    standalone: true,
    imports: [CommonModule, MatSidenavModule, MatExpansionModule, RouterOutlet, RouterLink, TopBarComponent, RouterLinkActive, LoaderLogoComponent],
    templateUrl: './side-nav.component.html',
    styleUrl: './side-nav.component.sass'
})
export class SideNavComponent implements OnInit {
    userRoles: string[] = [];

    constructor(private loginService: LoginService,
                private themeService: ThemeService,
                private rechercheRapideService: RechercheRapideClientService,
                private rechercheProspectsService: RechercheProspectsService,
    ) {
    }

    isDarkMode: WritableSignal<boolean> = this.themeService.isDarkMode;
    userConnected$ = this.loginService.userConnected$;

    fromRecherche: WritableSignal<string> = this.rechercheRapideService.fromRecherche;

    /**
     * Méthode appelée automatiquement par Angular lors de l'initialisation du composant.
     * Cette méthode initialise l'utilisateur connecté en récupérant les informations depuis le service de connexion.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    ngOnInit(): void {
        if (this.loginService._userConnected$.getValue() == null) {

            this.loginService.getConnectedUser();
        }
        this.loginService.userConnected$.subscribe(user => {
            if (user) {

                this.userRoles = user.roles;

            }
        });

    }

    /**
     * Déconnecte l'utilisateur en appelant la méthode logout du service d'authentification.
     *
     * @return {void} Aucune valeur de retour.
     */
    logOut() {
        this.loginService.logout()
    }

    navigateSwitchView(value: string) {
        this.fromRecherche.set(value);
        this.rechercheRapideService.setView('recherche')
    }

    navigateProspectSwitchView() {
        this.rechercheProspectsService.setView('recherche')
    }

    /**
     * Enregistre un message dans la console lorsqu'un lien est cliqué.
     *
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    log() {
        console.log('clicked on the link')
    }

    hasAnyRole(user: any, roles: string[]): boolean {
        return user.some((role: string) => roles.includes(role));
    }


}
