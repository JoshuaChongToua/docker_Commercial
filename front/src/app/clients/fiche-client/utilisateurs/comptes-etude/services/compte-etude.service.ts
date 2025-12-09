import {Injectable, signal, WritableSignal} from '@angular/core';
import {BehaviorSubject} from "rxjs";
import {UserNot} from "../../../../../shared/interfaces/userNot.interface";
import {environment} from "../../../../../../environment/environment";
import {HttpClient} from "@angular/common/http";

@Injectable({
    providedIn: 'root'
})
export class CompteEtudeService {

    constructor(private http: HttpClient) {
    }

    private _listeUtilisateursEtude$ = new BehaviorSubject<UserNot[]>([]);

    get listeUtilsateursEtude$() {
        return this._listeUtilisateursEtude$.asObservable()
    }

    loaderSendingLink: WritableSignal<{ id: any, etat: boolean }> = signal({id: null, etat: false})
    successSentLink: WritableSignal<{ id: any, etat: boolean }> = signal({id: null, etat: false})

    /**
     * Récupère la liste des utilisateurs associés à une étude spécifique et met à jour un observable avec les données reçues.
     *
     * @param {number} idEtude - L'identifiant de l'étude pour laquelle les utilisateurs doivent être récupérés.
     * @return {void} Cette méthode ne retourne rien directement. La liste des utilisateurs est mise à jour dans un subject observable.
     */
    getListeUtilisateurEtude(idEtude: number): void {
        this.http.get<UserNot[]>(environment.apiNotURL + '/commercial/get-liste-users/' + idEtude).subscribe({
            next: (res) => {
                this._listeUtilisateursEtude$.next(res)
            },
            error: (err: Error) => {
                console.log(err.message)
            }
        })
    }

    /**
     * Bloque ou débloque un utilisateur selon son identifiant et la plateforme spécifiée.
     *
     * @param {number} compteId - Identifiant unique du compte utilisateur à bloquer ou débloquer.
     * @param {string} plateforme - Nom de la plateforme cible (par exemple 'NOT', 'EP', 'NR').
     * @return {Observable<UserNot> | void} Renvoie une observable contenant les informations de l'utilisateur pour 'NOT',
     *         ou void pour les autres plateformes ou en cas de plateforme non reconnue.
     */
    bloquerDebloquerUtilisateur(compteId: number, plateforme: string) {
        switch (plateforme) {
            case 'NOT':
                return this.http.get<UserNot>(environment.apiNotURL + '/commercial/bloquer-debloquer-utilisateur/' + compteId)
            case 'EP':
                return
            case 'NR':
                return
            default:
                return
        }
    }


    /**
     * Envoie un lien pour la réinitialisation du mot de passe à un utilisateur spécifié.
     *
     * @param {number} userId - L'identifiant de l'utilisateur auquel le lien de réinitialisation du mot de passe sera envoyé.
     * @return {void} - Ne retourne rien.
     */
    sendLienreinitialisionPasswordUser(userId: number) {

        this.loaderSendingLink.set({id: userId, etat: true})
        this.http.get(environment.apiNotURL + '/commercial/send-lien-reinitialisation-password/' + userId).subscribe({
            next: (res) => {
                this.loaderSendingLink.set({id: userId, etat: false})
                if (res) {
                    this.successSentLink.set({id: userId, etat: true})
                    setTimeout(() => {
                        this.successSentLink.set({id: userId, etat: false})
                    }, 3000)
                }
            },
            error: (err: Error) => {
                this.loaderSendingLink.set({id: userId, etat: false})
                console.log(err.message)
            }
        })
    }
}
