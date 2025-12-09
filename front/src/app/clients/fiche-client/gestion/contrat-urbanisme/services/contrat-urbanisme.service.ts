import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {FormBuilder, FormGroup, Validators} from "@angular/forms";
import {ToolsService} from "../../../../../shared/services/tools/tools.service";
import {ibanValidator} from "../../../../../shared/validators/ibanValidator";
import {environment} from "../../../../../../environment/environment";

@Injectable({
  providedIn: 'root'
})
export class ContratUrbanismeService {

    today: Date = new Date()
    contratActif: WritableSignal<any> = signal(null)

    loaderContrat: WritableSignal<boolean> = signal(false)

    constructor(
        private http: HttpClient,
        private fb: FormBuilder,
        private toolsService: ToolsService
    ) {
    }

    contratForm: FormGroup = this.fb.group({
            moyen_paiement: [{value: 'prelevement', disabled: false}, Validators.required],
            titulaire_compte: [{value: null, disabled: false}, Validators.required],
            iban: [{value: null, disabled: false}, [ibanValidator()]],
            bic: [{value: null,disabled: false}, [Validators.pattern('^[A-Za-z0-9]{8}$|^[A-Za-z0-9]{11}$')]],
        },
        {
            updateOn: 'blur'
        }
    )

    getContratActifEtude(etudeId: number) {
        this.loaderContrat.set(true)
        this.http.get(environment.apiNotURL + '/commercial/getContratUrbanismeActif/' + etudeId).subscribe({
            next: (v: any) => {
                this.loaderContrat.set(false)
                console.log(v)
                this.contratActif.set(v)
            },
            error: (e: Error) => {
                this.loaderContrat.set(false)
                console.log(e.message)
            }
        })
    }

    sendModificationContrat(etudeId: number) {
        const cleanIban = this.cleanIban(this.contratForm?.get('iban')?.value);
        this.contratForm?.get('iban')?.patchValue(cleanIban);
        return this.http.post(environment.apiNotURL + '/commercial/updateContratUrbanisme/' + etudeId, this.contratForm.value)
    }

    fillEditableForm() {
        console.log(this.contratActif());
        this.contratForm.get('titulaire_compte')?.patchValue(this.contratActif().titulaire_compte)
        this.contratForm.get('moyen_paiement')?.patchValue(this.contratActif().moyen_paiement)
        this.contratForm.get('iban')?.patchValue(this.contratActif().iban)
        this.contratForm.get('bic')?.patchValue(this.contratActif().bic)
    }

    cleanIban(iban: string): string {
        return iban ? iban.replace(/\s+/g, '') : '';
    }

}
