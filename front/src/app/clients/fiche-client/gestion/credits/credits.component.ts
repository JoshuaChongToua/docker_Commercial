import {Component, Input, OnInit, signal, WritableSignal} from '@angular/core';
import {CreditsService} from "./services/credits.service";
import {NgStyle} from "@angular/common";
import {MatDialog} from "@angular/material/dialog";
import {
    ConfirmationDialogComponent
} from "../../../../shared/components/confirmation-dialog/confirmation-dialog.component";
import {ThemeService} from "../../../../shared/services/theme-service/theme.service";

@Component({
    selector: 'app-credits',
    standalone: true,
    imports: [
        NgStyle
    ],
    templateUrl: './credits.component.html',
    styleUrl: './credits.component.sass'
})
export class CreditsComponent implements OnInit {

    soldeCreditsAiguille: WritableSignal<number> = signal(0)

    constructor(private creditsService: CreditsService, private dialog: MatDialog, private themeService: ThemeService) {
    }

    @Input() client !: any

    soldeActuel: WritableSignal<number> = this.creditsService.solde
    soldeDernierAchat: WritableSignal<number> = this.creditsService.soldeDernierAchat
    isDarkTheme: WritableSignal<boolean> = this.themeService.isDarkMode


    /**
     * Méthode appelée lors de l'initialisation du composant Angular.
     * Initialise les valeurs `soldeActuel` et `soldeDernierAchat` en fonction des données du client.
     * Si les deux soldes existent, appelle la méthode `initialiseCompteur` pour effectuer des configurations supplémentaires.
     *
     * @return {void} Ne retourne aucune valeur, mais initialise les propriétés nécessaires et peut déclencher des traitements initiaux.
     */
    ngOnInit() {

        //premiere initialisation des données pour s'assurer que la jauge puisse etre initialisée correctement
        this.creditsService.getCurrentSolde(this.client.etude.id).subscribe({
            next: (v: any) => {
                this.soldeActuel.set(v.solde)
                this.soldeDernierAchat.set(v.solde_dernier_achat)
            },
            error: (e: Error) => {
                console.log(e.message)
            }
        })

        //mise à jour des données
        this.creditsService.getCurrentSolde(this.client.etude.id)

        if (this.soldeActuel() && this.soldeDernierAchat()) {
            this.initialiseCompteur()
        }


    }

    /**
     * Réinitialise le solde des crédits du client à zéro après confirmation.
     * Cette méthode affiche une boîte de dialogue de confirmation et, si l'utilisateur confirme,
     * elle appelle le service approprié pour effectuer la réinitialisation.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    resetCredits() {
        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: 'Reinitialiser les crédits',
                message: 'Êtes vous certain de reinitiliser les crédits du client',
                btnOkText: 'Réinitialiser',
                btnCancelText: 'Annuler'
            }
        }).afterClosed().subscribe((confirm: boolean) => {
            if (confirm) {
                this.creditsService.resetCredits(this.client.etude.id).subscribe({
                    next: (reponse: any) => {
                        if (reponse.success) {
                            this.client.credits.solde = 0
                            this.soldeActuel.set(0)
                            this.initialiseCompteur()
                        }
                    },
                    error: (err: Error) => {
                        console.error(err.message);
                    }
                })
            } else {
                return
            }
        })
    }

    /**
     * Initialise le compteur en calculant une valeur basée sur le solde actuel
     * et le dernier achat, multipliée par un facteur de 275.
     *
     * @return {void} Cette méthode ne retourne aucune valeur.
     */
    initialiseCompteur() {
        this.soldeCreditsAiguille.set((this.soldeActuel()! / this.soldeDernierAchat()!) * 275)
    }

}
