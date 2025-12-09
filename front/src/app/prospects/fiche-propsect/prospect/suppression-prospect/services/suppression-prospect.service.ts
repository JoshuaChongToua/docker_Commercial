import {Injectable} from '@angular/core';
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../../environment/environment";
import {ToolsService} from "../../../../../shared/services/tools/tools.service";
import {
    HistoriqueRecherchesService
} from "../../../../../top-bar/historiques-fiches/services/historique-recherches.service";
import {Router} from "@angular/router";

@Injectable({
    providedIn: 'root'
})
export class SuppressionProspectService {

    constructor(private http: HttpClient, private toolsService: ToolsService, private historiqueRechercheService: HistoriqueRecherchesService, private router: Router) {
    }

    masquerProspect(idProspect: number) {
        this.http.get(environment.apiURL + '/api/masquerProspect/' + idProspect).subscribe({
            next: (response) => {
                console.log(response);
                this.toolsService.openSnackBar('success', 'la suppression du prospect s\'est correctement effectuée')
                const updatedArray = this.historiqueRechercheService._historiqueResultatsRecherches$
                    .getValue()
                    .filter(value => !(value.type === 'prospect' && value.id === idProspect));
                this.historiqueRechercheService._historiqueResultatsRecherches$.next(updatedArray);
                if (updatedArray.length == 0) {
                    this.router.navigate(['/']);
                } else {
                    this.historiqueRechercheService.changeSelectedFiche(0, this.historiqueRechercheService._historiqueResultatsRecherches$.getValue()[0].type)
                }

            },
            error: (error) => {
                console.log(error);
                this.toolsService.openSnackBar('error', 'Une erreur est survenue lors de la suppression du prospect')
            }
        })
    }
}
