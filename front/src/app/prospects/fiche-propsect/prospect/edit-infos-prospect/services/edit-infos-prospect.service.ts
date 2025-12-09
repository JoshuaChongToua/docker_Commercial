import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {FormBuilder, FormGroup, Validators} from "@angular/forms";
import {environment} from "../../../../../../environment/environment";
import {ToolsService} from "../../../../../shared/services/tools/tools.service";
import {ProspectService} from "../../services/prospect.service";
import {NavigationService} from "../../../../../shared/services/navigation.service";
import {error} from "@angular/compiler-cli/src/transformers/util";

@Injectable({
    providedIn: 'root'
})
export class EditInfosProspectService {
    constructor(
        private http: HttpClient,
        private fb: FormBuilder,
        private toolsService: ToolsService,
        private prospectService: ProspectService,
        private navigationService: NavigationService
    ) {
    }

    private initialFormValues!: any;

    sendingLoader: WritableSignal<boolean> = signal(false)

    editInfosProspectForm: FormGroup = this.fb.group({
        id: [null, [Validators.required]],
        societe: [null, [Validators.required]],
        crpcen: [null],
        siren: [null],
        plateforme: [null],
        activite: [null, Validators.required],
        logiciel: [null],
        civilite: [null],
        nom_dirigeant: [null, [Validators.required]],
        prenom_dirigeant: [null, [Validators.required]],
        telephone: [null, [Validators.required, Validators.pattern(/^(?:\+33\s?[1-9](?:[\s.-]?\d{2}){4}|0[1-9](?:[\s.-]?\d{2}){4})$/)]],
        mail: [null, [Validators.required, Validators.email]],
        adresse: [null, [Validators.required]],
        code_postal: [null, [Validators.required]],
        ville: [null, [Validators.required]],
        forme_juridique: [null],
        informations_complementaires: [null, []],
    })

    fillFormToEdit(infosProspect: any) {
        const formValues = {
            id: infosProspect.id,
            societe: infosProspect.societe,
            crpcen: infosProspect.crpcen,
            siren: infosProspect.siren,
            plateforme: infosProspect.plateforme?.id,
            activite: infosProspect.activite.id,
            logiciel: infosProspect.logiciel?.id,
            civilite: infosProspect.civilite,
            nom_dirigeant: infosProspect.nom_dirigeant,
            prenom_dirigeant: infosProspect.prenom_dirigeant,
            telephone: infosProspect.telephone,
            mail: infosProspect.email,
            adresse: infosProspect.adresse,
            code_postal: infosProspect.cp,
            ville: infosProspect.ville,
            informations_complementaires: infosProspect.informations_complementaires,
            forme_juridique: infosProspect.forme_juridique,
        };

        Object.entries(formValues).forEach(([key, value]) => {
            this.editInfosProspectForm.get(key)?.patchValue(value);
        });

        this.handlePlateformeRules(this.editInfosProspectForm.get('plateforme')?.value);
        this.initialFormValues = {...formValues};
    }

    sendEditInfos() {
        const clientId = this.editInfosProspectForm.get('id')?.value;
        this.sendingLoader.set(true)
        this.http.post(environment.apiURL + '/api/edit-infos-prospect/' + clientId, this.editInfosProspectForm.getRawValue()).subscribe({
            next: (v: any) => {
                this.sendingLoader.set(false)
                if (v.success) {
                    this.toolsService.openSnackBar('success', 'Modifications enregistrées');
                    this.prospectService.editInfoProspect.set(false)
                    this.navigationService.goToFicheProspect(this.editInfosProspectForm.get('id')?.value);
                }
                if (v.doublon) {
                    if (v.doublon === 'mail') {
                        this.editInfosProspectForm.get('mail')?.setErrors({doublon: v.message});
                    }
                    if (v.doublon === 'crpcen') {
                        this.editInfosProspectForm.get('crpcen')?.setErrors({doublon: v.message});
                    }
                    this.toolsService.openSnackBar('error', 'Un client est deja existant avec ce ' + v.doublon);
                }
            },
            error: (e: Error) => {
                this.sendingLoader.set(false)
                this.toolsService.openSnackBar('error', e.message);
            }
        })
    }

    handlePlateformeRules(plateformeId: number) {
        const activiteControl = this.editInfosProspectForm.get('activite');
        const crpcenControl = this.editInfosProspectForm.get('crpcen');
        const logicielControl = this.editInfosProspectForm.get('logiciel');

        logicielControl?.disable({emitEvent: false});
        crpcenControl?.disable({emitEvent: false});
        activiteControl?.disable({emitEvent: false});

        switch (plateformeId) {
            case 1: // NOTA RISQUES
                activiteControl?.setValue(plateformeId, {emitEvent: false});
                crpcenControl?.setValidators(Validators.required);
                crpcenControl?.enable({emitEvent: false});
                logicielControl?.enable({emitEvent: false});
                break;
            case 2: // NATURAL RISKS
                activiteControl?.setValue(plateformeId, {emitEvent: false});
                break;
            case 3: // ERE PRO
                activiteControl?.enable({emitEvent: false});
                break;
            default: // NON SPECIFIE
                activiteControl?.enable({emitEvent: false});
                break;
        }
        crpcenControl?.updateValueAndValidity();
        activiteControl?.updateValueAndValidity();
    }


}
