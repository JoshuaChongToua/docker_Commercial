import {Injectable, signal, WritableSignal} from '@angular/core';
import {FormBuilder, FormControl, Validators} from "@angular/forms";
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../environment/environment";
import {ToolsService} from "../../../shared/services/tools/tools.service";

@Injectable({
    providedIn: 'root'
})
export class NouveauProspectService {

    constructor(private http: HttpClient, private fb: FormBuilder, private toolsService: ToolsService) {
    }

    loading: WritableSignal<boolean> = signal(false);

    listeStatuts: WritableSignal<any> = signal(null)
    listeActivites: WritableSignal<any> = signal(null)

    plateformeControl: FormControl = new FormControl("1", [Validators.required]);

    newProspectForm = this.fb.group({
        crpcen: [null, [Validators.required, Validators.minLength(5)]],
        plateforme: this.plateformeControl,
        societe: [null, Validators.required],
        nom: [null, Validators.required],
        prenom: [null, Validators.required],
        email: [null, [Validators.required, Validators.email]],
        telephone: [null, [Validators.required, Validators.pattern(/^(?:\+33\s?[1-9](?:[\s.-]?\d{2}){4}|0[1-9](?:[\s.-]?\d{2}){4})$/)]],
        adresse: [null, Validators.required],
        cp: [null, Validators.required],
        ville: [null, Validators.required],
        activite: [{value: "1", disabled: true}, Validators.required],
        statut: [null, Validators.required],
    })

    getListeStatuts() {
        this.http.get(environment.apiURL + '/api/getListeStatuts').subscribe({
            next: data => {
                this.listeStatuts.set(data);
            },
            error: err => {
                console.log(err.message);
            }
        })
    }

    getListeActivites() {
        this.http.get(environment.apiURL + '/api/getListeActivites').subscribe({
            next: data => {
                this.listeActivites.set(data);
            },
            error: err => {
                console.log(err.message);
            }
        })
    }

    createProspect() {
        this.loading.set(true);
        this.http.post(environment.apiURL + '/api/createProspect', this.newProspectForm.getRawValue()).subscribe({
            next: (data: any) => {
                this.loading.set(false);
                if (data.doublon) {
                    this.toolsService.openSnackBar('error', data.message);
                } else {
                    this.toolsService.openSnackBar('success', 'le prospect a été crée avec succès')
                    this.newProspectForm.reset()
                }
            },
            error: err => {
                this.loading.set(false);
                this.toolsService.openSnackBar('error', 'Une erreur est survenue lors de la création du prospect')
            }
        })
    }
}
