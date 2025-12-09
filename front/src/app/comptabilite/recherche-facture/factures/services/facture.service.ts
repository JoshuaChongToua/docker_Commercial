import {Injectable, signal, WritableSignal} from '@angular/core';
import {Observable} from "rxjs";
import {HttpClient} from "@angular/common/http";
import {environment} from "../../../../../environment/environment";
import {RechercheFactureService} from "../../services/recherche-facture.service";
import {ToolsService} from "../../../../shared/services/tools/tools.service";

@Injectable({
  providedIn: 'root'
})
export class FactureService {

    loadingViewAvoir: WritableSignal<{
        id: any,
        etat: boolean
    }> = signal({id: null, etat: false})
    loadingViewFacture: WritableSignal<{
        id: any,
        etat: boolean
    }> = signal({id: null, etat: false})

    loadingAppliquer: WritableSignal<boolean> = signal(false)


    constructor(private toolService: ToolsService, private http: HttpClient, private rechercheFactureService: RechercheFactureService) { }



    /**
     * Met à jour le statut de paiement d'une liste de factures et adapte les données d'affichage en conséquence.
     *
     * - Envoie une requête POST à l'API pour modifier le statut des factures.
     * - Met à jour localement la propriété `paye` dans le tableau `rowData`.
     * - Retourne le tableau mis à jour en tant qu'observable.
     *
     * @param statut - Le nouveau statut à appliquer ('payee' ou autre)
     * @param listeFactures - Tableau d'IDs de factures à modifier
     * @returns Observable du tableau `rowData` mis à jour
     */
    changeStatutPaiementFactures(statut: string, listeFactures: any): Observable<any> {
        return this.http.post(environment.apiNotURL + '/commercial/changeStatutPaiementFactures', {
            listeFactures,
            statut
        });
    }


    /**
     * Télécharge un fichier ZIP contenant les factures sélectionnées.
     *
     * - Envoie une requête POST à l'API pour générer et récupérer le ZIP des factures.
     * - Utilise le type de réponse `blob` pour récupérer un fichier binaire.
     * - Déclenche le téléchargement via `preparationDownload`.
     * - Affiche une erreur via une snackbar en cas d’échec.
     *
     * @param factures - Liste des IDs de factures à inclure dans le fichier ZIP
     */
    downloadZipFactures(factures: any[]){
        return this.http.post(environment.apiNotURL + '/commercial/downloadFacturesZip', { listeIdFactures: factures }, {
            responseType: 'blob'
        }).subscribe({
            next: (res: Blob) => {
                this.loadingAppliquer.set(false)
                this.preparationDownload(res)
            }, error: (e: Error) => {
                this.loadingAppliquer.set(false);
                console.error(e);
                this.toolService.openSnackBar('error','Erreur lors du téléchargement du zip');
            }
        })
    }


    /**
     * Rétablit une liste de factures (modifie leur état à 3) et met à jour le tableau local `rowData`.
     *
     *
     * @param factures - Liste d’identifiants de factures à rétablir
     * @returns Observable du tableau `rowData` mis à jour
     */
    retablirFactures(factures: any): Observable<any> {
        return this.http.post(environment.apiNotURL + '/commercial/retablirFactures' , { listeFactures: factures })
    }


    /**
     * Annule une facture en mettant son état à 4.
     *
     * @param factureId - Identifiant de la facture à annuler
     * @returns Observable du tableau `rowData` mis à jour
     */
    annulerFacture(factureId: number){
        return this.http.post(environment.apiNotURL + '/commercial/annulerFacture/' + factureId, {})
    }

    /**
     * Prépare et déclenche le téléchargement d'un fichier zip depuis un blob.
     *
     * - Crée un lien temporaire pointant vers l'objet Blob reçu en réponse.
     * - Déclenche automatiquement le téléchargement du fichier nommé `factures_liste.zip`.
     * - Libère l'URL blob et nettoie le DOM en supprimant le lien.
     *
     * @param blob - Le fichier Blob à télécharger
     */
    preparationDownload(blob:any) {
        const fileUrl = window.URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = fileUrl;
        link.download = `factures_liste.zip`;
        link.click();
        window.URL.revokeObjectURL(fileUrl);
        link.remove();
    }

    /**
     * Ouvre une facture au format PDF dans un nouvel onglet du navigateur.
     *
     * @param etudeId - ID de l'étude associée à la facture
     * @param factureId - ID de la facture à visualiser
     */
    onView(etudeId: number, factureId: number): void {
        this.loadingViewFacture.set({id: factureId, etat: true});
        if (!etudeId || !factureId) {
            console.error('ID manquant', { etudeId, factureId });
            this.loadingViewFacture.set({id: factureId, etat: false});
            return;
        }
        const data = { etudeId, factureId };
        this.rechercheFactureService.voirFacture(data).subscribe({
            next: (res: Blob) => {
                const file = new Blob([res], { type: 'application/pdf' });
                const fileURL = URL.createObjectURL(file);
                window.open(fileURL, '_blank');
                this.loadingViewFacture.set({id: factureId, etat: false});
            },
            error: () => {
                this.toolService.openSnackBar('error', 'Une erreur est survenue. Le fichier n\'est pas disponible');
                this.loadingViewFacture.set({id: factureId, etat: false});
            }
        });
    }

}
