import {Component, EventEmitter, Output, WritableSignal} from '@angular/core';
import {ICellRendererAngularComp} from "ag-grid-angular";
import {ICellRendererParams} from 'ag-grid-community';
import {NgClass} from "@angular/common";
import {ReactiveFormsModule} from "@angular/forms";
import {
    CompteEtudeService
} from "../../../clients/fiche-client/utilisateurs/comptes-etude/services/compte-etude.service";
import {
    OffreEnCoursService
} from "../../../clients/fiche-client/gestion/offre-en-cours/services/offre-en-cours.service";
import {LoaderLogoComponent} from "../loader-logo/loader-logo.component";
import {
    RecapitulatifFacturesImpayeesService
} from "../../../comptabilite/recapitulatif-factures-impayees/services/recapitulatif-factures-impayees.service";
import {GestionUtilisateursService} from "../../../admin/gestion-utilisateurs/services/gestion-utilisateurs.service";
import {MatMenu, MatMenuItem, MatMenuTrigger} from "@angular/material/menu";
import {FactureService} from "../../../comptabilite/recherche-facture/factures/services/facture.service";
import {NavigationService} from "../../services/navigation.service";
import {RechercheFactureService} from "../../../comptabilite/recherche-facture/services/recherche-facture.service";

@Component({
    selector: 'app-custom-btn-ag-grid',
    standalone: true,
    imports: [
        NgClass,
        ReactiveFormsModule,
        LoaderLogoComponent,
        MatMenu,
        MatMenuTrigger,
        MatMenuItem,
    ],
    templateUrl: './custom-btn-ag-grid.component.html',
    styleUrl: './custom-btn-ag-grid.component.sass'
})
export class CustomBtnAgGridComponent implements ICellRendererAngularComp {

    constructor(private navigationService: NavigationService, private factureService: FactureService, private compteEtudeService: CompteEtudeService, private offreEnCoursService: OffreEnCoursService, private recapfacturesImpayeesService: RecapitulatifFacturesImpayeesService, private gestionUtilisateurService: GestionUtilisateursService, private rechercheFactureService: RechercheFactureService) {
    }

    loadingLienReinitialisation: WritableSignal<{
        id: number,
        etat: boolean
    }> = this.compteEtudeService.loaderSendingLink

    successLienReinitialisation: WritableSignal<{
        id: number,
        etat: boolean
    }> = this.compteEtudeService.successSentLink

    loadingLienReinitialisationToUserCommercial: WritableSignal<{
        id: number,
        etat: boolean
    }> = this.gestionUtilisateurService.loaderSendingLinkToUserCommercial

    successLienReinitialisationToUserCommercial: WritableSignal<{
        id: number,
        etat: boolean
    }> = this.gestionUtilisateurService.successSentLinkToUserCommercial

    loadingAnnulationOffre: WritableSignal<{
        id: number,
        etat: boolean
    }> = this.offreEnCoursService.loadingAnnulationOffre

    loadingDownloadSingleFactImpayee: WritableSignal<{
        id: any,
        etat: boolean
    }> = this.recapfacturesImpayeesService.loadingDownloadSingleFact

    loadingViewAvoirs: WritableSignal<{
        id: any,
        etat: boolean
    }> = this.factureService.loadingViewAvoir

    loadingViewFacture: WritableSignal<{
        id: any,
        etat: boolean
    }> = this.factureService.loadingViewFacture

    loadingViewCompte: WritableSignal<number|null> = this.navigationService.loadingViewCompte
    loadingRefresh: WritableSignal<boolean> = this.rechercheFactureService.loadingRefresh

    @Output() actionToDo = new EventEmitter();

    params !: any
    componentParent: any
    action !: string
    name !: string
    idConcerne !: number
    class !: string
    infoFacture !: any

    statutFacture !: string



    /**
     * Initialise le composant avec les paramètres fournis.
     *
     * @param {Object} params - Les paramètres nécessaires pour initialiser le composant.
     * Contient notamment les informations suivantes :
     * - value : Identifiant concerné.
     * - customAction : Action personnalisée à effectuer.
     * - customName : Nom personnalisé pour le composant.
     * -*/
    agInit(params: any): void {
        this.params = params
        this.componentParent = this.params.context.componentParent;
        this.idConcerne = params.value
        this.action = params.customAction;
        this.name = params.customName;
        this.class = params.customClass;
        this.infoFacture = params.infoFacture;
    }

    /**
     * Rafraîchit le rendu de la cellule avec les nouveaux paramètres fournis.
     *
     * @param {ICellRendererParams} params - Les paramètres à utiliser pour mettre à jour le rendu de la cellule.
     * @return {boolean} Retourne true si le rendu a été correctement mis à jour, sinon false.
     */
    refresh(params: ICellRendererParams) {
        return true;
    }


    /**
     * Exécute une action en fonction de la valeur de l'attribut `action`.
     * Les actions possibles incluent : rembourser, télécharger, clé, éditer et réinitialiser le mot de passe.
     *
     * @return {void} Ne renvoie aucune valeur.
     */
    switchAction() {
        switch (this.action) {
            case 'rembourser' :
                this.componentParent.remboursement(this.idConcerne)
                break
            case 'telechargerFactureImpayee' :
                this.componentParent.telechargerFactureImpayee(this.idConcerne)
                break
            case 'downloadFacture' :
                this.componentParent.downloadFacture(this.componentParent.client.etude.id, this.params.data.id)
                break
            case 'cle' :
                this.componentParent.openPopUpCle(this.params.data.cle)
                break
            case 'editer':
                this.componentParent.editUtilisateurEtude(this.params.data)
                break
            case 'editer-commercial':
                this.componentParent.editUtilisateurCommercial(this.params.data)
                break
            case 'reinitialise-mdp':
                console.log(this.params.data.id +' reinitialisation mdp')
                this.componentParent.sendLienreinitialisionPasswordUser(this.params.data.id)
                break
            case 'reinitialise-mdp-commercial':
                this.componentParent.sendLienreinitialisionPasswordUser(this.params.data.id)
                break
            case 'annuler':
                this.componentParent.annulerOffreEnCours(this.params.data.id)
                break
            case 'voir':
                this.componentParent.onView(this.params.data.etude.id, this.idConcerne)
                break
            case 'changeStatutPaiementFacture':
                this.componentParent.changeStatutPaiementFacture(this.statutFacture, this.idConcerne)
                break
            case 'retablirFacture':
                this.componentParent.retablirFacture(this.idConcerne)
                break
            case 'annulerFacture':
                this.componentParent.annulerFacture(this.idConcerne)
                break
            case 'navigateToFicheClient':
                this.navigationService.getClientNOT(this.idConcerne)
                break
            // case 'isMasque' :
            //     this.componentParent.masquerErp(this.params.data.id, this.params.data)
            //     console.log(this.params.data)
            //     break
            // case 'isRetabli' :
            //     this.componentParent.retablirErp(this.params.data.id,  this.params.data)
            //     console.log(this.params.data.id)
            //     break
        }
    }

    /**
     * Exécute une action spécifique avec un statut facultatif.
     * - Met à jour le statut de la facture si fourni.
     * - Sauvegarde l'action actuelle, exécute la nouvelle action via `switchAction()`,
     *   puis restaure l'action initiale.
     *
     * @param action - Action à exécuter
     * @param statut - (Optionnel) Nouveau statut de la facture
     */
    onAction(action: any, statut?: string) {
        if (statut) {
            this.statutFacture = statut
        }
        let oldAction = "options"
        this.action = action
        this.switchAction();
        this.action = oldAction
    }

}
