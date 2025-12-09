import {Injectable, signal, WritableSignal} from '@angular/core';
import {FormBuilder, FormControl, FormGroup, Validators} from "@angular/forms";
import {environment} from "../../../../environment/environment";
import {HttpClient} from "@angular/common/http";
import {BehaviorSubject} from "rxjs";
import {Router} from "@angular/router";
import {FicheProspectService} from "../../fiche-propsect/services/fiche-prospect.service";

@Injectable({
    providedIn: 'root'
})
export class RechercheProspectsService {

    constructor(private http: HttpClient, private fb: FormBuilder, private router: Router, private ficheProspectService: FicheProspectService) {
    }

    view: WritableSignal<'recherche' | 'containerFiche'> = signal('recherche')

    listeDepartements: WritableSignal<any> = signal(null)
    listeActivites: WritableSignal<any> = signal(null)
    listeStatus: WritableSignal<any> = signal(null)

    searchLoading: WritableSignal<boolean> = signal(false)

    _listeProspects$: BehaviorSubject<any[]> = new BehaviorSubject<any[]>([])
    get listeProspects$() {
        return this._listeProspects$.asObservable()
    }

    plateformeControl: FormControl = new FormControl("1", [Validators.required]);

    rechercheAvanceeProspectsForm: FormGroup = this.fb.group({
        plateforme: this.plateformeControl,
        departements: [null],
        activites: [null],
        statuts: [null],
    })

    getListeDepartements() {
        this.http.get(environment.apiURL + '/api/getListeDepartements').subscribe({
            next: data => {
                this.listeDepartements.set(data)
            },
            error: error => {
                console.log(error)
            }
        })
    }

    getListeActivites() {
        this.http.get(environment.apiURL + '/api/getListeActivites').subscribe({
            next: data => {
                this.listeActivites.set(data)
            },
            error: error => {
                console.log(error)
            }
        })
    }

    getListeStatus() {
        this.http.get(environment.apiURL + '/api/getListeStatuts').subscribe({
            next: data => {
                this.listeStatus.set(data)
            },
            error: error => {
                console.log(error)
            }
        })
    }

    sendRechercheForm() {
        this.searchLoading.set(true);
        this.prepareForm()
        this.http.post(environment.apiURL + '/api/recherche-prospects', this.rechercheAvanceeProspectsForm.value).subscribe({
            next: (data: any) => {
                this.searchLoading.set(false);
                this._listeProspects$.next(data)
                this.reactiverChampsForm()
            },
            error: error => {
                this.searchLoading.set(false);
                this.reactiverChampsForm()
            }
        })
    }

    prepareForm() {
        // desactivation champs si Departements = null ou si ils ont été ajoutés puis vidés (length = 0)
        if ((!this.rechercheAvanceeProspectsForm.get('departements')?.value) ||
            (this.rechercheAvanceeProspectsForm.get('departements')?.value && (this.rechercheAvanceeProspectsForm.get('departements')?.value).length == 0)) {
            this.rechercheAvanceeProspectsForm.get('departements')?.disable();
        }
        if (!this.rechercheAvanceeProspectsForm.get('activites')?.value) {
            this.rechercheAvanceeProspectsForm.get('activites')?.disable();
        }
        if (!this.rechercheAvanceeProspectsForm.get('statuts')?.value) {
            this.rechercheAvanceeProspectsForm.get('statuts')?.disable();
        }
    }

    reactiverChampsForm() {
        Object.entries(this.rechercheAvanceeProspectsForm.controls).forEach(([key, value]) => {
            value.enable()
        })
    }

    setView(view: 'recherche' | 'containerFiche') {
        this.view.set(view)
        this.router.navigate(['/prospects/recherche-prospects'])
        this.ficheProspectService.switchOngletToDisplay('prospect')
        // this.rechercheAvanceeProspectsForm.reset()
        this._listeProspects$.next([])
        //     , {
        //     relativeTo: this.route,
        //     queryParams: {view},
        //     queryParamsHandling: ''
        // });
    }
}
