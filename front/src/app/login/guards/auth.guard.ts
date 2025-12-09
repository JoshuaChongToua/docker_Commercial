import {CanActivateFn, Router} from '@angular/router';
import {inject} from "@angular/core";
import {LoginService} from "../services/login-service.service";

/**
 * Vérifie si un utilisateur est connecté en fonction de l'état de son token d'authentification.
 * Si le token est expiré, l'utilisateur est redirigé vers la page de connexion et est marqué comme déconnecté.
 * Si le token est valide, l'utilisateur reste connecté.
 *
 * @return {CanActivateFn} Une fonction qui retourne un boolean indiquant si l'utilisateur est connecté ou non.
 */
export function isLogged(): CanActivateFn {
    return () => {
        const oauthService: LoginService = inject(LoginService);
        const router: Router = inject(Router);
        if (oauthService.isTokenExpire()) {

            router.navigate(['/login']);
            oauthService._isLogged$.next(false)
            return false;
        }
        oauthService._isLogged$.next(true)
        return true;
    }

}

export function hasAccess(role: string[]): CanActivateFn {
    return () => {
        var accessOK = false
        const oauthService: LoginService = inject(LoginService);
        const router: Router = inject(Router)
        oauthService.userConnected$.subscribe({
            next: (u) => {
                
                if (u !== null) {
                    if (u.roles.some((r: any) => role.includes(r))) {
                        accessOK = true
                    } else {
                        router.navigate(["/"]);
                        accessOK = false
                    }
                } else {
                    router.navigate(["/"]);
                    accessOK = false
                }
            },
            error: (e: Error) => {
                console.log(e.message)
                accessOK = false
            }
        })

        return accessOK
    }
}
