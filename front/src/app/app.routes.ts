import {Routes} from '@angular/router';
import {LoginComponent} from "./login/login.component";
import {DashboardComponent} from "./dashboard/dashboard.component";
import {hasAccess, isLogged} from "./login/guards/auth.guard";
import {RechercheRapideComponent} from "./clients/recherche-rapide/recherche-rapide.component";
import {RechercheAvanceeComponent} from "./clients/recherche-avancee/recherche-avancee.component";
import {CreationClientComponent} from "./clients/creation-client/creation-client.component";
import {MessagerieGlobaleComponent} from "./clients/messagerie-globale/messagerie-globale.component";
import {NouveauxClientsComponent} from './top-bar/indicateurs/nouveaux-clients/nouveaux-clients.component';
import {PeriodeEssaiComponent} from './top-bar/indicateurs/periode-essai/periode-essai.component';
import {FinDePackComponent} from './top-bar/indicateurs/fin-de-pack/fin-de-pack.component';
import {EchecPaiementComponent} from './top-bar/indicateurs/echec-paiement/echec-paiement.component';
import {NouveauxAchatsComponent} from './top-bar/indicateurs/nouveaux-achats/nouveaux-achats.component';
import {ExportFacturesComponent} from "./comptabilite/export-factures/export-factures.component";
import {
    RecapitulatifFacturesImpayeesComponent
} from "./comptabilite/recapitulatif-factures-impayees/recapitulatif-factures-impayees.component";
import {
    FacturesAttentePaiementsComponent
} from "./comptabilite/factures-attente-paiements/factures-attente-paiements.component";
import {AdminComponent} from "./admin/admin.component";
import {ResetPasswordComponent} from "./login/reset-password/reset-password.component";
import {ProfilComponent} from "./profil/profil.component";
import {RechercheFactureComponent} from "./comptabilite/recherche-facture/recherche-facture.component";
import {AgendaComponent} from "./dashboard/agenda/agenda.component";
import {AlertesComponent} from "./dashboard/alertes/alertes.component";
import {
    AlertesCommentairesRdvComponent
} from "./clients/fiche-client/alertes-commentaires-rdv/alertes-commentaires-rdv.component";
import {ProspectsComponent} from "./prospects/prospects.component";
import {RechercheProspectsComponent} from "./prospects/recherche-prospects/recherche-prospects.component";
import {SuiviProspectsComponent} from "./prospects/suivi-prospects/suivi-prospects.component";
import {NouveauProspectComponent} from "./prospects/nouveau-prospect/nouveau-prospect.component";
import {ImporterProspectsComponent} from "./prospects/importer-prospects/importer-prospects.component";

const COMPTABLE = 'ROLE_COMPTABLE'
const ADMIN = 'ROLE_ADMIN'
const COMMERCIAL = 'ROLE_COMMERCIAL'
const USER = 'ROLE_USER'
const RESPONSABLE = 'ROLE_RESPONSABLE_COMMERCIAL'
export const routes: Routes = [
        {path: 'login', component: LoginComponent},
        {path: 'reset-password/:token/:activateAccount', component: ResetPasswordComponent},
        {path: 'profil', component: ProfilComponent, canActivate: [isLogged()]},
        {
            path: 'clients/recherche-rapide',
            component: RechercheRapideComponent,
            canActivate: [isLogged(), hasAccess([RESPONSABLE, COMPTABLE, ADMIN, COMMERCIAL, USER])]
        },
        {
            path: 'clients/recherche-avancee',
            component: RechercheAvanceeComponent,
            canActivate: [isLogged(), hasAccess([RESPONSABLE, COMPTABLE, ADMIN, COMMERCIAL, USER])]
        },
        {
            path: 'clients/creation-client',
            component: CreationClientComponent,
            canActivate: [isLogged(), hasAccess([RESPONSABLE, ADMIN, COMMERCIAL])]
        },
        {
            path: 'clients/nouveaux-clients',
            component: NouveauxClientsComponent,
            canActivate: [isLogged(), hasAccess([RESPONSABLE, COMPTABLE, ADMIN, COMMERCIAL, USER])]
        },
        {
            path: 'clients/periode-essai',
            component: PeriodeEssaiComponent,
            canActivate: [isLogged(), hasAccess([RESPONSABLE, COMPTABLE, ADMIN, COMMERCIAL, USER])]
        },
        {
            path: 'clients/fin-pack',
            component: FinDePackComponent,
            canActivate: [isLogged(), hasAccess([RESPONSABLE, COMPTABLE, ADMIN, COMMERCIAL, USER])]
        },
        {
            path: 'clients/echec-paiement',
            component: EchecPaiementComponent,
            canActivate: [isLogged(), hasAccess([RESPONSABLE, COMPTABLE, ADMIN, COMMERCIAL, USER])]
        },
        {
            path: 'clients/alertes-commentaires-rdv',
            component: AlertesCommentairesRdvComponent,
            canActivate: [isLogged(), hasAccess([RESPONSABLE, COMPTABLE, ADMIN, COMMERCIAL, USER])]
        },
        {
            path: 'clients/alertes',
            component: AlertesCommentairesRdvComponent,
            canActivate: [isLogged(), hasAccess([RESPONSABLE, COMPTABLE, ADMIN, COMMERCIAL, USER])]
        },
        {
            path: 'clients/nouveaux-achats',
            component: NouveauxAchatsComponent,
            canActivate: [isLogged(), hasAccess([RESPONSABLE, COMPTABLE, ADMIN, COMMERCIAL, USER])]
        },
        {
            path: 'clients/messagerie-globale',
            component: MessagerieGlobaleComponent,
            canActivate: [isLogged(), hasAccess([RESPONSABLE, COMPTABLE, ADMIN, COMMERCIAL, USER])]
        },
        {
            path: 'comptabilite/export-factures',
            component: ExportFacturesComponent,
            canActivate: [isLogged(), hasAccess([COMPTABLE, ADMIN])]
        },
        {
            path: 'comptabilite/recapitulatif-factures-impayees',
            component: RecapitulatifFacturesImpayeesComponent,
            canActivate: [isLogged(), hasAccess([COMPTABLE, ADMIN])]
        },
        {path: 'admin', component: AdminComponent, canActivate: [isLogged(), hasAccess([ADMIN, RESPONSABLE])]},
        // {path: 'admin/secteurs-commerciaux', component: SecteursCommerciauxComponent, canActivate: [isLogged()]},

        {
            path: 'comptabilite/recherche-factures',
            component: RechercheFactureComponent,
            canActivate: [isLogged(), hasAccess([COMPTABLE, ADMIN])]
        },
        {
            path: 'comptabilite/factures-attente-paiements',
            component: FacturesAttentePaiementsComponent,
            canActivate: [isLogged(), hasAccess([COMPTABLE, ADMIN])]
        },
        {path: '', redirectTo: 'dashboard/agenda', pathMatch: 'full'},
        {
            path: 'dashboard', component: DashboardComponent, canActivate: [isLogged()],
            children: [
                {path: 'agenda', component: AgendaComponent, canActivate: [isLogged()]},
                {path: 'alertes', component: AlertesComponent, canActivate: [isLogged()]},
                // {path: '', redirectTo: 'agenda', pathMatch: 'full', canActivate: [isLogged()],} // route par défaut
            ]
        },
        {
            path: 'prospects',
            component: ProspectsComponent,
            canActivate: [isLogged()],
            children: [
                {path: 'recherche-prospects', component: RechercheProspectsComponent, canActivate: [isLogged()]},
                {path: 'suivi-prospects', component: SuiviProspectsComponent, canActivate: [isLogged()]},
                {path: 'nouveau-prospect', component: NouveauProspectComponent, canActivate: [isLogged()]},
                {path: 'importer-prospects', component: ImporterProspectsComponent, canActivate: [isLogged()]},
                // {path: '', redirectTo: 'agenda', pathMatch: 'full', canActivate: [isLogged()],} // route par défaut
            ]
        },


    ]
;
