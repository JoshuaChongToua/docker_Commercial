import {Injectable, signal, WritableSignal} from '@angular/core';
import {FormBuilder, FormGroup, Validators} from "@angular/forms";
import {confirmEqualValidators} from "../../shared/validators/confirmEqualValidator";
import {HttpClient, HttpErrorResponse} from "@angular/common/http";
import {environment} from "../../../environment/environment";
import {BehaviorSubject, map, Observable} from "rxjs";
import {UserCommercial} from "../../shared/interfaces/userCommercial.interface";
import {ToolsService} from "../../shared/services/tools/tools.service";

@Injectable({
    providedIn: 'root'
})
export class ProfilService {


    constructor(private http: HttpClient, private fb: FormBuilder, private toolsService: ToolsService) {
    }

    _userWithSecteur$: BehaviorSubject<UserCommercial | null> = new BehaviorSubject<UserCommercial | null>(null);

    loadingSendingNewPassword: WritableSignal<boolean> = signal(false)

    get userWithSecteur$() {
        return this._userWithSecteur$.asObservable();
    }

    newPasswordForm: FormGroup = this.fb.group({
            current_password: [null, Validators.required],
            new_password: [null, Validators.required],
            confirm_new_password: [null, Validators.required]
        },
        {
            validators: [confirmEqualValidators('new_password', 'confirm_new_password')],
            updateOn: 'blur'
        })

    showFormError$: Observable<boolean> = this.newPasswordForm.statusChanges.pipe(
        map(status => status === 'INVALID'
            && this.newPasswordForm.get('new_password')?.value
            && this.newPasswordForm.get('confirm_new_password')?.value
            && this.newPasswordForm.hasError('confirmEqual')
        )
    );

    getSecteurConnectedUser() {
        this.http.get(environment.apiURL + '/api/getSecteurConnectedUser').subscribe({
            next: (v: any) => {
                this._userWithSecteur$.next(v);
            },
            error: (e: HttpErrorResponse) => {
                console.log(e);
            }
        })
    }

    majPasswordUtilisateur() {
        this.loadingSendingNewPassword.set(true)
        this.http.post(environment.apiURL + '/api/majPasswordUtilisateur', this.newPasswordForm.value).subscribe({
            next: (v: any) => {
                this.loadingSendingNewPassword.set(false)
                this.toolsService.openSnackBar('success', 'Modification du mot de passe effectuée');
            },
            error: (e: HttpErrorResponse) => {
                this.loadingSendingNewPassword.set(false)
                console.log(e.message);
            }
        })
    }
}
