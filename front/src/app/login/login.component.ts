import {Component, OnDestroy, OnInit, WritableSignal} from '@angular/core';
import {MatFormFieldModule} from "@angular/material/form-field";
import {MatInputModule} from "@angular/material/input";
import {CommonModule} from "@angular/common";
import {LoginService} from "./services/login-service.service";
import {FormBuilder, FormGroup, ReactiveFormsModule, Validators} from "@angular/forms";
import {MatButtonModule} from "@angular/material/button";
import {MatIcon} from "@angular/material/icon";
import {ThemeService} from "../shared/services/theme-service/theme.service";

@Component({
    selector: 'app-login',
    standalone: true,
    imports: [CommonModule, MatFormFieldModule, MatInputModule, ReactiveFormsModule, MatButtonModule, MatIcon],
    templateUrl: './login.component.html',
    styleUrl: './login.component.sass'
})
export class LoginComponent implements OnInit, OnDestroy {


    loginForm: FormGroup = this.fb.group({
        username: [null, Validators.required],
        password: [null, Validators.required],
    })

    loading: WritableSignal<boolean> = this.loginService.loading
    hide: boolean = true;


    constructor(private loginService: LoginService, private fb: FormBuilder, private themeService: ThemeService) {
    }

    isDarkMode: WritableSignal<boolean> = this.themeService.isDarkMode;

    ngOnInit() {

    }

    /**
     * Envoie le formulaire de connexion avec ses données au service approprié.
     *
     * @return {void} Ne retourne rien.
     */
    sendLoginForm() {
        console.log(this.loginForm.value)
        this.loginService.sendCredentials(this.loginForm.value)
    }

    /**
     * Bascule le mode de thème de l'application en appelant la méthode appropriée du service de thème.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    switchMode() {
        this.themeService.switchTheme()
    }

    /**
     * Méthode appelée automatiquement lorsqu'un composant est détruit.
     * Utilisée pour effectuer un nettoyage nécessaire, comme arrêter des processus ou libérer des ressources.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    ngOnDestroy() {
        this.loginService.loading.set(false)
    }
}
