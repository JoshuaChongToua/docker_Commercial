import {Injectable, signal, WritableSignal} from '@angular/core';
import {BehaviorSubject, combineLatest, map, Observable, retry} from "rxjs";
import {Service} from "../../../../shared/interfaces/service.interface";
import {environment} from "../../../../../environment/environment";
import {HttpClient} from "@angular/common/http";
import {FormBuilder, FormControl, FormGroup, Validators} from "@angular/forms";
import {compareDateValidator} from "../../../../shared/validators/compareDateValidator";
import {MatDialog} from "@angular/material/dialog";
import {TopBarService} from '../../../../top-bar/services/top-bar.service';
import {PlateformeAlertes} from '../../../../shared/interfaces/plateformeAlertes';
import {ToolsService} from '../../../../shared/services/tools/tools.service';


@Injectable({
    providedIn: 'root'
})
export class AlertesCommentairesRdvService {

    alerteCreateLoader: WritableSignal<boolean> = signal(false)
    reloadAlerteCommentaire: WritableSignal<boolean> = signal(false)
    reloadAgenda: WritableSignal<boolean> = signal(false)
    isAlerteLoading: WritableSignal<boolean> = signal(false)
    isRdvLoading: WritableSignal<boolean> = signal(false)
    sendingDateReport: WritableSignal<boolean> = signal(false)
    loadingSendingModifCommentaire: WritableSignal<boolean> = signal(false)
    allEtudes: WritableSignal<any> = signal(null)
    contextChargement: string | null = null

    public _showList$: BehaviorSubject<any> = new BehaviorSubject(null);
    get showList$(): Observable<any[]> {
        return this._showList$.asObservable();
    }

    constructor(private http: HttpClient, private fb: FormBuilder, private toolsService: ToolsService, private dialog: MatDialog, private topBarService: TopBarService) {
    }

    clientEtudeId: any
    clientDepartement !: number

    filterType: FormGroup = new FormGroup({
        alertes: new FormControl(false),
        commentaires: new FormControl(false),
        rdv: new FormControl(false),
    })

    filterServices: FormGroup = new FormGroup({
        commercial: new FormControl(false),
        assistance: new FormControl(false),
        comptabilite: new FormControl(false),
    })

    filterEcheance: FormControl = new FormControl()

    dateForm: FormGroup = this.fb.group(
        {
            debut: [null, [Validators.required]],
            fin: [null, [Validators.required]],
        },
        {
            validators: [compareDateValidator('debut', 'fin')],
            updateOn: 'blur'
        }
    )

    eventForm: FormGroup = this.fb.group({
        sujet: [null, [Validators.required]],
        commentaire: [null, [Validators.required]],
        dates: this.dateForm,
        categorie: [null, [Validators.required]],
        id_client: [null],
        departement: [null],
        emailClient: [null],
        attribue_a: [null],
        plateforme: [null],
        type: [null]
    })

    showDateError$: Observable<boolean> = this.dateForm.statusChanges.pipe(
        map(status => status === 'INVALID'
            && this.dateForm.get('debut')?.value
            && this.dateForm.get('fin')?.value
            && this.dateForm.hasError('confirmDateValidator'))
    );

    dateReportAlerteForm: FormControl = new FormControl(null, Validators.required);

    editCommentaireForm: FormGroup = this.fb.group({
        sujet: [null, [Validators.required]],
        commentaire: [null, [Validators.required]],
        categorie: [null, [Validators.required]],
    })

    /**
     * Formate une date au format DD/MM/YYYY à partir d'une chaîne de caractères.
     * @param dateString
     */
    formatDate(dateString: string): string {
        const date = new Date(dateString);
        const utcDate = new Date(Date.UTC(
            date.getUTCFullYear(),
            date.getUTCMonth(),
            date.getUTCDate()
        ));
        const year = utcDate.getUTCFullYear();
        const month = String(utcDate.getUTCMonth() + 1).padStart(2, '0');
        const day = String(utcDate.getUTCDate()).padStart(2, '0');
        return `${day}/${month}/${year}`;
    }


    getAlertesCommentairesRdvForClient(clientId: number, plateforme: string): void {
        this.isAlerteLoading.set(true);
        combineLatest([
            this.http.post(environment.apiURL + '/api/getAllAlertesByClient', {clientId, plateforme}),
            this.http.post(environment.apiURL + '/api/getAllCommentairesByClient', {clientId, plateforme}),
            this.http.post(environment.apiURL + '/api/getAllRendezVousByClient', {clientId, plateforme})
        ]).pipe(
            map(([alertes, commentaires, rendezVous]) => ({alertes, commentaires, rendezVous})),
        ).subscribe(data => {
            this.isAlerteLoading.set(false);
            const {alertes, commentaires, rendezVous} = data;
            const alertesArray = Array.isArray(alertes) ? alertes : Object.values(alertes);
            const commentairesArray = Array.isArray(commentaires) ? commentaires : Object.values(commentaires);
            const rdvArray = Array.isArray(rendezVous) ? rendezVous : Object.values(rendezVous);

            const tabIntermediare = [
                ...alertesArray.map(alerte => ({
                    ...alerte,
                    type: 'alertes',
                    user: alerte.cree_par,
                    day_left: this.getDayLeft(alerte.date_report ? alerte.date_report : alerte.date_debut)
                })),
                ...commentairesArray.map(commentaire => ({
                    ...commentaire,
                    type: 'commentaires',
                    user: commentaire.cree_par
                })),
                ...rdvArray.map(rdv => ({
                    ...rdv,
                    type: 'rdv',
                    user: rdv.cree_par,
                    day_left: this.getDayLeft(rdv.date_report ? rdv.date_report : rdv.date_debut)
                }))
            ];
            this._showList$.next(tabIntermediare);
        });
    }

    getAlertesCommentairesRdvForProspect(prospectId: number): void {
        this.isAlerteLoading.set(true);
        combineLatest([
            this.http.post(environment.apiURL + '/api/getAllAlertesByProspect', {prospectId}),
            this.http.post(environment.apiURL + '/api/getAllCommentairesByProspect', {prospectId}),
            this.http.post(environment.apiURL + '/api/getAllRendezVousByProspect', {prospectId})
        ]).pipe(
            map(([alertes, commentaires, rendezVous]) => ({alertes, commentaires, rendezVous})),
        ).subscribe(data => {
            this.isAlerteLoading.set(false);
            const {alertes, commentaires, rendezVous} = data;
            const alertesArray = Array.isArray(alertes) ? alertes : Object.values(alertes);
            const commentairesArray = Array.isArray(commentaires) ? commentaires : Object.values(commentaires);
            const rdvArray = Array.isArray(rendezVous) ? rendezVous : Object.values(rendezVous);

            const tabIntermediare = [
                ...alertesArray.map(alerte => ({
                    ...alerte,
                    type: 'alertes',
                    user: alerte.cree_par,
                    day_left: this.getDayLeft(alerte.date_report ? alerte.date_report : alerte.date_debut)
                })),
                ...commentairesArray.map(commentaire => ({
                    ...commentaire,
                    type: 'commentaires',
                    user: commentaire.cree_par
                })),
                ...rdvArray.map(rdv => ({
                    ...rdv,
                    type: 'rdv',
                    user: rdv.cree_par,
                    day_left: this.getDayLeft(rdv.date_report ? rdv.date_report : rdv.date_debut)
                }))
            ];
            this._showList$.next(tabIntermediare);
        });
    }

    getAllRdvForOneYear() {
        this.isRdvLoading.set(true);
        this.http.get(environment.apiURL + '/api/getAllRendezVousForOneYear').subscribe({
            next: (data) => {
                this.isRdvLoading.set(false);
                const rdvArray = Array.isArray(data) ? data : Object.values(data);
                const tabIntermediaire = [
                    ...rdvArray.map(rdv => ({
                        ...rdv,
                        type: 'rdv',
                        user: rdv.cree_par,
                        day_left: this.getDayLeft(rdv.date_report ? rdv.date_report : rdv.date_debut),
                        etudeName: this.allEtudes() ? this.allEtudes()[rdv.id_client] : '',
                    })),
                ];
                this._showList$.next(tabIntermediaire);
            },
            error: (err: Error) => {
                this.isRdvLoading.set(false);
                console.log(err.message)
            }
        })
    }


    getAllAlertesForOneYear() {
        this.isAlerteLoading.set(true);
        this.http.get(environment.apiURL + '/api/getAllAlertesForOneYear').subscribe({
            next: (data) => {
                const alertesArray = Array.isArray(data) ? data : Object.values(data);
                const tabIntermediaire = [
                    ...alertesArray.map(alerte => ({
                        ...alerte,
                        type: 'alertes',
                        user: alerte.cree_par,
                        day_left: this.getDayLeft(alerte.date_report ? alerte.date_report : alerte.date_debut),
                        etudeName: this.allEtudes() ? this.allEtudes()[alerte.id_client] : '',
                    })),
                ];
                this._showList$.next(tabIntermediaire);
                this.isAlerteLoading.set(false);
            },
            error: (e: Error) => {
                console.error('Erreur lors de la récupération des alertes, commentaires et rendez-vous :', e);
                this.isAlerteLoading.set(false);
            }
        })

    }


    createEvent(client: any, typeSelected: string, contextChargement: string) {
        this.alerteCreateLoader.set(true)
        const types: { [key: string]: string } = {
            alertes: 'Alerte',
            commentaires: 'Commentaire',
            rdv: 'RendezVous',
        };
        const type = types[typeSelected];
        if (contextChargement === "client_widget" || contextChargement === "client") {
            this.eventForm.get('id_client')?.patchValue(client.etude.id)
            this.eventForm.get('type')?.patchValue("client")
        } else {
            this.eventForm.get('id_client')?.patchValue(client.id)
            this.eventForm.get('type')?.patchValue("prospect")
        }
        this.eventForm.get('plateforme')?.patchValue(client.plateforme)
        this.http.post(environment.apiURL + '/api/create' + type, this.eventForm.value).subscribe({
            next: (v: any) => {
                if (typeSelected === "rdv") {
                    this.sendMailPriseRendezVous().subscribe({
                        next: (v: any) => {
                            this.toolsService.openSnackBar('success', 'Rendez-vous créé')
                        },
                        error: (e: Error) => {
                            console.log(e.message)
                        }
                    })
                    this.topBarService.getNbRdvAVenir().subscribe({
                        next: (n: any) => {
                            this.topBarService.initCompteurRdv.set(n)
                        }
                    })
                } else {
                    this.toolsService.openSnackBar('success', typeSelected === 'alertes' ? 'Alerte créé' : 'commentaire crée')
                }
                this.alerteCreateLoader.set(false)
                this.reloadAlerteCommentaire.set(true)
                this.reloadAgenda.set(true)
                if (contextChargement === "prospect_widget") {
                    this.eventForm.reset({
                        id_client: this.eventForm.get('id_client')?.value,
                        emailClient: this.eventForm.get('emailClient')?.value,
                    });
                } else {
                    this.eventForm.reset({
                        id_client: this.eventForm.get('id_client')?.value
                    });
                }

                this.topBarService.getNbALertesSinceOneYear().subscribe({
                    next: (n: any) => {
                        this.topBarService.initCompteurAlertes.set(n)
                    }
                })
                this.closeDialog()
                if (contextChargement === "client_widget" || contextChargement === "client") {
                    this.handleRefreshData('client_widget', client.etude.id, client.plateforme)
                } else if (contextChargement === "prospect_widget" || contextChargement === "prospect") {
                    this.handleRefreshData('prospect_widget', client.id, client.plateforme)
                }
            },
            error: (e: Error) => {
                console.log(e.message)
                this.alerteCreateLoader.set(false)
            }
        })
    }

    sendMailPriseRendezVous() {
        return this.http.post(environment.apiNotURL + '/commercial/sendMailPriseRendezVous', this.eventForm.value)
    }

    traitementAlerte(alerte: any) {
        this.isAlerteLoading.set(true);
        return this.http.post(environment.apiURL + '/api/traiterAlerte/' + alerte.id, alerte)
    }

    /**
     * @param dateString - date au format DD/MM/YYYY
     * @return Renvoie le nombre de jours restant entre la date et aujourd'hui
     */
    getDayLeft(dateString: string): number {
        const target = new Date(dateString);
        const today = new Date();

        const targetUTC = Date.UTC(target.getUTCFullYear(), target.getUTCMonth(), target.getUTCDate());
        const todayUTC = Date.UTC(today.getUTCFullYear(), today.getUTCMonth(), today.getUTCDate());

        const diffInMilliseconds = targetUTC - todayUTC;
        return Math.floor(diffInMilliseconds / (1000 * 60 * 60 * 24));
    }

    sendDateReportAlerte(idAlerte: number, clientId: number, plateforme: string, context: string) {
        this.sendingDateReport.set(true)
        this.http.post(environment.apiURL + '/api/newDateReportAlerte/' + idAlerte, {'date_report': this.dateReportAlerteForm.value}).subscribe({
            next: (v: any) => {
                this.sendingDateReport.set(false)
                this.reloadAgenda.set(true)
                this.handleRefreshData(context, clientId, plateforme)
                this.dialog.closeAll()
                this.toolsService.openSnackBar('success', 'Nouvelle date enregistrée')
                if (this.contextChargement === "client_widget" || this.contextChargement == "client") {
                    this.handleRefreshData('client_widget', clientId, plateforme)
                } else if (this.contextChargement === "prospect_widget" || this.contextChargement === "prospect") {
                    this.handleRefreshData('prospect_widget', clientId, plateforme)
                }
            },
            error: (e: Error) => {
                this.sendingDateReport.set(false)
                this.toolsService.openSnackBar('error', e.message)
            }
        })
    }

    sendModificationCommentaire(commentaireId: number, clientId: number, plateforme: string, context?: string) {
        this.loadingSendingModifCommentaire.set(true)
        this.http.post(environment.apiURL + '/api/update/commentaire/' + commentaireId, this.editCommentaireForm.value).subscribe({
            next: (v: any) => {
                this.loadingSendingModifCommentaire.set(false)
                this.toolsService.openSnackBar('success', 'Modication(s) prise(s) en compte')
                this.dialog.closeAll()
                if (this.contextChargement === "client_widget" || this.contextChargement === "client") {
                    this.handleRefreshData('client_widget', clientId, plateforme)
                } else if (this.contextChargement === "prospect_widget" || this.contextChargement === "prospect") {
                    this.handleRefreshData('prospect_widget', clientId, plateforme)
                }
            },
            error: (e: Error) => {
                this.loadingSendingModifCommentaire.set(false)
                this.toolsService.openSnackBar('error', e.message)
                console.log(e.message)
            }
        })
    }

    getAllEtudes() {
        return this.http.get(environment.apiNotURL + '/commercial/getAllEtudes')
    }

    closeDialog() {
        this.dialog.closeAll()
    }

    handleRefreshData(context: string, clientId: number, plateforme: string) {
        if (context == 'global_alertes') {
            this.getAllAlertesForOneYear()
        } else if (context == 'global_rdv') {
            this.getAllRdvForOneYear()
        } else if (context == 'prospect_widget' || context == "prospect") {
            this.getAlertesCommentairesRdvForProspect(clientId)
        } else {
            this.getAlertesCommentairesRdvForClient(clientId, plateforme)
        }
    }
}
