import {Component, Input, OnInit} from '@angular/core';
import {AdresseFacturationService} from "./services/adresse-facturation.service";
import {FormGroup, ReactiveFormsModule} from "@angular/forms";
import {MatError, MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput, MatInputModule} from "@angular/material/input";
import {ErrorHandler} from "../../../../shared/handlers/error.handler";
import {LoaderLogoComponent} from '../../../../shared/components/loader-logo/loader-logo.component';
import {villeFromApi} from '../../../creation-client/interface/villeFromApi.interface';
import {MatOption} from '@angular/material/core';
import {MatSelectModule} from '@angular/material/select';
import {
    ConfirmationDialogComponent
} from '../../../../shared/components/confirmation-dialog/confirmation-dialog.component';
import {MatDialog} from '@angular/material/dialog';
import { ToolsService } from '../../../../shared/services/tools/tools.service';

@Component({
    selector: 'app-adresse-facturation',
    standalone: true,
    imports: [
        MatFormField,
        ReactiveFormsModule,
        MatInput,
        MatLabel,
        MatError,
        MatOption,
        MatSelectModule,
        MatInputModule,
        LoaderLogoComponent,

    ],
    templateUrl: './adresse-facturation.component.html',
    styleUrl: './adresse-facturation.component.sass'
})
export class AdresseFacturationComponent implements OnInit {

    @Input() client !: any
    listeVilles: villeFromApi[] = [];
    IdClient!: number

    constructor(private adresseFacturationService: AdresseFacturationService, private dialog: MatDialog, private errorHandler: ErrorHandler, private toolsService:ToolsService) {
    }

    adresseFacturationForm: FormGroup = this.adresseFacturationService.adresseFacturationForm
    loadingAdresseFacturation = this.adresseFacturationService.loadingAdresseFacturation
    showFormFacturation: boolean = false
    errors: any = {};


    /**
     * Méthode appelée automatiquement après la création du composant Angular.
     * Utilisée pour initialiser les données nécessaires à ce composant.
     *
     * @return {void} Cette méthode n'a pas de valeur de retour.
     */
    ngOnInit() {
        this.fillFormFacturation()
        this.errorHandler.handleErrors(this.adresseFacturationForm, this.errors)
        this.getIdClient()
    }

    /**
     * Remplit le formulaire d'adresse de facturation avec les informations du client.
     * Les données de facturation (adresse, code postal, ville) sont prioritairement utilisées.
     * Si les informations de facturation sont absentes, les données générales de l'étude du client sont utilisées.
     *
     * @return {void} Cette méthode ne retourne rien.
     */
    fillFormFacturation() {
        this.adresseFacturationForm.get('adresse')?.patchValue(this.client.etude.adresse_facturation ?? this.client.etude.adresse)
        this.adresseFacturationForm.get('code_postal')?.patchValue(this.client.etude.cp_facturation ?? this.client.etude.cp)
        this.adresseFacturationForm.get('ville')?.patchValue(this.client.etude.ville_facturation ?? this.client.etude.ville)
    }

    /**
     * Envoie l'adresse de facturation à partir du service d'adresse de facturation.
     *
     * Cette méthode utilise le service `adresseFacturationService` pour envoyer
     * l'adresse de facturation associée à l'identifiant de l'étude du client.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    sendEditionAdresseFacturation() {

        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: "Modification de l'adresse de facturation.",
                message: 'Etes vous certain(e) de vouloir modifier ces informations ?',
                btnOkText: 'Editer',
                btnCancelText: 'Annuler'
            }
        }).afterClosed().subscribe((confirm: boolean) => {
            if (confirm) {
                this.adresseFacturationService.sendAdresseAdresseFacturation(this.IdClient).subscribe({
                    next: (d: any) => {
                        if (d.success) {
                            this.toolsService.openSnackBar('success','Adresse de facturation modifiée !')

                            this.modificationVisuelle()
                        }
                        this.loadingAdresseFacturation.set(false)
                    },
                    error: (err: Error) => {
                        console.log(err)
                        this.loadingAdresseFacturation.set(false)
                    }
                })
            }
        })

    }


    /**
     *
     * @returns {boolean} Renvoie l'état d'affichage du formulaire d'adresse de facturation.
     */
    showFormadresseFacturationForm() {
        this.showFormFacturation = !this.showFormFacturation;
        return this.showFormFacturation
    }


    annulerEditionAdresseFacturation() {
        this.fillFormFacturation()
        this.showFormadresseFacturationForm()

    }

    rechercheVille() {

        let cp = this.adresseFacturationForm.get('code_postal')?.value
        if (cp.length == 5) {
            this.listeVilles = []
            this.adresseFacturationService.rechercheApiVille(this.adresseFacturationForm.get('code_postal')?.value).subscribe({
                next: (ville: villeFromApi[]) => {
                    for (let v of ville) {
                        v.nom = v.nom.toUpperCase()
                    }
                    if (ville.find(v => v.nom == this.adresseFacturationForm.get("ville")?.value)) {
                        this.adresseFacturationForm.get('ville')?.setValue(this.adresseFacturationForm.get("ville")?.value.toUpperCase())
                    } else {
                        this.adresseFacturationForm.get('ville')?.setValue(ville[0].nom.toUpperCase())
                    }
                    setTimeout(() => { // pour ne pas réecrire par dessus "Ville" si une seule ville
                        this.adresseFacturationForm.get('ville')?.markAsTouched();
                        this.adresseFacturationForm.get('ville')?.updateValueAndValidity();
                    }, 0);
                    //this.informations_biens_form.get('ville')?.patchValue(ville[0].nom)
                    //this.setInsee(ville[0].code)

                    this.listeVilles = ville


                }, error: (err: Error) => {
                    console.log(err)
                }


            })
        } else {

            this.adresseFacturationForm.get('ville')?.patchValue('')
            this.adresseFacturationForm.get('ville')?.reset()
        }
    }

    modificationVisuelle() {
        this.client.etude.adresse_facturation = this.adresseFacturationForm.get('adresse')?.value
        this.client.etude.cp_facturation = this.adresseFacturationForm.get('code_postal')?.value
        this.client.etude.ville_facturation = this.adresseFacturationForm.get('ville')?.value
    }


    getIdClient() {
        switch (this.client.plateforme) {
            case 'NOT':
                this.IdClient = this.client.etude.id ?? 0
                return this.IdClient

            case 'EP':
                this.IdClient = 0
                return this.IdClient

            case 'NR':
                this.IdClient = 0
                return this.IdClient

            default:
                this.IdClient = 0
                return this.IdClient
        }
    }


}
