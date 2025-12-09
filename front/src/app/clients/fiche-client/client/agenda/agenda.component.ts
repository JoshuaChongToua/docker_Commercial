import {Component, effect, Input, OnInit, WritableSignal} from '@angular/core';
import {AgendaService} from "./services/agenda.service";
import {Observable} from "rxjs";
import {DatePipe, NgClass, TitleCasePipe} from "@angular/common";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";
import {FicheClientService} from "../../services/fiche-client.service";
import {AlertesCommentairesRdvService} from "../../alertes-commentaires-rdv/services/alertes-commentaires-rdv.service";
import {FicheProspectService} from "../../../../prospects/fiche-propsect/services/fiche-prospect.service";

@Component({
    selector: 'app-agenda',
    standalone: true,
    imports: [
        DatePipe,
        TitleCasePipe,
        NgClass,
        LoaderLogoComponent
    ],
    templateUrl: './agenda.component.html',
    styleUrl: './agenda.component.sass'
})
export class AgendaComponent implements OnInit {

    @Input() client !: any
    @Input() prospect!: any;
    @Input() contextChargement!: 'client' | 'prospect'

    showList$: Observable<any> = this.agendaService.showList$
    alerteList: { [key: string]: any[] | null } = {};
    eventLoaded: WritableSignal<any> = this.agendaService.eventLoaded
    reloadAgenda: WritableSignal<boolean> = this.alerteCommentaireRdvServices.reloadAgenda
    rendezVousList: { [key: string]: any[] | null } = {};
    months: any[] = []

    constructor(private agendaService: AgendaService, private ficheClientService: FicheClientService, private ficheProspectService: FicheProspectService, private alerteCommentaireRdvServices: AlertesCommentairesRdvService) {
        effect(() => {
            if (this.reloadAgenda()) {
                this.init()
                this.reloadAgenda.set(false)
            }
        }, {allowSignalWrites: true});
    }

    ngOnInit() {
        this.init()
    }

    /**
     * Initialise les données de l'agenda pour le client sélectionné et filtre les alertes en fonction de leur état
     */
    init() {
        if (this.contextChargement == 'prospect') {
            this.agendaService.getAllAlertesAndRendezVousByProspectFromThisMonth(this.prospect.id)
        } else {
            this.agendaService.getAllAlertesAndRendezVousByClientFromThisMonth(this.client.etude.id)
        }
        this.showList$.subscribe({
            next: (data) => {
                if (data) {
                    this.alerteList = data.alertes
                    if (this.alerteList) {
                        Object.entries(this.alerteList).forEach(([date, alertes]) => {
                            if (Array.isArray(alertes)) {
                                const filteredAlertes = alertes.filter(alerte => alerte?.etat !== true);
                                if (filteredAlertes.length === 0) {
                                    delete this.alerteList[date];
                                } else {
                                    this.alerteList[date] = filteredAlertes;
                                }
                            } else {
                                delete this.alerteList[date];
                            }
                        });
                    }
                    this.rendezVousList = data.rendezVous
                    this.getMonths()
                }
            }
        })
    }

    /**
     * Récupère une liste de mois à partir des clés présentes dans les listes de rendez-vous ou d’alertes.
     *
     *
     * - Si le tableau `months` contient moins de 3 éléments, ajoute les mois suivants jusqu’à en obtenir au moins 3 :
     * - Calcule le mois suivant à partir du dernier mois présent.
     * - Ajoute le dernier jour de ce mois à la liste `months`.
     */

    getMonths() {
        this.months = [];

        const hasRDV = this.rendezVousList && Object.keys(this.rendezVousList).length > 0;
        const hasAlerte = this.alerteList && Object.keys(this.alerteList).length > 0;

        if (hasRDV || hasAlerte) {
            const rdvDate = Object.keys(this.rendezVousList || {});
            const alerteDate = Object.keys(this.alerteList || {});
            const sortMonths = [...new Set([...rdvDate, ...alerteDate])].sort((a, b) => new Date(a).getTime() - new Date(b).getTime());
            this.months.push(...sortMonths.slice(0, 3));
        } else {
            const today = new Date();
            const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            this.months.push(startOfMonth);
        }
        while (this.months.length < 3) {
            const lastMonthDate = this.months[this.months.length - 1];
            const nextMonthDate = new Date(lastMonthDate);
            nextMonthDate.setMonth(nextMonthDate.getMonth() + 1);
            this.months.push(nextMonthDate);
        }
    }

    goToAlerteCommentaireRendezVous() {
        if (this.contextChargement == 'prospect') {
            this.ficheProspectService.switchOngletToDisplay('alertes')
        } else {
            this.ficheClientService.switchOngletToDisplay('alertes')
        }
    }


}
