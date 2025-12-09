import {Injectable, signal, WritableSignal} from '@angular/core';
import {FormBuilder, FormGroup, Validators} from "@angular/forms";
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../../environment/environment";
import {MatDialogRef} from "@angular/material/dialog";
import {EditUtilisateurComponent} from "../../edit-utilisateur/edit-utilisateur.component";
import { ToolsService } from '../../../../../shared/services/tools/tools.service';

@Injectable({
    providedIn: 'root'
})
export class EditUtilisateurService {

    constructor(private fb: FormBuilder, private http: HttpClient, private toolsService: ToolsService) {
    }

    editUtilisateurForm: FormGroup = this.fb.group({
        email: [null, [Validators.required, Validators.pattern('^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,}$')]],
        prenom: [null, [Validators.required]],
        nom: [null, [Validators.required]],
        roles: [null, [Validators.required]],
    })

    /**
     * Signal réinscriptible représentant l'état de chargement d'un formulaire d'envoi.
     * Ce signal contrôle si le formulaire est en cours de traitement ou non.
     *
     * @type {WritableSignal<boolean>}
     * @default false - Indique que le formulaire n'est pas en cours de traitement par défaut.
     */
    sendingFormLoader: WritableSignal<boolean> = signal(false)

    /**
     * Envoie un formulaire pour modifier les informations d'un utilisateur spécifique.
     *
     * @param idUtilisateur Le numéro d'identification de l'utilisateur à modifier.
     * @param dialogRef Une référence au dialogue MatDialog utilisé pour fermer la boite après le succès de l'envoi.
     * @return Aucun retour de valeur explicite, mais peut fermer le dialogue avec un statut de succès en paramètre et afficher des messages de confirmation ou d'erreur via un snack bar.
     */
    sendEditUtilisateurForm(idUtilisateur: number, dialogRef: MatDialogRef<EditUtilisateurComponent>) {
        this.sendingFormLoader.set(true)
        this.http.post(environment.apiNotURL + '/commercial/edit-user/' + idUtilisateur, this.editUtilisateurForm.value).subscribe({
            next: (res) => {
                this.sendingFormLoader.set(false)
                this.toolsService.openSnackBar('success', 'Modification effectuée avec succès');
                
                this.editUtilisateurForm.reset()
                dialogRef.close(true)
            },
            error: (err: any) => {
                this.sendingFormLoader.set(false)
               this.toolsService.openSnackBar('error', err.error);

                
            }
        })
    }
}
