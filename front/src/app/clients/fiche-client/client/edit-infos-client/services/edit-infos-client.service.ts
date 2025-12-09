import {Injectable, signal, WritableSignal} from '@angular/core';
import {environment} from "../../../../../../environment/environment";
import {HttpClient} from "@angular/common/http";
import {FormBuilder, FormGroup, Validators} from "@angular/forms";
import {InfosClientService} from "../../infos-client/services/infos-client.service";
import {ClientService} from "../../services/client.service";
import {Logs} from "../../../histo-logs/interface/logs.interface";
import {LoginService} from "../../../../../login/services/login-service.service";
import {ToolsService} from '../../../../../shared/services/tools/tools.service';

@Injectable({
    providedIn: 'root'
})
export class EditInfosClientService {
    private initialFormValues!: any;
    private fieldLabels: { [key: string]: string } = {
        id_etude: 'ID Étude',
        societe: 'Société',
        crpcen: 'CRPCEN',
        siren: 'SIREN',
        activite: 'Activité',
        logiciel: 'Logiciel',
        civilite: 'Civilité',
        nom_dirigeant: 'Nom dirigeant',
        prenom_dirigeant: 'Prénom',
        telephone_1: 'Téléphone',
        telephone_2: 'Téléphone 2',
        mail: 'Mail',
        adresse: 'Adresse',
        code_postal: 'Code Postal',
        ville: 'Ville',
        informations_complementaires: 'Informations complémentaires'
    };

    constructor(
        private http: HttpClient,
        private fb: FormBuilder,
        private toolsService: ToolsService,
        private infosClientService: InfosClientService,
        private clientService: ClientService,
        private loginService: LoginService,
    ) {
    }

    sendingLoader: WritableSignal<boolean> = signal(false)

    editInfosEtudeForm: FormGroup = this.fb.group({
        id_etude: [null, [Validators.required]],
        societe: [null, [Validators.required]],
        crpcen: [null, [Validators.required, Validators.minLength(5)]],
        siren: [null, [Validators.required]],
        activite: [null, []],
        logiciel: [null, []],
        civilite: [null, [Validators.required]],
        nom_dirigeant: [null, [Validators.required]],
        prenom_dirigeant: [null, [Validators.required]],
        telephone_1: [null, [Validators.required, Validators.minLength(10), Validators.pattern(/^(\+?\d[\d\s\-]{7,19})$/)]],
        telephone_2: [null, []],
        mail: [null, [Validators.required, Validators.email]],
        adresse: [null, [Validators.required]],
        code_postal: [null, [Validators.required]],
        ville: [null, [Validators.required]],
        informations_complementaires: [null, []],
    })


    /**
     * Envoie les informations modifiées pour une étude client spécifique au serveur.
     *
     * Cette méthode récupère l'identifiant de l'étude depuis le formulaire local,
     * envoie un POST à une API distante pour mettre à jour les informations du client,
     * et affiche un message confirmant la réussite ou la gestion de l'erreur en cas d'échec.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    async sendEditInfos(plateforme: string): Promise<void> {
        //TODO rendre adaptable via un switch pour les différentes plateformes
        const userConnected = await this.loginService.getUserCommercialAsPromise();
        const userId = userConnected.id;
        const clientId = this.editInfosEtudeForm.get('id_etude')?.value;
        const newValues = this.editInfosEtudeForm.getRawValue();
        const changements: Logs[] = [];
        const user = {
            username: newValues['mail'] ?? 'inconnu',
            nom: newValues['nom_dirigeant'] ?? 'inconnu',
            prenom: newValues['prenom_dirigeant'] ?? 'inconnu',
            id: userId ?? 0
        };

        const plateforme_client = plateforme;
        Object.keys(newValues).forEach(key => {
            const oldVal = this.initialFormValues[key];
            const newVal = newValues[key];
            if (oldVal !== newVal) {
                changements.push({
                    id: 0,
                    modification: this.fieldLabels[key] || key,
                    avant: oldVal ?? '',
                    apres: newVal ?? '',
                    client_id: clientId ?? 0,
                    dateModif: new Date().toISOString(),
                    plateforme_client: plateforme_client,
                    user: user
                });
            }
        });
        //console.log(user)
        this.sendingLoader.set(true)
        this.http.post(environment.apiNotURL + '/commercial/edit-infos-client/' + clientId, this.editInfosEtudeForm.value).subscribe({
            next: (v: any) => {
                this.sendingLoader.set(false)
                if (v.success) {
                    if (changements.length > 0) {
                        this.http.post(environment.apiURL + `/api/modification/fiche/client/${userId}`, changements).subscribe({
                            next: (response: any) => {
                                console.log('Modifications enregistrées avec succès :', response);

                            },
                            error: (error: any) => {
                                console.error('Erreur lors de l’enregistrement des modifications :', error);

                            }
                        });
                    }
                    //Pour le refresh des données
                    this.infosClientService.getInfosClient(clientId)
                    this.toolsService.openSnackBar('success', 'Modifications enregistrées');

                    this.clientService.editInfoUser.set(false)
                }
            },
            error: (e: Error) => {
                this.sendingLoader.set(false)
                this.toolsService.openSnackBar('error', e.message);

            }
        })

    }

    /**
     * Remplit un formulaire d'édition avec les informations d'une étude et d'un utilisateur super administrateur.
     * Les valeurs sont extraites des propriétés de l'objet client, puis injectées dans le formulaire via `.patchValue()`.
     *
     * @return {void} Ne retourne rien.
     */
    fillFormToEdit(client: any) {
        const etude = client.etude
        const user = client.admin
        const formValues = {
            id_etude: etude.id,
            societe: etude.societe,
            crpcen: etude.crpcen,
            siren: etude.siren,
            activite: etude.activite,
            logiciel: etude.logiciel?.id,
            civilite: user.civilite,
            nom_dirigeant: user.nom,
            prenom_dirigeant: user.prenom,
            telephone_1: user.telephone_1,
            telephone_2: user.telephone_2,
            mail: user.email,
            adresse: etude.adresse,
            code_postal: etude.cp,
            ville: etude.ville,
            informations_complementaires: etude.informations_complementaires,
        };

        Object.entries(formValues).forEach(([key, value]) => {
            this.editInfosEtudeForm.get(key)?.patchValue(value);
        });

        this.initialFormValues = {...formValues};
    }


}
