import {Component, OnInit, signal, WritableSignal} from '@angular/core';
import {FormControl, FormGroup, ReactiveFormsModule} from "@angular/forms";
import {MatFormField, MatLabel, MatSuffix, MatError} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {MatOption} from "@angular/material/autocomplete";
import {MatSelect} from "@angular/material/select";
import {CreationClientNotService} from "./services/creation-client-not.service";
import {MatIcon} from "@angular/material/icon";
import {villeFromApi} from "../interface/villeFromApi.interface";
import {ErrorHandler} from "../../../shared/handlers/error.handler";
import {ViewEncapsulation} from '@angular/core';
import {LoaderLogoComponent} from "../../../shared/components/loader-logo/loader-logo.component";
import {ToolsService} from '../../../shared/services/tools/tools.service';
import {AsyncPipe} from "@angular/common";
import {Observable} from "rxjs";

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
        MatIcon,
        MatSuffix,
        LoaderLogoComponent,
        AsyncPipe,
    ],
    encapsulation: ViewEncapsulation.None,
    templateUrl: './creation-client-not.component.html',
    styleUrl: './creation-client-not.component.sass'
})
export class CreationClientNotComponent implements OnInit {

    constructor(private creationClientNOTService: CreationClientNotService, private errorHandler: ErrorHandler, private toolService: ToolsService) {
    }

    loadingSearch: WritableSignal<boolean> = signal(false)
    findCrpCen: WritableSignal<boolean> = signal(false)
    createLoader: WritableSignal<boolean> = signal(false)
    gestionErreurSearchBar: WritableSignal<boolean> = signal(false)

    creationEtudeForm: FormGroup = this.creationClientNOTService.NOT_creationEtudeFormGroup;
    liaison_ou_creation_etude: FormControl = this.creationClientNOTService.liaison_ou_creation_etude;
    adresse_facturation_differente: FormControl = this.creationClientNOTService.adresse_facturation_differente;
    search_etude_by_crpcen: FormControl = this.creationClientNOTService.search_etude_by_crpcen;

    creationUserForm: FormGroup = this.creationClientNOTService.NOT_creationUtilisateurFormGroup

    crpcen !: number

    listeVilles: any[] = []
    listeVillesFacturation: any[] = []

    listeEtudes!: any
    filteredEtudes: any[] = [];

    errors: any = {};
    listeFormesJuridiques$: Observable<any> = this.creationClientNOTService.listeFormesJuridiques$;


    /**
     * Méthode appelée au moment de l'initialisation du composant.
     * Cette méthode configure les abonnements pour la gestion des événements
     * et les services associés, effectue la gestion des erreurs pour les formulaires,
     * et charge les données initiales pour la liste des études.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    ngOnInit() {
        this.search_etude_by_crpcen.valueChanges.subscribe(() => {
            this.findCrpCen.set(false);
            this.searchbar();
        });
        this.errorHandler.handleErrors(this.creationUserForm, this.errors)
        this.errorHandler.handleErrors(this.creationEtudeForm, this.errors)

        this.creationClientNOTService.getAllEtudes().subscribe({
            next: data => {
                this.listeEtudes = data
                console.log(this.listeEtudes)
            }
        })

        this.creationClientNOTService.getFormesJuridiques()
    }

    /**
     * Fonction qui permet de rechercher une étude par son crpcen
     */
    searchEtudeByCrpcen() {
        this.loadingSearch.set(true);
        this.findCrpCen.set(false);
        console.log(this.search_etude_by_crpcen.value);
        this.creationClientNOTService.sendRechercheNot().subscribe({
            next: result => {
                this.loadingSearch.set(false);
                this.findCrpCen.set(true);
                this.crpcen = this.search_etude_by_crpcen.value;
                this.search_etude_by_crpcen.setErrors(null);
                this.filteredEtudes = [];
            },
            error: err => {
                this.loadingSearch.set(false);
                this.gestionErreurSearchBar.set(true);
                this.search_etude_by_crpcen.markAsTouched();
                const currentErrors = this.search_etude_by_crpcen.errors || {};
                this.search_etude_by_crpcen.setErrors({...currentErrors, crpcenNotExist: true});
            }
        });
    }

    /**
     * Fonction qui permet de créer un utilisateur lié à une étude
     */
    sendDataToCreateUser(): void {
        this.createLoader.set(true)
        this.creationClientNOTService.createClientNot(this.crpcen).subscribe({
            next: (result: any) => {
                this.toolService.openSnackBar("success", "Utilisateur créé avec succès")

                this.creationClientNOTService.sendLienReinitialisationPassword().subscribe({
                    next: (result: any) => {
                        this.createLoader.set(false)
                        this.creationEtudeForm.reset()
                        this.creationUserForm.reset()
                        this.toolService.openSnackBar("success", result.message,)

                    },
                    error: err => {
                        this.createLoader.set(false)
                        this.toolService.openSnackBar("error", "Erreur lors de l'envoi du lien")

                    }
                })
            },
            error: err => {
                this.createLoader.set(false)
                this.toolService.openSnackBar("error", err.error)

                this.creationUserForm.get('email')?.markAsTouched()
                this.creationUserForm.get('email')?.setErrors({emailExist: true});
                this.creationUserForm.updateValueAndValidity()

            }
        })
    }

    /**
     * Fonction qui permet de récupérer toutes les études et de réinitialiser le champ role
     */
    resetRole() {
        this.creationUserForm.get("roles")?.reset()
    }

    /**
     * Fonction qui permet de pré-remplir le champs role pour la creation d'une étude et d'un utilisateur
     */
    applyRole(): void {
        this.creationUserForm.get("roles")?.setValue(["ROLE_SUPER_ADMIN"])
        setTimeout(() => {
            this.creationUserForm.get("roles")?.updateValueAndValidity();
        }, 0);
    }

    /**
     * Fonction qui permet de rechercher une ville par son code postal
     */
    rechercheVille(nomVariableCp: string, nomVariableVille: string) {
        var cp = this.creationEtudeForm.get(nomVariableCp)?.value
        if (cp.length == 5) {
            if (nomVariableCp == "cp_facturation") {
                this.listeVillesFacturation = []
            } else {
                this.listeVilles = []
            }

            this.creationClientNOTService.rechercheApiVille(cp).subscribe({
                next: (ville: villeFromApi[]) => {
                    if (ville.find(v => v.nom == this.creationEtudeForm.get(nomVariableVille)?.value)) {
                        this.creationEtudeForm.get(nomVariableVille)?.setValue(this.creationEtudeForm.get(nomVariableVille)?.value)
                    } else {
                        this.creationEtudeForm.get(nomVariableVille)?.setValue(ville[0].nom)
                    }
                    setTimeout(() => { // pour ne pas réecrire par dessus "Ville"
                        this.creationEtudeForm.get(nomVariableVille)?.updateValueAndValidity();
                    }, 0);
                    if (nomVariableCp == "cp_facturation") {
                        this.listeVillesFacturation = ville
                    } else {
                        this.listeVilles = ville
                    }
                }, error: (e: Error) => {
                    console.log(e.message, e.cause);
                }
            })
        } else {
            this.creationEtudeForm.get(nomVariableVille)?.reset()
        }
    }

    /**
     * Fonction qui permet de créer une étude et un utilisateur et récupére les etudes avec la nouvelle étude créée
     */
    sendDataToCreateEtudeAndUser(): void {
        this.createLoader.set(true)
        this.creationClientNOTService.createEtudeAndUserNot().subscribe({
            next: result => {
                this.toolService.openSnackBar("success", "Etude et Utilisateur créés avec succès")

                this.creationClientNOTService.sendLienReinitialisationPassword().subscribe({
                    next: (result: any) => {
                        this.toolService.openSnackBar("success", result.message)

                        this.createLoader.set(false)
                        this.creationEtudeForm.reset()
                        this.creationUserForm.reset()
                        this.applyRole()
                        this.creationEtudeForm.get('adresse_facturation_differente')?.setValue(false)
                        this.creationClientNOTService.getAllEtudes().subscribe({
                            next: data => {
                                this.listeEtudes = data
                            }
                        })
                    },
                    error: err => {
                        this.createLoader.set(false)
                        this.toolService.openSnackBar("error", "Erreur lors de l'envoi du lien")

                    }
                })
            },
            error: err => {
                this.createLoader.set(false)
                if (err.error.field == "crpcen") {
                    this.creationEtudeForm.get('crpcen')?.markAsTouched()
                    this.creationEtudeForm.get('crpcen')?.setErrors({crpcenExist: true})
                    this.creationEtudeForm.updateValueAndValidity()
                    this.toolService.openSnackBar("error", err.error.message)

                } else if (err.error.field == "email") {
                    this.creationUserForm.get('email')?.markAsTouched()
                    this.creationUserForm.get('email')?.setErrors({emailExist: true})
                    this.creationUserForm.updateValueAndValidity()
                    this.toolService.openSnackBar("error", err.error.message)

                } else if (err.error.field == "siren") {
                    this.creationEtudeForm.get('siren')?.markAsTouched()
                    this.creationEtudeForm.get('siren')?.setErrors({sirenExist: true})
                    this.creationEtudeForm.updateValueAndValidity()
                    this.toolService.openSnackBar("error", err.error.message)

                }
            }
        })
    }

    /**
     * Fonction qui permet de réinitialiser les champs de facturation différente
     */
    resetFacturationDifferente() {
        if (!!this.creationEtudeForm.get('adresse_facturation_differente')?.value) {
            this.creationEtudeForm.get('adresse_facturation')?.reset()
            this.creationEtudeForm.get('cp_facturation')?.reset()
            this.creationEtudeForm.get('ville_facturation')?.reset()
        }
    }

    /**
     * Fonction qui permet de rechercher une étude par son crpcen
     */
    searchbar(): void {
        this.gestionErreurSearchBar.set(false);
        const crpcenInput = this.search_etude_by_crpcen.value;
        this.filteredEtudes = [];
        if (this.listeEtudes) {
            for (let result of this.listeEtudes) {
                if (result.crpcen.startsWith(crpcenInput)) {
                    this.filteredEtudes.push(result)
                }
            }
        }
    }

    /**
     * Fonction qui permet de remplir le champ crpcen avec la valeur de l'étude sélectionnée
     */
    selectEtude(etude: any): void {
        this.search_etude_by_crpcen.setValue(etude.crpcen, {onlySelf: true, emitEvent: false});
        this.searchEtudeByCrpcen()
        this.filteredEtudes = [];
    }

    /**
     * Fonction qui permet de réinitialiser les champs de recherche par crpcen
     */
    resetCrpcen() {
        this.search_etude_by_crpcen.setValue('')
    }
}
