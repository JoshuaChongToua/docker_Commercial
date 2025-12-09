import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {FormBuilder, FormControl, FormGroup, Validators} from "@angular/forms";
import {compareDateValidator} from "../../../../../shared/validators/compareDateValidator";
import {map, Observable} from "rxjs";
import {environment} from "../../../../../../environment/environment";
import {OffreEnCoursService} from "../../offre-en-cours/services/offre-en-cours.service";
import { ToolsService } from '../../../../../shared/services/tools/tools.service';

@Injectable({
    providedIn: 'root'
})
export class OffrePersonnaliseeService {


    constructor(private fb: FormBuilder, private http: HttpClient, private toolsService : ToolsService, private offreEnCoursService: OffreEnCoursService) {
    }

    loadingSendingOffrePersonnalisee: WritableSignal<boolean> = signal(false)

    type = new FormControl('', Validators.required);
    duree_engaement = new FormControl(null, Validators.required);
    date_debut_abonnement = new FormControl(null, Validators.required);

    datesForm: FormGroup = this.fb.group({
            date_debut_offre: [null, Validators.required],
            date_fin_offre: [null, Validators.required]
        }, {
            validators: [compareDateValidator('date_debut_offre', 'date_fin_offre')],
            updateOn: 'blur'
        }
    )

    offrePersonnaliseeForm: FormGroup = this.fb.group({
        type: this.type,
        quantite_credits: [null, [Validators.required, Validators.pattern('^[0-9]+$')]],
        prix_unitaire_ht: [null, [Validators.required, Validators.pattern('^[0-9]+(.[0-9]+)?$')]],
        dates_debut_fin: this.datesForm,
        duree_engagement: this.duree_engaement,
        date_debut_abonnement: this.date_debut_abonnement
    })

    showDateError$: Observable<boolean> = this.datesForm.statusChanges.pipe(
        map(status => status === 'INVALID'
            && this.datesForm.get('date_debut_offre')?.value
            && this.datesForm.get('date_fin_offre')?.value
            && this.datesForm.hasError('confirmDateValidator'))
    );

    sendOffrePersonnaliseeForm(etudeId: number) {
        this.loadingSendingOffrePersonnalisee.set(true)
        this.http.post(environment.apiNotURL + '/commercial/createOffrePersonnalisee/' + etudeId, this.offrePersonnaliseeForm.value).subscribe({
            next: (res: any) => {
                this.loadingSendingOffrePersonnalisee.set(false)
                if (res.success) {
                    this.toolsService.openSnackBar('success', res.message)

                } else {
                    this.toolsService.openSnackBar('error', res.message)

                }
                this.offrePersonnaliseeForm.reset()
                this.offreEnCoursService.getOffres(etudeId)
            },
            error: (err: Error) => {
                this.loadingSendingOffrePersonnalisee.set(false)
                this.toolsService.openSnackBar('error', err.message)

            }
        })
    }


}
