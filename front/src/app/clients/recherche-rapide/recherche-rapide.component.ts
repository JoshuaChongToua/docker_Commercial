import {Component, signal, WritableSignal} from '@angular/core';
import {MatError, MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {RechercheRapideClientService} from "./services/recherche-rapide-client.service";
import {FormControl, FormGroup, ReactiveFormsModule} from "@angular/forms";
import {AsyncPipe, NgClass} from "@angular/common";
import {Router} from "@angular/router";
import {Observable} from "rxjs";
import {HistoriqueRecherchesService} from "../../top-bar/historiques-fiches/services/historique-recherches.service";
import {FicheClientComponent} from "../fiche-client/fiche-client.component";
import {FicheClientService} from "../fiche-client/services/fiche-client.service";
import {LoaderLogoComponent} from "../../shared/components/loader-logo/loader-logo.component";
import {ToolsService} from '../../shared/services/tools/tools.service';

@Component({
    selector: 'app-recherche-rapide',
    standalone: true,
    imports: [
        MatFormField,
        MatInput,
        MatLabel,
        ReactiveFormsModule,
        NgClass,
        AsyncPipe,
        FicheClientComponent,
        LoaderLogoComponent,
        MatError
    ],
    templateUrl: './recherche-rapide.component.html',
    styleUrl: './recherche-rapide.component.sass'
})
export class RechercheRapideComponent {

    constructor(private rechercheRapideService: RechercheRapideClientService, private toolsService: ToolsService, private router: Router, private historiqueRecherchesService: HistoriqueRecherchesService, private ficheClientService: FicheClientService) {
    }

    rechercheRapidGroup: FormGroup = this.rechercheRapideService.rechercheRapideGroup
    plateformeControl: FormControl = this.rechercheRapideService.plateformeControl;
    searchClientOrEtude: FormControl = this.rechercheRapideService.searchClientOrEtudeControl

    historiqueResultatRecherche = this.historiqueRecherchesService._historiqueResultatsRecherches$
    loadingSearch: WritableSignal<boolean> = signal(false)
    view$: Observable<'recherche' | 'containerFiche'> = this.rechercheRapideService.view$
    _selectedFiche$ = this.historiqueRecherchesService._selectedFiche$
    fromRecherche: WritableSignal<string> = this.rechercheRapideService.fromRecherche;

    /**
     * Réinitialise le formulaire en réinitialisant le groupe rechercheRapidGroup.
     *
     * @return {void} Ne retourne rien.
     */
    resetForm() {
        this.rechercheRapidGroup.reset()
    }

    /**
     * Envoie un formulaire en fonction de la plateforme sélectionnée et traite les résultats ou erreurs.
     *
     * En fonction de la valeur de `plateformeControl`, ce formulaire déclenche des actions spécifiques,
     * comme l'appel de services, la gestion des résultats, les doublons, et le déclenchement de notifications.
     *
     * @return {void} Ne retourne aucune valeur. Fonction exécutée pour ses effets secondaires tels que
     * l'envoi de requêtes, la mise à jour des observables ou l'affichage de notifications.
     */
    sendForm() {
        this.loadingSearch.set(true);
        switch (this.plateformeControl.value) {
            case 'not':
                this.rechercheRapideService.sendRechercheRapideNot().subscribe({
                    next: (value) => {
                        this.loadingSearch.set(false);
                        console.log(value)
                        if ('empty' in value) {
                            this.toolsService.openSnackBar('info', 'Aucun resultat trouvé')

                        } else {
                            const doublon = this.checkDoublonRechercheNot(value)
                            if (doublon !== -1) {
                                this._selectedFiche$.next(this.historiqueResultatRecherche.getValue()[doublon])

                            } else {
                                this.historiqueResultatRecherche.next(this.historiqueResultatRecherche.getValue().concat(value))
                                this._selectedFiche$.next(this.historiqueResultatRecherche.getValue()[this.historiqueResultatRecherche?.getValue().length - 1])
                            }
                            this.ficheClientService.switchOngletToDisplay('client')
                            this.rechercheRapideService.setView('containerFiche')
                        }
                    },
                    error: (e: Error) => {
                        this.loadingSearch.set(false);
                        console.log(e.message)
                    }
                })
                break
            case 'ep':
                console.log('ep')
                this.loadingSearch.set(false)
                break
            case 'nr':
                console.log('nr')
                this.loadingSearch.set(false)
                break
        }
    }

    /**
     * Vérifie si une valeur donnée est un doublon dans l'historique des résultats de recherche.
     *
     * @param {any} valueToCompare - La valeur à comparer pour détecter un éventuel doublon dans l'historique.
     * @return {number} - L'indice du doublon trouvé dans l'historique si présent, sinon -1.
     */
    checkDoublonRechercheNot(valueToCompare: any) {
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

    // changeSelectedFiche(indexFiche: number) {
    //     this.selectedFiche = this.historiqueResultatRecherche.getValue()[indexFiche];
    //     this.rechercheRapideService.setView('containerFiche')
    // }


    navigateTo(target: string) {
        this.router.navigateByUrl('/clients/' + target)
    }

    navigateSwitchView(value: string) {
        this.fromRecherche.set(value);
        this.rechercheRapideService.setView('recherche')
    }
}


