import {Injectable} from '@angular/core';
import {EtudeNot} from "../../interfaces/etudeNot.interface";
import {UserNot} from "../../interfaces/userNot.interface";
import { BehaviorSubject } from 'rxjs';
import { MatSnackBar } from '@angular/material/snack-bar';

@Injectable({
  providedIn: 'root'
})
export class ToolsService {

  constructor(private _snackBar: MatSnackBar) { }

    /**
     * Récupère les utilisateurs responsables d'une étude ayant le rôle 'ROLE_SUPER_ADMIN'.
     *
     * @param {EtudeNot} etude - L'étude contenant les utilisateurs et leurs rôles.
     * @return {Array<UserNot>} Une liste des utilisateurs ayant le rôle 'ROLE_SUPER_ADMIN' dans l'étude donnée.
     */
    getResponsableEtude(etude : EtudeNot){
        return etude.users.filter((user: UserNot) => user.roles.includes('ROLE_SUPER_ADMIN'));
    }


    /**
     * Subject représentant l'état de téléchargement pour différents identifiants.
     *
     * Cette variable est un BehaviorSubject qui émet un objet contenant des paires
     * clé-valeur où la clé est un identifiant (number) et la valeur est un booléen
     * indiquant si le téléchargement est en cours ou non.
     *
     * Utilisé pour suivre et mettre à jour l'état des téléchargements associés
     * à des identifiants spécifiques en temps réel.
     *
     * Type : BehaviorSubject<{ [key: number]: boolean }>
     */


    _isDownload$ = new BehaviorSubject<{ [key: number]: boolean }>({});
    /**
     * Retourne un observable représentant l'état actuel de téléchargement.
     *
     * @return {Observable<boolean>} Un observable émettant un booléen indiquant si un téléchargement est en cours.
     */
    get isDownload$() {
        return this._isDownload$.asObservable()
    }

    /**
     * Met à jour l'état de téléchargement d'un document spécifique.
     *
     * @param docId - L'identifiant du document dont l'état de téléchargement doit être mis à jour.
     * @param state - L'état de téléchargement à définir pour le document (true pour téléchargé, false pour non téléchargé).
     */
    setDownloadState(docId: number, state: boolean) {
        const currentDownloadState = this._isDownload$.value;
        currentDownloadState[docId] = state;
        this._isDownload$.next(currentDownloadState);

    }

     /**
     * Affiche un message à l'utilisateur
     *
     * @param msg - Message affiché
     * @param type - Type de message (success ou error)
     */
    //  openSnackBar(msg: string, type:string) {
    //     this._snackBar.open(msg, 'fermer', {
    //         horizontalPosition: 'center',
    //         verticalPosition: 'top',
    //         duration: 6000,
    //         panelClass: !type ? 'error' : 'success'
    //     });
    // }
     openSnackBar(context: 'success' | 'error' | 'info', message: string) {
        this._snackBar.open(message, 'fermer', {
            duration: 3000,
            verticalPosition: 'top',
            panelClass: context
        })
    }
}
