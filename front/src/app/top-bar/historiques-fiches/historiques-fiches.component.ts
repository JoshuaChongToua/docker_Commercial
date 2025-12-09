import {Component, OnInit} from '@angular/core';
import {HistoriqueRecherchesService} from "./services/historique-recherches.service";
import {BehaviorSubject, Observable} from "rxjs";
import {AsyncPipe, NgClass} from "@angular/common";
import {Router} from "@angular/router";
import {RechercheRapideClientService} from "../../clients/recherche-rapide/services/recherche-rapide-client.service";
import {HandleNavigationService} from "../../shared/services/handle-navigation/handle-navigation.service";
import {RechercheProspectsService} from "../../prospects/recherche-prospects/services/recherche-prospects.service";
import {ProspectService} from "../../prospects/fiche-propsect/prospect/services/prospect.service";
import {ClientService} from "../../clients/fiche-client/client/services/client.service";

@Component({
    selector: 'app-historiques-fiches',
    standalone: true,
    imports: [
        AsyncPipe,
        NgClass
    ],
    templateUrl: './historiques-fiches.component.html',
    styleUrl: './historiques-fiches.component.sass'
})
export class HistoriquesFichesComponent implements OnInit {


    constructor(
        private historiqueRechercheServices: HistoriqueRecherchesService,
        private router: Router,
        private rechercheRapideService: RechercheRapideClientService,
        private rechercheProspectService: RechercheProspectsService,
        private handleNavService: HandleNavigationService,
        private prospectService: ProspectService,
        private clientService: ClientService,
    ) {
    }

    _historiqueResultatsRecherches$: BehaviorSubject<any> = this.historiqueRechercheServices._historiqueResultatsRecherches$
    historiqueResultatsRecherches$: Observable<any> = this.historiqueRechercheServices.historiqueResultatsRecherches$
    _selectedFiche$ = this.historiqueRechercheServices._selectedFiche$
    selectedFiche$ = this.historiqueRechercheServices.selectedFiche$


    ngOnInit(): void {
    }

    /**
     * Change la fiche sélectionnée et redirige si nécessaire vers la page de recherche rapide des clients.
     *
     * @param {number} index - L'index de la fiche à sélectionner.
     * @param type
     * @return {void} Cette méthode ne retourne pas de valeur.
     */
    changeFiche(index: number, type: 'client' | 'prospect'): void {
        this.historiqueRechercheServices.changeSelectedFiche(index, type)
        if (type == 'client') {
            this.router.navigateByUrl('clients/recherche-rapide')
            this.rechercheRapideService.setView('containerFiche')
        }
        if (type == 'prospect') {
            this.router.navigateByUrl('prospects/recherche-prospects')
            this.rechercheProspectService.setView('containerFiche')
        }
    }

    /**
     * Ferme une fiche dans l'historique des résultats de recherche en fonction de l'indice donné.
     * Si la fiche fermée correspond à la fiche sélectionnée, une autre fiche est sélectionnée.
     * Si toutes les fiches sont fermées, la vue bascule sur "recherche".
     *
     * @param {Event} $event - L'événement de fermeture déclenché par l'utilisateur.
     * @param {number} index - L'indice de la fiche à fermer dans l'historique des résultats de recherche.
     * @param type
     * @return {void} Ne retourne rien.
     */
    closeFiche($event: Event, index: number, type: 'client' | 'prospect'): void {
        $event.stopPropagation();
        const historique = this._historiqueResultatsRecherches$.getValue();
        if (type == 'client') {
            if (this._selectedFiche$.getValue().etude.id == historique[index].etude.id) {
                if (index == 0) {
                    this.historiqueRechercheServices.changeSelectedFiche(index + 1, type)
                } else {
                    this.historiqueRechercheServices.changeSelectedFiche(index - 1, type)
                }
            }
        } else if (type == 'prospect') {
            if (this._selectedFiche$.getValue().id == historique[index].id) {
                if (index == 0) {
                    this.historiqueRechercheServices.changeSelectedFiche(index + 1, type)
                } else {
                    this.historiqueRechercheServices.changeSelectedFiche(index - 1, type)
                }
            }
        }

        historique.splice(index, 1);
        this._historiqueResultatsRecherches$.next(historique);

        //Si Historique vide
        if (historique.length == 0) {
            if (type == 'client') {
                this.rechercheRapideService.setView('recherche')
            } else if (type == 'prospect') {
                this.rechercheProspectService.setView('recherche')
            }
        }
        this.checkProvenance()
    }

    private checkProvenance() {
        if (this.handleNavService.getPreviousUrl() == '/dashboard/alertes') {
            this.router.navigate(['/dashboard/alertes'])
        }
        if (this.handleNavService.getPreviousUrl() == '/clients/alertes-commentaires-rdv?type=alertes') {
            this.router.navigate(['/clients/alertes-commentaires-rdv'], {queryParams: {type: 'alertes'}})
        }
        if (this.handleNavService.getPreviousUrl() == '/clients/alertes-commentaires-rdv?type=rdv') {
            this.router.navigate(['/clients/alertes-commentaires-rdv'], {queryParams: {type: 'rdv'}})
        }
    }
}
