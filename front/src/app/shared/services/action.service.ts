import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

@Injectable({
    providedIn: 'root'
})
export class ActionService {

    constructor(private http: HttpClient) {}

    /**
     * Téléchargement d’un fichier ERP
     */
    telecharger(id: string, url: string): Observable<any> {
        return this.http.post(`${url}`,
            { cle: id },
            { responseType: 'json' }
        );
    }

    /**
     * Remboursement ERP
     */
    remboursement(id: string, url: string): Observable<any> {
        return this.http.post(`${url}/${id}`, {
            headers: { 'Content-Type': 'application/json' }
        });
    }

    /**
     * Mise à jour ERP
     */
    maj(id: string, url: string): Observable<any> {
        return this.http.post(`${url}/${id}`, {
            headers: { 'Content-Type': 'application/json' }
        });
    }

    /**
     * Annuler : (s’affiche uniquement si la demande d’urba ne fait pas partie d’un pack urba et est en état 1)
     * Annuler la demande d’urba en modifiant son état à 4 dans la table urbanisme.
     */
    annuler(id: string, url: string): Observable<any> {
        return this.http.post(`${url}/${id}`, {
            headers: { 'Content-Type': 'application/json' }
        })
    }

    /**
     * Rembourser : (s’affiche uniquement si la demande d’urba fait partie d’un pack urba ou si la demande est à l'état 3)
     * Annuler la demande d’urba en modifiant son état à 4 dans la table urbanisme + créer un avoir
     */
    rembourserUrba(id: string, url: string): Observable<any> {
        return this.http.post(`${url}/${id}`, {
            headers: { 'Content-Type': 'application/json' }
        });
    }

    /**
     * Téléchargement d’un fichier Urba
     */
    telechargerUrba(id: string, url: string): Observable<Blob> {
        return this.http.post(`${url}`,
        { cle: id }
        , {
            responseType: 'blob'
        }) as Observable<Blob>;
    }
}
