import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../environment/environment";
import {BehaviorSubject} from "rxjs";
import {FormBuilder, FormControl, Validators} from "@angular/forms";
import {Service} from "../../../../shared/interfaces/service.interface";
import {Conversation} from "../../../../shared/interfaces/conversation.interface";

@Injectable({
    providedIn: 'root'
})
export class MessagerieService {

    constructor(private http: HttpClient, private fb: FormBuilder) {
    }


    /**
     * Représente le nombre de services qui ont été chargés.
     *
     * Cette variable permet de suivre le statut de chargement des services
     * dans l'application. Elle est initialisée à 0 et est mise à jour
     * au fur et à mesure que chaque service est chargé avec succès.
     */
    private listeDesServicesLoaded: number = 0;
    /**
     * Signal représentant l'état de chargement de la liste des conversations.
     *
     * Ce signal est utilisé pour indiquer si le processus de récupération
     * ou de chargement des conversations est en cours. Sa valeur est un
     * booléen : `true` si le chargement est actif, ou `false` si aucun
     * chargement n'est en cours.
     */
    listeDesConversationsLoading: WritableSignal<boolean> = signal(false)

    /**
     * @variable _listeDesConversations$
     * @type {BehaviorSubject<Conversation[]>}
     * @description Comportement sujet (BehaviorSubject) qui contient une liste de conversations.
     *              Ce flux permet de gérer et de surveiller en temps réel les mises à jour des conversations.
     *              Initialement, cette liste est vide.
     */
    private _listeDesConversations$ = new BehaviorSubject<Conversation[]>([])
    /**
     * Retourne un observable qui émet les changements de la liste des conversations.
     *
     * @return {Observable} Un observable contenant les données de la liste des conversations.
     */
    get listeDesConversations$() {
        return this._listeDesConversations$.asObservable()
    }

    /**
     * Variable _listeDesServices$
     *
     * Cette variable est un BehaviorSubject qui contient un tableau de services (Service[]).
     * Elle est utilisée pour gérer et diffuser un état réactif de la liste des services
     * dans l'application. Étant un BehaviorSubject, elle émet sa valeur actuelle
     * à chaque nouvel abonné, et peut être mise à jour dynamiquement pour notifier
     * tous les abonnés des changements dans la liste des services.
     */
    private _listeDesServices$ = new BehaviorSubject<Service[]>([]);
    /**
     * Accède à un observable contenant la liste des services.
     *
     * @return {Observable} Un flux observable des données de la liste des services.
     */
    get listeDesServices$() {
        return this._listeDesServices$.asObservable()
    }

    /**
     * Variable contenant un BehaviorSubject qui maintient une liste globale de conversations.
     *
     * Cette variable est utilisée pour stocker et diffuser en temps réel l'état de la liste des
     * conversations dans l'application. Elle permet également de réagir aux modifications de la liste
     * grâce à son interface réactive.
     *
     * Lors de l'initialisation, le BehaviorSubject est vide (tableau de conversations vide).
     *
     * Type: BehaviorSubject<Conversation[]>
     */
    private _listeGlobaleDesConversations$ = new BehaviorSubject<Conversation[]>([]);
    /**
     * Retourne un observable permettant de s'abonner à la liste globale des conversations.
     *
     * @return {Observable} Un flux observable de la liste globale des conversations.
     */
    get listeGlobaleDesConversations$() {
        return this._listeGlobaleDesConversations$.asObservable()
    }

    selectionnedConv: WritableSignal<Conversation | null> = signal(null)

    listeDesServicesLoading: WritableSignal<boolean> = signal(false)

    serviceForm = new FormControl(null, Validators.required);

    newConversationForm = this.fb.group({
        service: this.serviceForm,
        destinataire: [null, Validators.required],
        sujet: [null, Validators.required],
        message: [null, Validators.required],
        file: null
    })

    /**
     * Récupère la liste de toutes les conversations via une requête HTTP.
     * Met à jour un observable contenant la liste des conversations globales
     * et gère l'état de chargement.
     *
     * @return {void} Cette méthode ne retourne rien directement. Elle met à jour
     * les données d'une liste observable et gère les états de chargement ou
     * d'erreur lors de la récupération des conversations.
     */
    getAllConversations() {
        // this.listeDesConversationsLoading.set(true)
        this.http.get<Conversation[]>(environment.apiNotURL + '/commercial/getAllConversations').subscribe({
            next: (v) => {
                this._listeGlobaleDesConversations$.next(v)
                this.listeDesConversationsLoading.set(false)
            },
            error: (e: Error) => {
                this.listeDesConversationsLoading.set(false)
                console.log(e.message)
            }
        })
        //TODO ajouter les requetes pour recupérer lesconversations des autres plateformes

    }

    /**
     * Récupère la liste des conversations associées à une étude spécifique à partir de son identifiant.
     *
     * @param etudeId - L'identifiant de l'étude pour laquelle récupérer les conversations.
     * @return void - Cette méthode ne retourne pas de valeur directement mais émet les données via un Subject
     *                et met à jour l'état de chargement des conversations.
     */
    getConversationEtude(etudeId: number) {
        // this.listeDesConversationsLoading.set(true)
        this.http.get(environment.apiNotURL + '/commercial/getConversations/' + etudeId).subscribe({
            next: (reponse: any) => {
                if (reponse) {
                    this.listeDesConversationsLoading.set(false)
                    this._listeDesConversations$.next(reponse)

                }
            },
            error: (err: Error) => {
                this.listeDesConversationsLoading.set(false)
                console.log(err.message)
            }
        });
    }

    /**
     * Envoie un nouveau message à une conversation spécifique et met à jour la liste des conversations associées.
     *
     * @param {FormData} formData - Données du formulaire contenant le message à envoyer.
     * @param {number} convId - Identifiant unique de la conversation à laquelle le message sera envoyé.
     * @param {number} etudeId - Identifiant de l'étude utilisé pour rafraîchir la liste des conversations.
     * @return {void} - Cette méthode ne retourne aucune valeur.
     */
    sendNewMessage(formData: FormData, convId: number, etudeId: number) {
        this.http.post(environment.apiNotURL + '/commercial/addMessage/' + convId, formData).subscribe({
            next: (response: any) => {

                if (response) {
                    this.refreshListeConversations(etudeId)
                    this.selectionnedConv.set(response)
                }
            },
            error: (err: Error) => {
                console.log(err.message);
            }
        });
    }


    /**
     * Met à jour la liste des conversations associées à une étude spécifique.
     *
     * @param {number} etudeId - L'identifiant unique de l'étude pour laquelle les conversations doivent être récupérées.
     * @return {void} Ne retourne rien.
     */
    refreshListeConversations(etudeId: number) {
        this.getConversationEtude(etudeId)
    }

    /**
     * Met à jour la liste globale des conversations en récupérant toutes les conversations disponibles.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    refreshListeGloableConversations() {
        this.getAllConversations()
    }

    /**
     * Création d'une nouvelle conversation
     *
     * @param donnees - Valeurs du form de conversation
     * @param etudeId - id de l'etude
     */
    createNewConversation(donnees: FormData, etudeId: number) {
        this.http.post(environment.apiNotURL + '/commercial/createNewConversation', donnees).subscribe({
            next: (v) => {
                this.refreshListeConversations(etudeId)
                // this._successHandler$.next({ success: true, message: 'Votre message a été envoyé avec succès' })
            },
            error: (e: Error) => {
                console.log(e.message)
                // this._errorHandler$.next({ erreur: true, message: e.message })
            }
        })
    }

    /**
     * Récupère la liste des services depuis le serveur, sauf si une requête a déjà été effectuée
     * il y a moins d'une heure, sauf si le paramètre forceReload est activé.
     *
     * @param {boolean} forceReload Indique si la liste des services doit être rechargée, même si elle a
     * déjà été chargée récemment. La valeur par défaut est false.
     * @return {void} Cette méthode ne renvoie aucune valeur mais met à jour les données internes
     * concernant la liste des services.
     */
    getListeDesServices(forceReload: boolean = false) {

        //Si la derniere requete date d'il y a moins de 1h ne pas la refaire sauf si force
        if (Date.now() - this.listeDesServicesLoaded <= 3600000 && !forceReload) {
            return
        }
        this.listeDesServicesLoading.set(true)
        this.http.get<Service[]>(environment.apiNotURL + '/commercial/getListeServices').subscribe({
            next: (v) => {
                this.listeDesServicesLoading.set(false)
                this._listeDesServices$.next(v)
                this.listeDesServicesLoaded = Date.now()

            }, error: (e: Error) => {
                this.listeDesServicesLoading.set(false)
                console.log(e.message)
            }
        })
    }


    /**
     * Marque une conversation comme lu
     *
     * @param idConversation - Id de la conversation
     * @param etudeId - Id de l'etude
     * @param context - context de la messagerie (fiche client ou messagerie gloable'
     */
    markAsRead(idConversation: number, etudeId: number, context: 'globale' | 'ficheClient') {
        return this.http.get(environment.apiNotURL + '/commercial/markConversationAsRead/' + idConversation)
    }


}
