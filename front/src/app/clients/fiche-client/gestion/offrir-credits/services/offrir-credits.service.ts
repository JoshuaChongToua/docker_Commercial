import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {FormBuilder, FormGroup, Validators} from "@angular/forms";
import {environment} from "../../../../../../environment/environment";

import {
    HistoriqueCreditsAjoutesService
} from "../../historique-credits-ajoutes/services/historique-credits-ajoutes.service";
import {CreditsService} from "../../credits/services/credits.service";
import { ToolsService } from '../../../../../shared/services/tools/tools.service';


@Injectable({
    providedIn: 'root'
})
export class OffrirCreditsService {

    loadingSendingOffrirCredits: WritableSignal<boolean> = signal(false);


    constructor(private http: HttpClient,
                private fb: FormBuilder,
                private toolsService: ToolsService,
                private historiqueCreditsAjoutesService: HistoriqueCreditsAjoutesService,
                private creditsService: CreditsService,
    ) {
    }

    offrirCreditsForm: FormGroup = this.fb.group({
        type_offre: [null, Validators.required],
        quantite_credits: [null, [Validators.required, Validators.pattern('^[0-9]+$')]],
    })

    sendOffrirCreditsForm(etudeId: number) {
        this.loadingSendingOffrirCredits.set(true)
        this.http.post(environment.apiNotURL + '/commercial/offrir-credits/' + etudeId, this.offrirCreditsForm.value).subscribe({
            next: (data: any) => {
                this.loadingSendingOffrirCredits.set(false)
                if (data.success) {
                    this.toolsService.openSnackBar('success', data.message)
                    this.offrirCreditsForm.reset()
                    //pour le refresh des données
                    this.historiqueCreditsAjoutesService.getHistoriqueCreditsAjoutes(etudeId)
                    this.creditsService.refreshSolde(etudeId)
                }
            },
            error: (e: Error) => {
                this.loadingSendingOffrirCredits.set(false)
                this.toolsService.openSnackBar('error', e.message)

            }
        })
    }


}
