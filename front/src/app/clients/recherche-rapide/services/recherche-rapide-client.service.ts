import {Injectable, signal, WritableSignal} from '@angular/core';
import {FormControl, FormGroup, Validators} from "@angular/forms";
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../environment/environment";
import {EtudeNot} from "../../../shared/interfaces/etudeNot.interface";
import {UserNot} from "../../../shared/interfaces/userNot.interface";
import {EmptyResponse} from "../../../shared/interfaces/emptyResponse.interface";
import {BehaviorSubject} from "rxjs";
import {ActivatedRoute, Router} from "@angular/router";


@Injectable({
    providedIn: 'root'
})
export class RechercheRapideClientService {

    constructor(private http: HttpClient, private router: Router, private route: ActivatedRoute) {
    }

    fromRecherche : WritableSignal<string> = signal("rapide")

    plateformeControl: FormControl = new FormControl('not')
    searchClientOrEtudeControl: FormControl = new FormControl('etude')
    idSocieteControl: FormControl = new FormControl(null)
    idClientControl: FormControl = new FormControl(null)
    crpcenControl: FormControl = new FormControl('', Validators.pattern('[0-9]*'));
    societeControl: FormControl = new FormControl(null)
    nomControl: FormControl = new FormControl(null)
    prenomControl: FormControl = new FormControl(null)
    mailControl: FormControl = new FormControl(null)
    telephoneControl: FormControl = new FormControl(null)

    rechercheRapideGroup: FormGroup = new FormGroup({

        plateforme: this.plateformeControl,
        searchClientOrEtude: this.searchClientOrEtudeControl,
        idSociete: this.idSocieteControl,
        idClient: this.idClientControl,
        crpcen: this.crpcenControl,
        societe: this.societeControl,
        nom: this.nomControl,
        prenom: this.prenomControl,
        mail: this.mailControl,
        telephone: this.telephoneControl,
    })


    /**
     * _view$ est une variable représentant un BehaviorSubject qui maintient l'état courant de la vue.
     * Elle émet des valeurs de type 'recherche' ou 'containerFiche', permettant à d'autres parties de l'application
     * d'observer les changements d'état liés à la vue. La valeur initiale de cet état est 'recherche'.
     *
     * Type: BehaviorSubject<'recherche' | 'containerFiche'>
     */
    private _view$ = new BehaviorSubject<'recherche' | 'containerFiche'>('recherche');
    /**
     * @variable view$
     *
     * @description
     * Observable publique représentant une vue immutable. Cette variable fournit
     * un accès en lecture seule au sujet privé `_view$`. Elle est utilisée pour
     * observer les changements de la vue sans permettre de modifier directement
     * l'état interne.
     *
     * @type {Observable}
     */
    view$ = this._view$.asObservable();

    /**
     * Définit la vue actuelle de l'application.
     *
     * @param view Une chaîne de caractères spécifiant la vue, soit 'recherche', soit 'containerFiche'.
     * @return void
     */
    setView(view: 'recherche' | 'containerFiche') {
        this._view$.next(view);

        //pas tres joli mais necessaire pour historiser la navigation
        this.router.navigate(['/clients/recherche-' + this.fromRecherche()], {
            relativeTo: this.route,
            queryParams: {view},
            queryParamsHandling: ''
        });
    }

    /**
     * Effectue une requête POST pour effectuer une recherche rapide basée sur le type de recherche et les données du formulaire.
     *
     * @return {Observable<EtudeNot | UserNot | EmptyResponse>} Retourne un Observable contenant la réponse du serveur,
     * qui peut inclure un objet EtudeNot, UserNot ou une réponse vide (EmptyResponse).
     */
    sendRechercheRapideNot() {
        let searchType = this.searchClientOrEtudeControl.value
        return this.http.post<EtudeNot | UserNot | EmptyResponse>(environment.apiNotURL + '/commercial/recherche-rapide/' + searchType, this.rechercheRapideGroup.value,)
    }

}
