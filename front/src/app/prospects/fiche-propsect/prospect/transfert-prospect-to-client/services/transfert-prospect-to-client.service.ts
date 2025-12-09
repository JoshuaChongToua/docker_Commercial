import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {FormBuilder, FormControl, Validators} from "@angular/forms";
import {environment} from "../../../../../../environment/environment";
import {ToolsService} from "../../../../../shared/services/tools/tools.service";

@Injectable({
    providedIn: 'root'
})
export class TransfertProspectToClientService {

    constructor(private http: HttpClient, private fb: FormBuilder, private toolsService: ToolsService) {
    }

    progression: WritableSignal<number> = signal(0);
    currentExecutedTask: WritableSignal<string> = signal('')
    newClientId: WritableSignal<number | null> = signal(null)
    oldProspectId: WritableSignal<number | null> = signal(null);
    crpcenIsValid: WritableSignal<boolean> = signal(false);
    loaderValider: WritableSignal<boolean> = signal(false);
    clientIdAssocie: WritableSignal<number | null> = signal(null);

    crpcenControl: FormControl = new FormControl();

    prospectToClientForm = this.fb.group({
        id: [null, [Validators.required]],
        crpcen: [null, [Validators.required, Validators.minLength(5)]],
        plateforme: [1, Validators.required],
        societe: [null, Validators.required],
        civilite: [null, Validators.required],
        siren: [null, Validators.required],
        nom: [null, Validators.required],
        prenom: [null, Validators.required],
        email: [null, [Validators.required, Validators.email]],
        telephone: [null, [Validators.required, Validators.pattern(/^(?:\+33\s?[1-9](?:[\s.-]?\d{2}){4}|0[1-9](?:[\s.-]?\d{2}){4})$/)]],
        adresse: [null, Validators.required],
        cp: [null, Validators.required],
        ville: [null, Validators.required],
        logiciel: [null],
        forme_juridique: [null, Validators.required],
        // activite: [{value: "1", disabled: true}, Validators.required],
    })

    transformToClient(prospectId: number, transformToClient: boolean = false) {

        const plateforme = this.prospectToClientForm.get('plateforme')!.value

        switch (plateforme) {
            case 1:
                if (transformToClient) {
                    this.http.post(environment.apiNotURL + '/commercial/prospect-to-client', this.prospectToClientForm.value).subscribe({
                        next: (response: any) => {
                            console.log(response);
                            if (response.success) {
                                this.progression.set(65)
                                this.currentExecutedTask.set("Migration des alertes, commentaires et rendez-vous...")
                                this.newClientId.set(response.id_etude)
                                this.migrateAlertesCommentairesRdv(prospectId, this.newClientId()!, plateforme)
                            } else {
                                this.toolsService.openSnackBar("error", "une erreur est survenue lors de la transformation du prospect en client")
                            }
                        },
                        error: error => {
                            console.error(error);
                            this.toolsService.openSnackBar("error", "une erreur est survenue lors de la transformation du prospect en client")
                        }
                    })
                } else {
                    this.progression.set(65)
                    this.currentExecutedTask.set("Migration des alertes, commentaires et rendez-vous...")
                    this.migrateAlertesCommentairesRdv(prospectId, this.clientIdAssocie()!, plateforme)
                }
                break
            default:
                break
        }
    }

    checkCrpcen() {
        this.loaderValider.set(true)
        this.http.post(environment.apiNotURL + '/commercial/getEtudeIdByCrpcen', {crpcen: this.crpcenControl.value}).subscribe({
            next: (clientId: any) => {
                if (clientId) {
                    this.clientIdAssocie.set(clientId.id);
                    this.crpcenIsValid.set(true)
                } else {
                    this.crpcenIsValid.set(false)
                }
                this.loaderValider.set(false)
            },
            error: error => {
            }
        })
    }

    migrateAlertesCommentairesRdv(prospectId: number, newIdEtude: number, plateforme_client: number) {
        this.http.post(environment.apiURL + '/api/migrateAlertesCommentairesRdv/' + prospectId, {
            id_client: newIdEtude,
            plateforme_client: plateforme_client
        }).subscribe({
            next: (response: any) => {
                setTimeout(() => {
                    this.progression.set(100)
                    this.currentExecutedTask.set("Migration Terminée !")
                }, 1500)
            },
            error: (response: any) => {
                setTimeout(() => {
                    this.currentExecutedTask.set("Echec de la migration :(")
                }, 1500)
            }
        })
    }
}
