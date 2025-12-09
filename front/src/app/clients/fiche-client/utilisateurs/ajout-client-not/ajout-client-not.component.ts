import {CompteEtudeService} from '.././comptes-etude/services/compte-etude.service';
import {Component, Inject, OnInit, signal, WritableSignal} from '@angular/core';
import {FormGroup, ReactiveFormsModule} from "@angular/forms";
import {MatFormField, MatLabel, MatError} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {MatOption} from "@angular/material/autocomplete";
import {MatSelect} from "@angular/material/select";
import {AjoutClientNotService} from "./services/ajout-client-not.service";
import {ErrorHandler} from "./../../../../shared/handlers/error.handler";
import {ViewEncapsulation} from '@angular/core';
import {LoaderLogoComponent} from "./../../../../shared/components/loader-logo/loader-logo.component";
import {MAT_DIALOG_DATA, MatDialogRef} from '@angular/material/dialog';
import {EtudeNot} from '../../../../shared/interfaces/etudeNot.interface';
import { ToolsService } from '../../../../shared/services/tools/tools.service';

@Component({
    selector: 'app-creation-client-not',
    standalone: true,
    imports: [
        ReactiveFormsModule,
        MatFormField,
        MatInput,
        MatLabel,
        MatOption,
        MatSelect,
        MatError,
        LoaderLogoComponent,
    ],
    encapsulation: ViewEncapsulation.None,
    templateUrl: './ajout-client-not.component.html',
    styleUrl: './ajout-client-not.component.sass'
})
export class AjoutClientNotComponent implements OnInit {


    etudeToSet!: EtudeNot

    constructor(@Inject(MAT_DIALOG_DATA) public data: any, private ajoutClientNotService: AjoutClientNotService, private dialogRef: MatDialogRef<AjoutClientNotComponent>, private  toolsService : ToolsService, private errorHandler: ErrorHandler, private compteEtudeService: CompteEtudeService) {
        this.etudeToSet = data.etudeToSet
    }

    createLoader: WritableSignal<boolean> = signal(false)
    creationUserForm: FormGroup = this.ajoutClientNotService.NOT_creationUtilisateurFormGroup
    etudeId !: number
    errors: any = {};


    /**
     * Méthode appelée au moment de l'initialisation du composant.
     * Cette méthode configure les abonnements pour la gestion des événements
     * et les services associés, effectue la gestion des erreurs pour les formulaires,
     * et charge les données initiales pour la liste des études.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    ngOnInit() {
        this.errorHandler.handleErrors(this.creationUserForm, this.errors)
        this.etudeId = Number(this.etudeToSet)
    }


    /**
     * Fonction qui permet de créer un utilisateur lié à une étude
     */
    sendDataToCreateUser(): void {
        this.createLoader.set(true)

        this.ajoutClientNotService.createClientNot(this.etudeId).subscribe({
            next: (result: any) => {
                this.toolsService.openSnackBar('success', 'Utilisateur créé avec succès')

                this.ajoutClientNotService.sendLienReinitialisationPassword().subscribe({
                    next: (result: any) => {
                        this.createLoader.set(false)
                        this.creationUserForm.reset()
                        this.compteEtudeService.getListeUtilisateurEtude(this.etudeId)
                        this.closeModal()

                    },
                    error: err => {
                        this.createLoader.set(false)
                        this.toolsService.openSnackBar('error', "Erreur lors de l'envoi du lien")

                    }
                })
            },
            error: err => {
                this.createLoader.set(false)
                this.toolsService.openSnackBar('error', err.error)

                this.creationUserForm.get('email')?.markAsTouched()
                this.creationUserForm.get('email')?.setErrors({emailExist: true});
                this.creationUserForm.get('email')?.setErrors({pattern: true});
                this.creationUserForm.updateValueAndValidity()
            }
        })
    }

    /**
     *  ferme la modale d'ajout d'un utilisateur NOT comme son nom l'indique
     */
    closeModal() {
        this.dialogRef.close(false)
    }
}

