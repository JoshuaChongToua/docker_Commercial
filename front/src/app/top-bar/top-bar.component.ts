import {Component, Input, OnInit, signal, WritableSignal} from '@angular/core';
import {Router} from "@angular/router";
import {RechercheRapideClientService} from "../clients/recherche-rapide/services/recherche-rapide-client.service";
import {HistoriquesFichesComponent} from "./historiques-fiches/historiques-fiches.component";
import {ThemeService} from "../shared/services/theme-service/theme.service";
import {combineLatest, interval, Observable, Subscription, switchMap} from "rxjs";
import {AsyncPipe} from "@angular/common";
import {InitialesPipe} from "../shared/custom_pipes/initiales/initiales.pipe";
import {IndicateursService} from '././indicateurs/services/indicateurs.service';
import {ToolsService} from '../shared/services/tools/tools.service';
import {TopBarService} from './services/top-bar.service';
import {inject, NgZone} from '@angular/core';
import {UserCommercial} from "../shared/interfaces/userCommercial.interface";
import {MatTooltip} from '@angular/material/tooltip';
import {StatistiquesService} from "./indicateurs/statistiques/services/statistiques.service";


@Component({
    selector: 'app-top-bar',
    standalone: true,
    imports: [
        HistoriquesFichesComponent,
        AsyncPipe,
        InitialesPipe,
        MatTooltip,

    ],
    templateUrl: './top-bar.component.html',
    styleUrl: './top-bar.component.sass'
})
export class TopBarComponent implements OnInit {

    @Input() userConnected!: Observable<UserCommercial | null>;
    @Input() client!: any


    constructor(private rechercheRapideService: RechercheRapideClientService, private router: Router, private themeService: ThemeService, private tools: ToolsService, private indicateursService: IndicateursService, private topBarService: TopBarService, private statistiquesService: StatistiquesService) {
    }

    isNew: boolean = false
    zone = inject(NgZone);
    indicateur: WritableSignal<string> = signal('')
    nbAchats: WritableSignal<Number> = this.indicateursService.nbAchats
    echecPaiement: WritableSignal<Number> = this.indicateursService.echecPaiement
    nbNouvauxClients: WritableSignal<Number> = this.indicateursService.nbNouvauxClients
    nbFinPack = this.indicateursService.nbFinPack
    nbFinPeriodeEssai = this.indicateursService.nbFinPeriodeEssai
    userId!: WritableSignal<Number>
    compteurNotif = this.topBarService.compteurNotif
    compteurAlertes = this.topBarService.initCompteurAlertes
    compteurRdv = this.topBarService.initCompteurRdv

    private refreshSub!: Subscription;


    ngOnInit() {
        // this.initNombreMessages()
        // this.initNombreAlertes()
        // this.initNombreRdv()
        // this.initNbEchecsPaiement()
        // this.initNbnouveauxClients()
        // this.initNbAchats()
        // this.initNbFinPack()
        // this.initNbPeriodeEssai()
        //
        //
        // // this.connectToMercure()
        // this.topBarService.reloadMessagerie()
        //
        // this.refreshSub = interval(60000).pipe(
        //     switchMap(() =>
        //         combineLatest([
        //             this.topBarService.getNbALertesSinceOneYear(),
        //             this.topBarService.getNbRdvAVenir(),
        //             this.topBarService.getNbEchecsPaiement(),
        //             this.topBarService.getNbNouveauxClients(),
        //             this.topBarService.getNbAchats(),
        //             this.topBarService.getNbFinPack(),
        //             this.topBarService.getNbFinPeriodeEssai()
        //         ])
        //     )
        // ).subscribe({
        //     next: ([nbAlertes, nbRdv, echecsPaiement, nbNewClients, nbNewAchats, nbFinPack, nbFinPeriodeEssai]) => {
        //
        //         this.compteurAlertes.set(nbAlertes)
        //         this.compteurRdv.set(nbRdv)
        //         this.echecPaiement.set(echecsPaiement)
        //         this.nbNouvauxClients.set(nbNewClients)
        //         this.nbAchats.set(nbNewAchats)
        //         this.nbFinPack.set(nbFinPack)
        //         this.indicateursService.nbFinPeriodeEssai.set(nbFinPeriodeEssai)
        //     },
        //     error: (err) => console.error('Erreur lors du rafraîchissement des compteurs', err)
        // });

    }


    initNombreMessages() {
        this.topBarService.getNbMeassagesSemaineGlissanteInit().subscribe(
            (n: any) => {
                this.compteurNotif.set(n)
            })
    }

    initNombreAlertes() {
        this.topBarService.getNbALertesSinceOneYear().subscribe(
            (n: any) => {
                this.compteurAlertes.set(n)
            })
    }

    initNombreRdv() {
        this.topBarService.getNbRdvAVenir().subscribe(
            (n: any) => {
                this.compteurRdv.set(n)
            })
    }

    initNbEchecsPaiement() {
        this.topBarService.getNbEchecsPaiement().subscribe(
            (n: any) => {
                this.echecPaiement.set(n)
            })
    }

    initNbnouveauxClients() {
        this.topBarService.getNbNouveauxClients().subscribe(
            (n: any) => {
                this.nbNouvauxClients.set(n)
            })
    }

    initNbAchats() {
        this.topBarService.getNbAchats().subscribe(
            (n: any) => {
                this.nbAchats.set(n)
            })
    }

    initNbFinPack() {

        this.topBarService.getNbFinPack().subscribe(
            (n: any) => {
                this.nbFinPack.set(n)
            })
    }

    initNbPeriodeEssai() {
        this.topBarService.getNbFinPeriodeEssai().subscribe(
            (n: any) => {
                this.indicateursService.nbFinPeriodeEssai.set(n)
            })
    }


    /**
     * Navigue vers la page de recherche rapide des clients.
     * Cette méthode configure la vue pour la recherche rapide et redirige l'utilisateur
     * vers l'URL correspondante.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    navigate() {
        this.router.navigate(['clients/recherche-rapide'])
        this.rechercheRapideService.setView('recherche')
    }


    /**
     * Change le mode du thème actuel en basculant entre les thèmes disponibles.
     * Cette méthode utilise le service de thème pour effectuer le changement.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    switchMode() {
        this.themeService.switchTheme()
    }


    /**
     * Navigue vers une page spécifique en fonction de l'indicateur sélectionné.
     */
    goToIndicateur() {

        switch (this.indicateur()) {
            case 'newUsers':
                this.router.navigateByUrl('clients/nouveaux-clients')
                break;
            case 'trial':
                this.router.navigateByUrl('clients/periode-essai')
                break;
            case 'finPack':
                this.router.navigateByUrl('clients/fin-pack')
                break;
            case 'echecPaiement':
                this.router.navigateByUrl('clients/echec-paiement')
                break;
            case 'newAchats':
                this.router.navigateByUrl('clients/nouveaux-achats')
                break;
            case 'messagerie':
                this.router.navigateByUrl('clients/messagerie-globale')
                break;
            case 'alertes':
                this.router.navigateByUrl('clients/alertes-commentaires-rdv?type=alertes')
                break;
            case 'rdv':
                this.router.navigateByUrl('clients/alertes-commentaires-rdv?type=rdv')
                break;
        }
        this.statistiquesService.label.set(null)
        this.statistiquesService.clickOnStatsSignalPeriod.set(null)
    }

    /**
     * Établit une connexion à un serveur Mercure pour recevoir des notifications en temps réel.
     * Cette méthode crée un objet `EventSource` qui écoute les mises à jour sur des sujets spécifiques.
     * Lorsqu'un message est reçu, il est analysé et en fonction de son contenu,
     * elle exécute des actions spécifiques dans l'application.
     * @return {void} Ne retourne aucune valeur.
     */
    connectToMercure() {
        // The subscriber subscribes to updates for the https://example.com/users/dunglas topic
        // and to any topic matching https://example.com/books/{id}

        const url = new URL('https://notif.nota-risques-urba.fr/.well-known/mercure');
        url.searchParams.append('topic', `http://localhost:8000/user-${this.userId}/erp-disponible`);
        url.searchParams.append('topic', `http://localhost:8000/user-${this.userId}/urba-disponible`);
        url.searchParams.append('topic', `http://localhost:8000/user-${this.userId}/credit-bas`);
        url.searchParams.append('topic', `http://localhost:8000/new-message-from-Not`);
        // The URL class is a convenient way to generate URLs such as https://localhost/.well-known/mercure?topic=https://localhost:8000/books/{id}&topic=https://localhost:8000/users/dunglas

        const eventSource = new EventSource(url);

        // Lors de la réception d'une notification, éxecute les fonctions suivantes
        eventSource.onmessage = e => {

            var dataParse = JSON.parse(e.data)
            const target = dataParse.data.target

            this.zone.run(() => {
                switch (true) {
                    case target.startsWith("App\\Entity\\Message::"):
                        this.topBarService.reloadMessagerie()
                        this.initNombreMessages()
                        this.isNew = true
                        setTimeout(() => {
                            this.isNew = false
                        }, 15000);
                        break;
                    default:
                        this.tools.openSnackBar('success', 'notif bien recue')
                        break;
                }
            })
        }

    }


    ngOnDestroy(): void {
        if (this.refreshSub) {
            this.refreshSub.unsubscribe();
        }
    }

    navigateToProfil() {
        this.router.navigateByUrl('profil')
    }
}
