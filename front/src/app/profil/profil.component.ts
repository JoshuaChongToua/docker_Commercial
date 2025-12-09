import {Component, OnInit, WritableSignal} from '@angular/core';
import {MapDepartementsComponent} from "../admin/secteurs-commerciaux/map-departements/map-departements.component";
import {MatError, MatFormField, MatLabel, MatSuffix} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {LoginService} from "../login/services/login-service.service";
import {AsyncPipe} from "@angular/common";
import {InitialesPipe} from "../shared/custom_pipes/initiales/initiales.pipe";
import {FormGroup, FormsModule, ReactiveFormsModule} from "@angular/forms";
import {MatIcon} from "@angular/material/icon";
import {ProfilService} from "./services/profil.service";
import {async, Observable} from "rxjs";
import {LoaderLogoComponent} from "../shared/components/loader-logo/loader-logo.component";

@Component({
    selector: 'app-profil',
    standalone: true,
    imports: [
        MapDepartementsComponent,
        MatFormField,
        MatLabel,
        MatInput,
        AsyncPipe,
        InitialesPipe,
        FormsModule,
        MatIcon,
        MatSuffix,
        ReactiveFormsModule,
        MatError,
        LoaderLogoComponent
    ],
    templateUrl: './profil.component.html',
    styleUrl: './profil.component.sass'
})
export class ProfilComponent implements OnInit {

    constructor(private profilService: ProfilService, private loginService: LoginService) {
    }

    newPasswordForm: FormGroup = this.profilService.newPasswordForm

    userConnected = this.loginService.userConnected$
    userWithSecteurs = this.profilService.userWithSecteur$
    hide1: boolean = true
    hide2: boolean = true
    hide3: boolean = true

    nomDepartementSelected!: string | null
    numeroDepartementSelected!: string | null
    showFormError$: Observable<boolean> = this.profilService.showFormError$;
    loadingSendingNewPassword: WritableSignal<boolean> = this.profilService.loadingSendingNewPassword

    ngOnInit() {
        this.profilService.getSecteurConnectedUser()
    }


    openInfosDepartement(e: Event) {
        const target = e.target as HTMLElement
        const numDepartementClicked = target.getAttribute('data-numerodepartement')
        document.querySelector('.selected-departement')?.classList.remove('selected-departement');
        target.classList.add('selected-departement')
        this.nomDepartementSelected = target.getAttribute('data-nom')
        this.numeroDepartementSelected = numDepartementClicked
    }

    sendMajPassword() {
        console.log(this.newPasswordForm)
        this.profilService.majPasswordUtilisateur()
    }


    protected readonly async = async;
}
