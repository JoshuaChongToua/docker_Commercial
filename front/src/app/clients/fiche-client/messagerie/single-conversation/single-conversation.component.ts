import {Component, EventEmitter, Input, OnInit, Output, ViewEncapsulation, WritableSignal} from '@angular/core';
import {Conversation} from "../../../../shared/interfaces/conversation.interface";
import {DatePipe, NgClass} from "@angular/common";
import {FormControl, ReactiveFormsModule} from "@angular/forms";
import {environment} from "../../../../../environment/environment";
import {HttpClient} from "@angular/common/http";
import {MessagerieService} from "../services/messagerie.service";
import {Observable, take} from "rxjs";
import {LoginService} from "../../../../login/services/login-service.service";
import {ToolsService} from '../../../../shared/services/tools/tools.service';
import {Router} from '@angular/router';
import {
    HistoriqueRecherchesService
} from '../../../../top-bar/historiques-fiches/services/historique-recherches.service';
import {RechercheRapideClientService} from '../../../recherche-rapide/services/recherche-rapide-client.service';
import {FicheClientService} from '../../services/fiche-client.service';

@Component({
    selector: 'app-single-conversation',
    standalone: true,
    imports: [
        DatePipe,
        ReactiveFormsModule,
        NgClass
    ],
    templateUrl: './single-conversation.component.html',
    styleUrl: './single-conversation.component.sass',
    encapsulation: ViewEncapsulation.None,
})
export class SingleConversationComponent implements OnInit {

    constructor(private http: HttpClient, private toolsService: ToolsService, private messagerieService: MessagerieService, private loginService: LoginService, private rechercheRapideService: RechercheRapideClientService,
                private ficheClientService: FicheClientService,
                private historiqueRecherchesService: HistoriqueRecherchesService,
                private router: Router,) {
    }

    @Output() siwtchToAllView = new EventEmitter<boolean>();
    @Input() singleConversation!: WritableSignal<Conversation | null>;
    @Input() client!: any;
    @Input() edited!: WritableSignal<number>


    pieceJointe!: Blob
    newMessageCtrl: FormControl = new FormControl('');
    allFiles: any[] = []
    isLoadingPieceJointe: { [key: number]: boolean } = {};
    historiqueResultatRecherche = this.historiqueRecherchesService._historiqueResultatsRecherches$
    _selectedFiche$ = this.historiqueRecherchesService._selectedFiche$
    selectionnedConv: WritableSignal<Conversation | null> = this.messagerieService.selectionnedConv

    /**
     * Méthode appelée automatiquement après l'initialisation du composant Angular.
     * Elle effectue des actions qui doivent être exécutées au démarrage du composant.
     *
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    ngOnInit() {

    }


    /**
     * Change la vue actuelle pour revenir à toutes les conversations.
     *
     * @return {void} Aucun retour. La méthode émet un événement pour signaler le basculement vers la vue des conversations.
     */
    goBackToAllConv() {
        this.siwtchToAllView.emit(true);
        this.selectionnedConv.set(null)
    }

    /**
     * Télécharge une pièce jointe à partir des informations fournies.
     *
     * @param {number} message_id - L'identifiant unique du message associé à la pièce jointe.
     * @param {number} conversation_id - L'identifiant unique de la conversation contenant le message.
     * @param {number} filename_id - L'identifiant du nom de fichier de la pièce jointe.
     * @param {string} filePath - Le chemin complet ou partiel du fichier pour déterminer l'extension.
     * @return {void} - Cette méthode ne retourne pas de valeur.
     */
    downloadPJ(message_id: number, conversation_id: number, filename_id: number, filePath: string) {
        this.isLoadingPieceJointe[message_id] = true;
        const file_extension = filePath.match(/\.[0-9a-z]+$/i)?.[0] || '';
        let commercial_id = this.loginService._userConnected$.getValue()?.id
        if (!commercial_id) {
            this.loginService.userConnected$.subscribe({
                next: (user) => {
                    commercial_id = user!.id
                }
            })
        }
        if (commercial_id) {
            this.http.post(environment.apiNotURL + '/commercial/download-file', {
                conversation_id,
                message_id,
                filename_id,
                file_extension,
                commercial_id
            }, {responseType: 'blob'})
                .subscribe({
                    next: (res: Blob) => {
                        const fileUrl = window.URL.createObjectURL(res);

                        const link = document.createElement('a');
                        link.href = fileUrl;
                        link.download = String(filename_id + file_extension);
                        link.click();
                        window.URL.revokeObjectURL(fileUrl);
                        link.remove();
                        this.isLoadingPieceJointe[message_id] = false;
                    },
                    error: (err: Error) => {
                        console.log(err.message);
                        this.isLoadingPieceJointe[message_id] = false;
                    }
                });
        }
    }

    /**
     * Ajoute une pièce jointe à partir de l'événement fourni.
     *
     * @param {Event} $event - L'événement contenant les données de la pièce jointe.
     * @return {void} Ne retourne pas de valeur.
     */
    addPieceJointe($event: Event) {
        console.log($event)
    }

    /**
     * Gère l'ajout de fichiers à une liste existante en respectant les limites de taille et de quantité.
     *
     * @param {FileList|null} files Une liste de fichiers à traiter ou null. Chaque fichier est vérifié pour s'assurer qu'il est inférieur à 5 Mo et que la liste résultante ne contient pas plus de 5 fichiers.
     * @return {void} Ne retourne aucune valeur. Ce traitement modifie directement la liste des fichiers existante si les fichiers sont admissibles.
     */
    handleFiles(files: FileList | null) {
        if (files) {
            for (let i = 0; i < files.length; i++) {
                const file = files.item(i);
                if (file && file.size < 5200000) {
                    if (this.allFiles.length < 5) {
                        if (file.name.startsWith("../") ||
                            file.name.startsWith("./") ||
                            file.name.includes("../") ||
                            file.name.includes("./") ||
                            file.name.includes(":") ||
                            file.name.includes("//")
                        ) {
                            this.toolsService.openSnackBar('error', 'Nom de fichier invalide')
                        } else {
                            this.allFiles.push(file)
                        }
                    } else {
                        console.log('limite de fichier de 5')
                    }
                }
            }
        }
    }

    /**
     * Gère l'événement de changement d'entrée de fichier. Cette méthode récupère les fichiers sélectionnés
     * à partir de l'entrée, puis les transmet à une méthode pour traitement.
     *
     * @param {Event} e - L'événement déclenché par un changement dans l'entrée de fichier.
     * @return {void} Ne retourne rien.
     */
    handleFileInputChange(e: any) {
        const input = e.target as HTMLInputElement;
        const files = input.files;
        this.handleFiles(files);
    }

    /**
     * Envoie un nouveau message dans une conversation spécifique avec possibilité d'ajouter des fichiers joints.
     *
     * @param {number} conversationId - L'identifiant unique de la conversation cible dans laquelle le message sera envoyé.
     * @return {void} - Ne retourne aucune valeur.
     */
    sendNewMessage(conversationId: number) {
        // Vérifie que le message n'est pas vide
        if (this.newMessageCtrl.value.trim().length === 0 && !this.pieceJointe) {
            this.toolsService.openSnackBar('error', 'Vous ne pouvez pas envoyer de messages vides')

        } else { // Sinon envoi le message dans la conversation
            const formData = new FormData();

            if (this.allFiles.length > 0) {
                this.allFiles.map((file: Blob, i) => {
                    formData.append('files-' + i, file)
                })
            }
            formData.append('conversation_id', conversationId.toString())
            formData.append('contenu', this.newMessageCtrl.value)
            formData.append('commercialId', this.getCommercialId())

            this.messagerieService.sendNewMessage(formData, conversationId, this.singleConversation()!.user.etude.id)
            this.resetMessageCtrl()
        }
    }

    /**
     * Récupère l'identifiant commercial de l'utilisateur connecté.
     *
     * @return {string} L'identifiant commercial de l'utilisateur connecté sous forme de chaîne de caractères.
     */
    getCommercialId() {
        let commercialId = ''
        this.loginService.userConnected$
            .pipe(take(1))
            .subscribe((e) => {
                commercialId = e!.id.toString()
            })
        return commercialId;
    }

    /**
     * Supprime un fichier de la liste en fonction de l'indice spécifié.
     *
     * @param {number} i - L'indice du fichier à supprimer dans le tableau allFiles.
     * @return {void} - Aucune valeur n'est retournée.
     */
    removeFile(i: number) {
        this.allFiles.splice(i, 1)
    }

    /**
     * Réinitialise les contrôles du message et les fichiers associés.
     *
     * Cette méthode remet à zéro les champs de formulaire et vide la liste des fichiers sélectionnés.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    resetMessageCtrl() {
        this.newMessageCtrl.patchValue('')
        this.allFiles = []
    }


    getClientNOT() {

        this.http.get(environment.apiNotURL + '/commercial/recherche-etude-by-id/' + this.singleConversation()!.user.etude.id).subscribe({
            next: (value: any) => {
                const doublon = this.checkDoublonRechercheNru(value)
                if (doublon !== -1) {
                    this._selectedFiche$.next(this.historiqueResultatRecherche.getValue()[doublon])

                } else {
                    this.historiqueResultatRecherche.next(this.historiqueResultatRecherche.getValue().concat(value))
                    this._selectedFiche$.next(this.historiqueResultatRecherche.getValue()[this.historiqueResultatRecherche.getValue().length - 1])
                }
                this.ficheClientService.switchOngletToDisplay('client')
                this.rechercheRapideService.setView('containerFiche')
                this.router.navigate(['clients/recherche-rapide'])
                this.rechercheRapideService.setView('containerFiche')
            },
            error: (error: Error) => {
                console.log(error.message)
            }
        });
    }

    checkDoublonRechercheNru(valueToCompare: any) {
        const tableauHistorique = this.historiqueResultatRecherche.getValue()
        let doublon: number = -1;
        tableauHistorique.map((v, index) => {
            if (v.type == 'client') {
                if (v.etude.crpcen == valueToCompare.etude.crpcen) {
                    doublon = index
                }
            }

        })
        return doublon
    }
}
