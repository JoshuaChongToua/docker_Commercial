import {Injectable, signal, WritableSignal} from '@angular/core';
import {environment} from "../../../../environment/environment";
import {FormBuilder, FormGroup, Validators} from "@angular/forms";
import {Router} from "@angular/router";
import {ToolsService} from "../../../shared/services/tools/tools.service";
import {HttpClient, HttpErrorResponse} from "@angular/common/http";
import {confirmEqualValidators} from "../../../shared/validators/confirmEqualValidator";
import {map, Observable} from "rxjs";

@Injectable({
    providedIn: 'root'
})
export class ResetPasswordService {

    constructor(private http: HttpClient, private fb: FormBuilder, private router: Router, private toolsService: ToolsService) {
    }

    resetPasswordForm: FormGroup = this.fb.group({
            password: [null, Validators.required],
            confirmation_password: [null, Validators.required],
        },
        {
            validators: [confirmEqualValidators('password', 'confirmation_password')],
        }
    )
    loadingResetPassword: WritableSignal<boolean> = signal(false);

    $showPasswordErrors: Observable<boolean> = this.resetPasswordForm.statusChanges.pipe(
        map(status => status === 'INVALID'
            && this.resetPasswordForm.get('password')?.value
            && this.resetPasswordForm.get('confirmation_password')?.value
            && this.resetPasswordForm.hasError('confirmEqual'))
    );

    onSubmitResetPassword(token: string) {

        let credentials = {
            token: token,
            newPassword: this.resetPasswordForm.get('password')?.value,
            confirmNewPassword: this.resetPasswordForm.get('confirmation_password')?.value,
        }

        this.loadingResetPassword.set(true)
        this.http.post(environment.apiURL + '/valid-new-password', credentials).subscribe({
            next: (v: any) => {
                this.loadingResetPassword.set(false)
                this.toolsService.openSnackBar("success", ' Vous allez être redirigé vers la page de connexion.');
                setTimeout(() => {
                    this.router.navigateByUrl('/login');
                }, 1000);
            },
            error: (e: HttpErrorResponse) => {
                console.log(e)
                this.loadingResetPassword.set(false)
                this.toolsService.openSnackBar("error", e.error.message);
            }
        });
    }
}
