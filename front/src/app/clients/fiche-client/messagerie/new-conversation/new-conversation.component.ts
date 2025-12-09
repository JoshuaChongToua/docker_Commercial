import {Component, EventEmitter, Inject, OnInit, Output, ViewEncapsulation, WritableSignal} from '@angular/core';
import {FormGroup, ReactiveFormsModule} from "@angular/forms";
import {Observable} from "rxjs";
import {MessagerieService} from "../services/messagerie.service";
import {MAT_DIALOG_DATA, MatDialog} from "@angular/material/dialog";
import {Service} from "../../../../shared/interfaces/service.interface";
import {AsyncPipe, NgClass} from "@angular/common";
import {MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {MatOption, MatSelect} from "@angular/material/select";
import { LoaderLogoComponent } from '../../../../shared/components/loader-logo/loader-logo.component';
import { ToolsService } from '../../../../shared/services/tools/tools.service';

@Component({
    selector: 'app-new-conversation',
    standalone: true,
    imports: [
        ReactiveFormsModule,
        AsyncPipe,
        MatFormField,
        MatLabel,
        NgClass,
        MatInput,
        LoaderLogoComponent,
        MatSelect,
        MatOption
    ],
    templateUrl: './new-conversation.component.html',
    styleUrl: './new-conversation.component.sass',
    encapsulation: ViewEncapsulation.None
})
export class NewConversationComponent implements OnInit {

    constructor(private messagerieService: MessagerieService, private dialog: MatDialog, private toolsService: ToolsService, @Inject(MAT_DIALOG_DATA) public data: any) {
    }

    tableauDesFichiers: File[] = []
    dropZoneHovered: boolean = false;
    // errorHandler = this.messagerieService.errorHandler$
    // successHandler = this.messagerieService.successHandler$

    newConversationForm: FormGroup = this.messagerieService.newConversationForm

    listeServices$: Observable<Service[]> = this.messagerieService.listeDesServices$
    listeDesServicesLoading: WritableSignal<boolean> = this.messagerieService.listeDesServicesLoading

    @Output() newConversationSent = new EventEmitter<boolean>(true)

    pieceJointe!: Blob

    /**
     * Méthode appelée lors de l'initialisation du composant Angular.
     * Sert à effectuer des actions nécessaires à la configuration initiale,
     * telles que la récupération de données ou la configuration des services.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    ngOnInit(): void {
        // Récupère la liste des services
        this.messagerieService.getListeDesServices()

    }

    /**
     * Gèrele changement de fichier(s)
     *
     * @param e - Evenement de changement de selection de fichier(s)
     */
    handleFileInputChange(e: Event): void {

        const input = e.target as HTMLInputElement;

        const files = input.files;
        this.handleFiles(files);

        // console.log(files)
    }

    /**
     * Gére l'annulation de dépot de fichier(s)
     *
     * @param e - Evenement d'annulation de dépot de fichier(s)
     */
    dragLeaveHandler(e: DragEvent) {
        this.dropZoneHovered = false
        e.preventDefault();
        e.stopPropagation();
    }

    /**
     * Gère la détection de dépot de fichier(s)
     *
     * @param e - Evenement de détection de dépot de fichier(s)
     */
    dragOverHandler(e: DragEvent) {
        this.dropZoneHovered = true
        e.preventDefault()
        e.stopPropagation()
    }

    /**
     * Gère le dépot de fichier(s)
     *
     * @param e - Evenement de dépot de fichier(s)
     */
    dropHandler(e: DragEvent) {
        this.dropZoneHovered = false
        e.preventDefault()
        e.stopPropagation()
        // console.log(e.dataTransfer!.files)

        const files = e.dataTransfer!.files;
        this.handleFiles(files);
    }

    /**
     * Gère la séletion de fichier(s)
     *
     * @param files - Liste des fichiers
     */
    handleFiles(files: FileList | null) {
        // console.log(files)
        if (files) {
            for (let i = 0; i < files.length; i++) {
                const file = files.item(i);
                if (file && file.size < 5200000) {
                    if (this.tableauDesFichiers.length < 5) {
                        this.tableauDesFichiers.push(file)

                    } else {

                        this.toolsService.openSnackBar('error', 'Limite de 5 fichiers')

                    }
                } else {
                    this.toolsService.openSnackBar('error', 'Limite de 5Mo par fichier')

                }
            }
        }
    }

    addPieceJointe(event: any) {

        this.pieceJointe = event.target.files[0]
    }

    /**
     * Retire le fichier à l'index i du tableau
     *
     * @param i - Index du fichier à retirer
     */
    removeFile(i: number) {
        this.tableauDesFichiers.splice(i, 1)
    }

    // Création d'une conversation avec un message
    createNewConversation() {
        const formData = new FormData();

        if (this.tableauDesFichiers.length > 0) {
            this.tableauDesFichiers.map((file: Blob, i) => {
                formData.append('files-' + i, file)
            })
        }

        formData.append('form', JSON.stringify(this.newConversationForm.value))
        this.messagerieService.createNewConversation(formData, this.data.client.etude.id)
        this.closeModal()
    }

    // Ferme la fenêtre de nouvelle conversation
    closeModal() {
        this.newConversationForm.reset()
        this.dialog.closeAll()
    }
}
