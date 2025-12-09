import {HttpEvent, HttpHandlerFn, HttpInterceptorFn, HttpRequest} from "@angular/common/http";
import {Observable} from 'rxjs';
import {environment} from "../../../environment/environment";

/**
 * Intercepteur HTTP permettant d'ajouter un jeton d'authentification aux requêtes sortantes.
 *
 * Cette fonction inspecte chaque requête HTTP et, si la requête n'est pas destinée au point de connexion
 * `api/login_check`, elle y ajoute un en-tête `Authorization` contenant le jeton d'authentification
 * extrait du stockage de session. Si la requête concerne le point de connexion mentionné, elle est
 * simplement transmise sans modification.
 *
 * @variable {HttpInterceptorFn} AuthInterceptor
 * @param {HttpRequest<any>} req La requête HTTP initiale.
 * @param {HttpHandlerFn} next Le gestionnaire suivant pour transmettre la requête.
 * @returns {Observable<HttpEvent<any>>} Un observable contenant l'événement HTTP après modification éventuelle.
 */
export const AuthInterceptor: HttpInterceptorFn = (req: HttpRequest<any>, next: HttpHandlerFn): Observable<HttpEvent<any>> => {

    const token = sessionStorage.getItem('token-auth');

    if (req.url !== environment.apiURL + '/api/login_check') {
        const authReq = req.clone({
            setHeaders: {
                Authorization: `Bearer ${token}`,
            }
        });
        return next(authReq);
    } else {
        return next(req);
    }
}
