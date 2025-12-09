import {Injectable, signal, WritableSignal} from '@angular/core';
import {BehaviorSubject, filter, firstValueFrom, take} from "rxjs";
import {HttpClient} from "@angular/common/http";
import {JwtHelperService} from "@auth0/angular-jwt";
import {Router} from "@angular/router";
import {environment} from "../../../environment/environment";
import {UserCommercial} from "../../shared/interfaces/userCommercial.interface";
import {ToolsService} from "../../shared/services/tools/tools.service";

@Injectable({
    providedIn: 'root'
})
export class LoginService {


    public _isLogged$ = new BehaviorSubject<boolean>(false)

    get isLogged$() {
        return this._isLogged$.asObservable()
    }

    loading: WritableSignal<boolean> = signal(false)

    public _userConnected$ = new BehaviorSubject<UserCommercial | null>(null)
    get userConnected$() {
        return this._userConnected$.asObservable()
    }

    constructor(private http: HttpClient, private jwtHelper: JwtHelperService, private router: Router,
                private toolsService: ToolsService,
    ) {
    }



    /**
     * Envoie les informations d'identification utilisateur au serveur pour authentification.
     *
     * @param {Object} credentials Un objet contenant les informations d'identification.
     *                              Il doit inclure les propriétés suivantes :
     *                              - username : le nom d'utilisateur.
     *                              - password : le mot de passe de l'utilisateur.
     * @return {void} Ne retourne rien. Effectue une requête HTTP et gère les réponses via des abonnements.
     */
    sendCredentials(credentials: { username: string, password: string }) {
        this.loading.set(true)


        const headers = {'Content-type': 'application/json'}
        const infosLog = {username: credentials.username, password: credentials.password}
        this.http.post(environment.apiURL + '/api/login_check', infosLog, {headers}).pipe(take(1)).subscribe({
            next: (data: any) => {
                this.loading.set(false)
                this._userConnected$.next(JSON.parse(data.data.user));

                sessionStorage.setItem('token-auth', data.token);
                this._isLogged$.next(true)
                // this.getConnectedUser()
                this.router.navigateByUrl('/')
            },
            error: (err: any) => {
                this.loading.set(false)
                switch (err.status) {
                    case 401:
                        this.toolsService.openSnackBar('error', 'Identifiants invalides')

                        break
                    case 403:
                        this.toolsService.openSnackBar('error', 'Vous n\'êtes pas autorisés à accéder à cette page')

                        break
                    case 500:
                        this.toolsService.openSnackBar('error', 'Une erreur serveur est survenue')

                        break
                    default:
                        this.toolsService.openSnackBar('error', 'Une erreur serveur est survenue')

                }
            }
        })
    }

    // Vérifie si le token est expiré
    isTokenExpire() {
        return this.jwtHelper.isTokenExpired(sessionStorage.getItem('token-auth'));
    }

    // Déconnecte l'utilisateur
    logout() {
        sessionStorage.removeItem('token-auth');
        sessionStorage.getItem('token_genapi') ? sessionStorage.removeItem('token_genapi') : ''
        this._isLogged$.next(false)
        this._userConnected$.next(null)
        this.router.navigateByUrl('/login')
    }

    // Vérifie si un utilisateur est connecté
    isLoggedIn() {
        return !this.isTokenExpire();
    }

    // Récupère l'utilisateur connecté
    getConnectedUser() {
        this.http.get<UserCommercial>(environment.apiURL + '/api/userConnected').subscribe({
            next: (value: UserCommercial) => {
                this._userConnected$.next(value)
            }, error: (e: Error) => {
                console.log(e.message)
            }
        })
    }



    getUserCommercialAsPromise(): Promise<UserCommercial> {
        this.getConnectedUser();
        return firstValueFrom(
            this.userConnected$.pipe(
                filter((user): user is UserCommercial => user !== null)
            )
        );
    }


}
