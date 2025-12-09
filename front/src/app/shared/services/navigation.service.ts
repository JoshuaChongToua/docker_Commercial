import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient} from '@angular/common/http';
import {environment} from "../../../environment/environment";
import {FicheClientService} from "../../clients/fiche-client/services/fiche-client.service";
import {RechercheRapideClientService} from "../../clients/recherche-rapide/services/recherche-rapide-client.service";
import {HistoriqueRecherchesService} from "../../top-bar/historiques-fiches/services/historique-recherches.service";
import {Router} from "@angular/router";
import {RechercheProspectsService} from "../../prospects/recherche-prospects/services/recherche-prospects.service";

@Injectable({
    providedIn: 'root'
})
export class NavigationService {

    constructor(
        private http: HttpClient,
        private ficheClientService: FicheClientService,
        private rechercheRapideService: RechercheRapideClientService,
        private historiqueRecherchesService: HistoriqueRecherchesService,
        private router: Router,
        private rechercheProspectsService: RechercheProspectsService,
    ) {
    }

    historiqueResultatRecherche = this.historiqueRecherchesService._historiqueResultatsRecherches$
    _selectedFiche$ = this.historiqueRecherchesService._selectedFiche$
    loadingViewCompte: WritableSignal<number | null> = signal(null)

    getClientNOT(id_client: number) {
        this.loadingViewCompte.set(id_client)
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
                this.loadingViewCompte.set(null)
            },
            error: (error: Error) => {
                console.log(error.message)
            }
        });
    }

    goToFicheProspect(idProspect: number) {
        this.http.get(environment.apiURL + '/api/getInfosProspect/' + idProspect).subscribe({
            next: (value: any) => {
                const prospect = value
                prospect.type = 'prospect'
                let plateforme = prospect.plateforme.id;
                switch (plateforme) {
                    case 1:
                        prospect.plateforme = 'NOT'
                        break;
                    case 2:
                        prospect.plateforme = 'NR'
                        break;
                    case 3:
                        prospect.plateforme = 'EP'
                        break;
                    case 4:
                        prospect.plateforme = 'PR'
                        break;
                }
                const doublon = this.checkDoublonProspect(prospect.id)
                if (doublon !== -1) {
                    const historique = [...this.historiqueResultatRecherche.getValue()];
                    historique[doublon] = prospect;
                    this.historiqueResultatRecherche.next(historique);
                    this._selectedFiche$.next(historique[doublon]);
                } else {
                    this.historiqueResultatRecherche.next(this.historiqueResultatRecherche.getValue().concat(prospect))
                    this._selectedFiche$.next(this.historiqueResultatRecherche.getValue()[this.historiqueResultatRecherche?.getValue().length - 1])
                }
                this.rechercheProspectsService.setView("containerFiche")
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

    checkDoublonProspect(valueToCompare: any) {
        const tableauHistorique = this.historiqueResultatRecherche.getValue()
        let doublon: number = -1;
        tableauHistorique.map((v, index) => {
            if (v.type == 'prospect' && v.id == valueToCompare) {
                doublon = index
            }
        })
        return doublon
    }
}
