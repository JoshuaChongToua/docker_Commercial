import { Component, signal, WritableSignal, OnInit } from '@angular/core';
import {SecteursCommerciauxComponent} from "./secteurs-commerciaux/secteurs-commerciaux.component";
import {NgClass} from "@angular/common";
import {GestionUtilisateursComponent} from "./gestion-utilisateurs/gestion-utilisateurs.component";
import { LoginService } from '../login/services/login-service.service';

@Component({
    selector: 'app-admin',
    standalone: true,
    imports: [
        SecteursCommerciauxComponent,
        NgClass,
        GestionUtilisateursComponent,
        GestionUtilisateursComponent
    ],
    templateUrl: './admin.component.html',
    styleUrl: './admin.component.sass'
})
export class AdminComponent implements OnInit {

     constructor(private loginService:LoginService){}
     userRoles: string[] = [];
    ngOnInit(): void {
        this.loginService.getConnectedUser();
        this.loginService.userConnected$.subscribe(user => {
            if (user) {
                this.userRoles = user.roles;
                console.log(this.userRoles)
            }
        });
    }
    ongletToDisplay: WritableSignal<'gestion-utilisateurs' | 'secteurs-commerciaux'> =  this.hasAnyRole(this.userRoles, ['ROLE_ADMIN']) ? signal('gestion-utilisateurs') :  signal('secteurs-commerciaux')


    switchOngletToDisplay(onglet: 'gestion-utilisateurs' | 'secteurs-commerciaux') {
        this.ongletToDisplay.set(onglet)

    }
    hasAnyRole(user: any, roles: string[]): boolean {
        return user.some((role: string) => roles.includes(role));
    }
}
