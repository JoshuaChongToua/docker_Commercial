import {Component, Inject, OnInit, WritableSignal} from '@angular/core';
import {MAT_DIALOG_DATA, MatDialog} from "@angular/material/dialog";
import {MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {FormGroup, ReactiveFormsModule} from "@angular/forms";
import {AlertesCommentairesRdvService} from "../services/alertes-commentaires-rdv.service";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";

@Component({
    selector: 'app-edit-commentaire',
    standalone: true,
    imports: [
        MatFormField,
        MatInput,
        MatLabel,
        ReactiveFormsModule,
        LoaderLogoComponent
    ],
    templateUrl: './edit-commentaire.component.html',
    styleUrl: './edit-commentaire.component.sass'
})
export class EditCommentaireComponent implements OnInit {

    context!: string

    constructor(@Inject(MAT_DIALOG_DATA) public data: any, private alerteCommentaireService: AlertesCommentairesRdvService, private dialog: MatDialog) {
    }

    ngOnInit(): void {
        this.context = this.data.contextChargement
        this.fillEditableForm()
    }

    editCommentaireForm: FormGroup = this.alerteCommentaireService.editCommentaireForm;
    loadingSendingModifCommentaire: WritableSignal<boolean> = this.alerteCommentaireService.loadingSendingModifCommentaire

    closeModal() {
        this.dialog.closeAll()
    }

    fillEditableForm() {
        this.editCommentaireForm.get('sujet')?.patchValue(this.data.commentaire.sujet)
        this.editCommentaireForm.get('commentaire')?.patchValue(this.data.commentaire.commentaire)
        this.editCommentaireForm.get('categorie')?.patchValue(this.data.commentaire.categorie)
    }

    sendModificationsCommentaire() {
        const id_commentaire = this.data.commentaire.id
        const id_client = this.data.commentaire.id_client ?? this.data.commentaire.prospect_id
        const plateforme_client = this.data.commentaire.plateforme_client
        this.alerteCommentaireService.sendModificationCommentaire(id_commentaire, id_client, plateforme_client, this.context)
    }
}
