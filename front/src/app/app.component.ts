import {Component, OnInit} from '@angular/core';
import {RouterOutlet} from '@angular/router';
import {LoginService} from "./login/services/login-service.service";
import {Observable} from "rxjs";
import {CommonModule} from "@angular/common";
import {SideNavComponent} from "./side-nav/side-nav.component";
import {ThemeService} from "./shared/services/theme-service/theme.service";
import {HandleNavigationService} from "./shared/services/handle-navigation/handle-navigation.service";

@Component({
    selector: 'app-root',
    standalone: true,
    imports: [RouterOutlet, RouterOutlet, CommonModule, SideNavComponent],
    templateUrl: './app.component.html',
    styleUrl: './app.component.sass'
})
export class AppComponent implements OnInit {

    constructor(private loginService: LoginService, private themeService: ThemeService, private handleNavigation: HandleNavigationService) {
    }

    /**
     * Méthode appelée après l'initialisation du composant.
     * Vérifie si un thème a été enregistré dans le localStorage sous la clé 'commercial-theme'.
     * Si un thème enregistré est présent, il est appliqué via le service de thème.
     * Si aucun thème enregistré n'existe, le thème 'light' est défini par défaut dans le localStorage.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    ngOnInit() {

        if (localStorage.getItem('commercial-theme')) {
            this.themeService.setTheme(localStorage.getItem('commercial-theme')!)
        } else {
            localStorage.setItem('commercial-theme', 'light')
        }
        //prechauffage pour permettre un genre d'historique de Nav à l'initialisation de l'appli
        // => important pour redirection vers alertes a la fermeture fiche client si jamais en provenance initiale de alertes
        this.handleNavigation.getPreviousUrl()

    }

    /**
     * isLogged$ est une variable observable de type boolean.
     * Cette variable représente l'état actuel de connexion de l'utilisateur.
     * Elle est émise par le service de connexion (loginService) et reflète
     * si un utilisateur est actuellement authentifié ou non.
     */
    isLogged$: Observable<boolean> = this.loginService.isLogged$
}
