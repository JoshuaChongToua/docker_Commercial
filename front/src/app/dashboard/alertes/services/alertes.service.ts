import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../environment/environment";
import {BehaviorSubject, map} from "rxjs";
import {Alerte} from "../../../shared/interfaces/alerte.interface";
import {RechercheRapideClientService} from "../../../clients/recherche-rapide/services/recherche-rapide-client.service";
import {FicheClientService} from "../../../clients/fiche-client/services/fiche-client.service";
import {HistoriqueRecherchesService} from "../../../top-bar/historiques-fiches/services/historique-recherches.service";
import {Router} from "@angular/router";
import {Departements} from "../../../shared/interfaces/departements.interface";
import {FormControl} from "@angular/forms";
import {NavigationService} from "../../../shared/services/navigation.service";

@Injectable({
    providedIn: 'root'
})
export class AlertesService {

    constructor(private http: HttpClient,
                private rechercheRapideService: RechercheRapideClientService,
                private ficheClientService: FicheClientService,
                private historiqueRecherchesService: HistoriqueRecherchesService,
                private router: Router,
                private navigationService: NavigationService,
    ) {
    }

    searchControl: FormControl = new FormControl();

    departementsOfUser: WritableSignal<any> = signal([]);
    listEtudeIds: WritableSignal<any[]> = signal([])
    listeClientInfos: WritableSignal<any> = signal([])
    listAlertesWaitingFiltre: WritableSignal<any[]> = signal([])
    rowData: WritableSignal<any[]> = signal([])
    loadingAlerte: WritableSignal<any> = signal(false)

    private _listeAlertes$: BehaviorSubject<Alerte[]> = new BehaviorSubject<Alerte[]>([])
    get listeAlertes$() {
        return this._listeAlertes$.asObservable()
    }


    historiqueResultatRecherche = this.historiqueRecherchesService._historiqueResultatsRecherches$
    _selectedFiche$ = this.historiqueRecherchesService._selectedFiche$

    getAllAlertes() {
        this.http.post<Alerte[]>(environment.apiURL + '/api/getAllAlertesByDepartement', this.listEtudeIds()).subscribe({
            next: response => {
                this.listAlertesWaitingFiltre.set(response);
                this._listeAlertes$.next(response);
                this.addDataToAgGrid()
            },
            error: error => {
                console.log(error.message);
                this.loadingAlerte.set(false)
            }
        });
    }

    getAllDepartementsOfUserConnected() {
        this.loadingAlerte.set(true)
        this.http.get<Departements[]>(environment.apiURL + '/api/getAllDepartementsOfUserConnected').subscribe({
            next: departements => {
                let listDep = []
                for (const departement of departements) {
                    listDep.push(departement.numero)
                }
                this.departementsOfUser.set(listDep);
                this.getAllEtudesByDepartement()
            },
            error: error => {
                console.log(error.message);
                this.loadingAlerte.set(false)
            }
        });
    }

    getAllEtudesByDepartement() {
        this.http.post<Departements[]>(environment.apiNotURL + '/commercial/getAllEtudesByDepartement', this.departementsOfUser()).subscribe({
            next: etudes => {
                let listEtudes = []
                for (const etude of etudes) {
                    listEtudes.push(etude)
                }
                this.listeClientInfos.set(etudes);

                this.listEtudeIds.set(listEtudes);
                this.getAllAlertes()
            },
            error: error => {
                console.log(error.message);
                this.loadingAlerte.set(false)
            }
        });
    }


    goToFicheClient(plateforme: string, id_client: number, prospect: boolean | null = null) {
        switch (plateforme) {
            case 'NOT':
                if (prospect) {
                    this.navigationService.goToFicheProspect(id_client)
                } else {
                    this.getClientNOT(id_client)
                }
                break
            case 'EP':

                break
            case 'NR':

        }

        // this.router.navigate(['/clients/recherche-rapide'])

    }


    getClientNOT(id_client: number) {
        this.http.get(environment.apiNotURL + '/commercial/recherche-etude-by-id/' + id_client).subscribe({
            next: (value: any) => {
                const doublon = this.checkDoublonRechercheNru(value)
                if (doublon !== -1) {
                    this._selectedFiche$.next(this.historiqueResultatRecherche.getValue()[doublon])

                } else {
                    this.historiqueResultatRecherche.next(this.historiqueResultatRecherche.getValue().concat(value))
                    this._selectedFiche$.next(this.historiqueResultatRecherche.getValue()[this.historiqueResultatRecherche.getValue().length - 1])
                }
                this.ficheClientService.switchOngletToDisplay('client')
                this.rechercheRapideService.setView('containerFiche')
                this.router.navigate(['clients/recherche-rapide'])
                this.rechercheRapideService.setView('containerFiche')
            },
            error: (error: Error) => {
                console.log(error.message)
            }
        });
    }

    checkDoublonRechercheNru(valueToCompare: any) {
        const tableauHistorique = this.historiqueResultatRecherche.getValue()
        let doublon: number = -1;
        tableauHistorique.map((v, index) => {
            if (v.type == 'client') {
                if (v.etude.crpcen == valueToCompare.etude.crpcen) {
                    doublon = index
                }
            }
        })
        return doublon
    }

    addDataToAgGrid() {

        this.listeAlertes$
            .pipe(map(value => {
                const newTab: any[] = []
                value.map((data: any) => {
                    this.listeClientInfos().map((v: any) => {
                        if (data.id_client == v.id) {
                            newTab.push({...data, societe: v.societe})
                        }
                    })
                })
                return newTab
            }))
            .subscribe(e => {
                const newTabAlertes = []
                for (const [key, value] of e.entries()) {
                    newTabAlertes.push({
                        plateforme: value.plateforme_client.libelle,
                        id_client: value.id_client,
                        date_alerte: new Date(value.date_debut),
                        commentaire: value.commentaire,
                        date_creation: new Date(value.created_at),
                        createur: value.cree_par?.nom + ' ' + value.cree_par?.prenom,
                        societe: value.societe
                    })
                }
                this.rowData.set(newTabAlertes)
            });
        this.loadingAlerte.set(false)
    }
}
