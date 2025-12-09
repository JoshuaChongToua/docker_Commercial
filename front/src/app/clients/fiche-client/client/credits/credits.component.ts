import {ChangeDetectorRef, Component, effect, Input, OnInit, signal, WritableSignal} from '@angular/core';
import {FicheClientService} from "../../services/fiche-client.service";
import {CreditsPeriodeEssaiComponent} from "./credits-periode-essai/credits-periode-essai.component";
import {CreditsAbonnementComponent} from "./credits-abonnement/credits-abonnement.component";
import {CreditsPackComponent} from "./credits-pack/credits-pack.component";
import {CreditsService} from "../../gestion/credits/services/credits.service";


@Component({
    selector: 'app-credits',
    standalone: true,
    imports: [
        CreditsPeriodeEssaiComponent,
        CreditsAbonnementComponent,
        CreditsPackComponent
    ],
    templateUrl: './credits.component.html',
    styleUrl: './credits.component.sass'
})
export class CreditsComponent implements OnInit {

    @Input() client !: any
    pourcentageConsommationPack!: number
    pourcentageConsommationAbo!: number
    soldeDernierAchat: WritableSignal<number> = this.creditService.soldeDernierAchat
    soldeActuel: WritableSignal<number> = this.creditService.solde
    refreshData: WritableSignal<boolean> = this.creditService.refreshData

    consommation !: number
    creditsAbonnement!: number
    etudeHasAbonnementEnCours: WritableSignal<boolean> = signal(false)
    baseAboNbCredits !: number

    positionnementBarreAbo !: number
    couleur !: 'vert' | 'orange' | 'rouge'

    isPeriodeEssaiErp!: boolean
    jourRestantsPeriodeEssaiErp!: number
    dateFinPeriodeEssaiErp!: Date;
    type!: 'abonnement' | 'pack'

    context!: WritableSignal<'abonnement' | 'pack' | 'periodeEssaiErp'>

    constructor(private creditService: CreditsService, private ficheClientService: FicheClientService, private cdr: ChangeDetectorRef) {
        effect(() => {
            if (this.refreshData()) {
                this.initialiseConsoBarre()
                this.refreshData.set(false)
            }

        }, {allowSignalWrites: true});
    }

    ngOnInit() {

        //mise à jour des données
        this.creditService.getCurrentSolde(this.client.etude.id).subscribe({
            next: (v: any) => {
                this.soldeActuel.set(v.solde)
                this.soldeDernierAchat.set(v.solde_dernier_achat)
                this.initialiseConsoBarre()

            },
            error: (e: Error) => {
                console.log(e.message)
            }
        })


        this.initData()
        // this.recupInfosDernierRechargementCredits()
    }

    initData() {

        const abonnement = this.client.abonnement ?? null;
        if (abonnement !== null && (abonnement.etat == 0 || abonnement.etat == 1)) {
            this.etudeHasAbonnementEnCours.set(true)
            this.context = signal('abonnement')
            this.type = 'abonnement'
        } else if (this.client.etude.periode_gratuite_erp) {
            this.context = signal('periodeEssaiErp')
            this.isPeriodeEssaiErp = true
            this.dateFinPeriodeEssaiErp = new Date(this.client.etude.date_fin_periode_gratuite_erp)
            this.jourRestantsPeriodeEssaiErp = this.calculJoursRestantsPeriodeEssai(this.dateFinPeriodeEssaiErp)
        } else {
            this.context = signal('pack')
            this.type = 'pack'
        }

    }

    calculJoursRestantsPeriodeEssai(date: Date): number {
        const today = new Date();
        today.setHours(0, 0, 0)
        const datediff = date.getTime() - today.getTime();
        return Math.floor(datediff / (24 * 60 * 60 * 1000))

    }

    switchOngletToDisplay(onglet: string) {
        this.ficheClientService.switchOngletToDisplay(onglet)
    }

    recupInfosDernierRechargementCredits() {
        // this.creditService.recupInfosDernierRechargementCredits(this.client.etude.id, this.type)
    }

    /**
     * Initialise les données nécessaires pour afficher et suivre la consommation
     * des crédits de l'utilisateur, qu'il s'agisse d'un abonnement en cours ou d'un
     * pack de crédits unique. Cette méthode calcule les pourcentages de consommation,
     * détermine la couleur de l'indicateur en fonction des seuils, et ajuste la barre
     * de progression en conséquence.
     *
     * @return {void} Cette méthode ne retourne rien.
     */
    initialiseConsoBarre(): void {
        const abonnement = this.client.abonnement ?? null;

        //Abonnement en cours
        if (this.context() == 'abonnement') {
            this.initialiseConsoBarreAbonnement(abonnement)
            //Pack de credit et periode essai
        } else {
            this.initialiseConsoBarrePackEtPeriodeEssai()
        }
        this.cdr.detectChanges()
    }

    initialiseConsoBarreAbonnement(abonnement: any) {
        this.baseAboNbCredits = abonnement.nb_credits
        this.consommation = Math.abs(this.soldeDernierAchat() - this.soldeActuel())
        if (this.soldeActuel() > this.baseAboNbCredits) {
            this.creditsAbonnement = this.soldeActuel()
            this.pourcentageConsommationAbo = (Math.ceil((this.consommation / this.soldeDernierAchat()) * 100))
        } else {
            this.creditsAbonnement = abonnement.nb_credits
            this.pourcentageConsommationAbo = (Math.ceil((this.consommation / this.creditsAbonnement) * 100))
            // console.log('conso :' + this.consommation, 'creditsAbo :' + this.creditsAbonnement)
            // console.log(this.pourcentageConsommationAbo)
        }

        if (this.consommation == 0) {
            this.positionnementBarreAbo = 50
        } else if (this.consommation == this.creditsAbonnement) {
            this.positionnementBarreAbo = 90
        } else if (this.consommation < this.creditsAbonnement && this.consommation > 0) {
            this.positionnementBarreAbo = 90
        } else if (this.consommation > this.creditsAbonnement) {
            this.positionnementBarreAbo = Math.ceil(this.creditsAbonnement / this.consommation * 90)
        }
    }

    initialiseConsoBarrePackEtPeriodeEssai() {
        this.etudeHasAbonnementEnCours.set(false)
        this.consommation = this.soldeDernierAchat() - this.soldeActuel()
        this.pourcentageConsommationPack = 100 - (Math.ceil((this.soldeActuel() / this.soldeDernierAchat()) * 100))
        if (this.pourcentageConsommationPack > 100) {
            this.pourcentageConsommationPack = 100
        }
        if (this.pourcentageConsommationPack <= 70) {
            this.couleur = 'vert'
        } else if (this.pourcentageConsommationPack > 70 && this.pourcentageConsommationPack < 86) {
            this.couleur = 'orange'
        } else {
            this.couleur = 'rouge'
        }
    }
}
