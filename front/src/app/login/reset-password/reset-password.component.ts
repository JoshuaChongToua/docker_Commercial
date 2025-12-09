import {Component, OnInit, WritableSignal} from '@angular/core';
import {ActivatedRoute, Params, RouterLink} from "@angular/router";
import {Observable} from "rxjs";
import {FormGroup, FormsModule, ReactiveFormsModule} from "@angular/forms";
import {MatFormField, MatLabel, MatSuffix} from "@angular/material/form-field";
import {MatIcon} from "@angular/material/icon";
import {MatInput} from "@angular/material/input";
import {AsyncPipe, NgClass} from "@angular/common";
import {ThemeService} from "../../shared/services/theme-service/theme.service";
import {ResetPasswordService} from "./services/reset-password.service";

@Component({
    selector: 'app-reset-password',
    standalone: true,
    imports: [
        FormsModule,
        MatFormField,
        MatIcon,
        MatInput,
        MatLabel,
        MatSuffix,
        ReactiveFormsModule,
        NgClass,
        AsyncPipe,
        RouterLink
    ],
    templateUrl: './reset-password.component.html',
    styleUrl: './reset-password.component.sass'
})
export class ResetPasswordComponent implements OnInit {

    token: string = "";
    tokenActivateAccount: string = "";

    hide = true
    isDarkMode = this.themeService.isDarkMode;

    constructor(private route: ActivatedRoute, private resetPasswordService: ResetPasswordService, private themeService: ThemeService) {
    }

    loadingResetPassword: WritableSignal<boolean> = this.resetPasswordService.loadingResetPassword
    resetPasswordForm: FormGroup = this.resetPasswordService.resetPasswordForm
    $showPasswordErrors: Observable<boolean> = this.resetPasswordService.$showPasswordErrors


    ngOnInit(): void {
        // Récupération du token de changement de mdp
        this.route.params.subscribe({
            next: (v: Params) => {
                this.token = v['token'];
                this.tokenActivateAccount = v['activateAccount'];
            }
        });
    }

    submitResetPassword(): void {
        console.log(this.resetPasswordForm.value)
        this.resetPasswordService.onSubmitResetPassword(this.token)
    }

    switchMode() {
        this.themeService.switchTheme()
    }
}
