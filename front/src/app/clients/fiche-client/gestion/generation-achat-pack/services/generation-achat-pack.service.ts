import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../../environment/environment";

import {CreditsService} from "../../credits/services/credits.service";
import {FormControl, Validators} from "@angular/forms";
import { ToolsService } from '../../../../../shared/services/tools/tools.service';

@Injectable({
    providedIn: 'root'
})
export class GenerationAchatPackService {

    sendingGenerePackLoading: WritableSignal<boolean> = signal(false);
    choixPack: FormControl = new FormControl(null, [Validators.required]);
    tarifUnitaire: FormControl = new FormControl('5.45 €');
    prixTotal: FormControl = new FormControl();

    constructor(private http: HttpClient, private toolsService : ToolsService , private creditService: CreditsService) {
    }

    getAllPackCredits() {
        return this.http.get(environment.apiNotURL + '/commercial/getAllPackCredits')
    }

    sendGenerationAchatPack(etudeId: number, packId: number) {
        this.sendingGenerePackLoading.set(true)
        this.http.post(environment.apiNotURL + '/commercial/generationAchatPack/' + etudeId, packId).subscribe({
            next: (response: any) => {
                this.sendingGenerePackLoading.set(false)
                if (response.success) {
                    this.toolsService.openSnackBar('success', 'Pack généré avec succès')
                    this.choixPack.reset()
                    this.prixTotal.reset()
                    this.creditService.refreshSolde(etudeId)
                }
            },
            error: (error: Error) => {
                this.sendingGenerePackLoading.set(false)
                this.toolsService.openSnackBar('error', error.message);
            }
        })
    }


}
