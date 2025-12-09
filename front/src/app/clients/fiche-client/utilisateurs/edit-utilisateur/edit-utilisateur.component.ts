import {Component, Inject, OnInit, WritableSignal} from '@angular/core';
import {MAT_DIALOG_DATA, MatDialog, MatDialogRef} from "@angular/material/dialog";
import {UserNot} from "../../../../shared/interfaces/userNot.interface";
import {FormGroup, ReactiveFormsModule} from "@angular/forms";
import {EditUtilisateurService} from "../../utilisateurs/edit-utilisateur/services/edit-utilisateur.service";
import {MatError, MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {MatOption, MatSelect} from "@angular/material/select";
import { LoaderLogoComponent } from '../../../../shared/components/loader-logo/loader-logo.component';
import { ConfirmationDialogComponent } from '../../../../shared/components/confirmation-dialog/confirmation-dialog.component';

@Component({
    selector: 'app-edit-utilisateur',
    standalone: true,
    imports: [ReactiveFormsModule, MatFormField, MatLabel, MatInput, MatSelect, MatOption, MatError,LoaderLogoComponent],
    templateUrl: './edit-utilisateur.component.html',
    styleUrl: './edit-utilisateur.component.sass'
})
export class EditUtilisateurComponent implements OnInit {

    userToEdit !: UserNot

    constructor(@Inject(MAT_DIALOG_DATA) public data: any, private editUserService: EditUtilisateurService, private dialogRef: MatDialogRef<EditUtilisateurComponent>,private dialog: MatDialog) {
        this.userToEdit = data.utilisateur
    }

    editUtilisateurForm: FormGroup = this.editUserService.editUtilisateurForm
    sendingFormLoader: WritableSignal<boolean> = this.editUserService.sendingFormLoader


    /**
     * Méthode ngOnInit appelée automatiquement après l'initialisation du composant.
     * Cette méthode initialise le formulaire en appelant la fonction fillForm.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    ngOnInit() {
        this.fillForm()
    }

    /**
     * Remplit le formulaire d'édition d'utilisateur avec les données de l'utilisateur à modifier.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    fillForm() {

        console.log(this.userToEdit)
        this.editUtilisateurForm.get('email')?.patchValue(this.userToEdit.email)
        this.editUtilisateurForm.get('prenom')?.patchValue(this.userToEdit.prenom)
        this.editUtilisateurForm.get('nom')?.patchValue(this.userToEdit.nom)
        this.editUtilisateurForm.get('roles')?.patchValue(this.userToEdit.roles[0])
    }

    /**
     * Envoie le formulaire d'édition de l'utilisateur au service correspondant pour traiter les modifications.
     *
     * @return {void} Ne retourne pas de valeur.
     */
    sendEditUtilisateurForm() {
        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: "Modification Client",
                message: "Etes vous certain d'effectuer les modifications sur le client ?",
                btnOkText: "Valider",
                btnCancelText: "Annuler",
            }
        }).afterClosed().subscribe((confirm: boolean) => {
            if (confirm) {
                this.editUserService.sendEditUtilisateurForm(this.userToEdit.id, this.dialogRef)
            }
        })

    }

    /**
     * Ferme la fenêtre modale en cours d'ouverture.
     *
     * @return {void} Aucun résultat n'est retourné car la méthode met simplement fin au dialogue modal.
     */
    closeModal() {
        this.dialogRef.close(false)
    }
}
