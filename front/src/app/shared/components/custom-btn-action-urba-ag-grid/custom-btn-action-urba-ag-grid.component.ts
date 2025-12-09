import {Component} from '@angular/core';
import {ICellRendererAngularComp} from "ag-grid-angular";
import {ICellRendererParams} from "ag-grid-community";
import {ActionService} from "../../services/action.service";
import {MatProgressSpinner} from "@angular/material/progress-spinner";
import {finalize} from "rxjs";
import {DownloadService} from "../../services/document/download.service";
import {UiService} from "../../services/ui/ui.service";
import {environment} from "../../../../environment/environment";
import { MatDialog } from '@angular/material/dialog';
import { ConfirmationDialogComponent } from '../confirmation-dialog/confirmation-dialog.component';

@Component({
    selector: 'app-custom-btn-action-urba-ag-grid',
    standalone: true,
    imports: [
        MatProgressSpinner
    ],
    templateUrl: './custom-btn-action-urba-ag-grid.component.html',
    styleUrl: './custom-btn-action-urba-ag-grid.component.sass'
})
export class CustomBtnActionUrbaAgGridComponent implements ICellRendererAngularComp {
    params: any;
    etat!: number;
    isPackUrba?: boolean;
    cle!: string;
    data: any;
    id!:any;

    private envNot = environment.apiNotURL
    private telechargementUrbaUrl = `${this.envNot}/commercial/telecharger-urbanisme`;
    private rembourserUrbaUrl   = `${this.envNot}/commercial/rembourser-urbanisme`;
    private annulerUrl         = `${this.envNot}/commercial/annuler-urbanisme`;

    constructor(
        private actionService: ActionService,
        private downloadService: DownloadService,
        protected uiService: UiService,
        private dialog: MatDialog
    ) {}

    agInit(params: ICellRendererParams): void {

        this.params = params;
        this.data = params.data;
        this.etat = this.data.etat;
        this.isPackUrba = !!this.data.pack;
        this.cle = this.data.cle;
       this.id = this.data.id
    }

    refresh(params: ICellRendererParams<any>): boolean {
        return false;
    }

    telecharger() {
        const {cle , id} = this.data;
        this.uiService.loadingBtnAction.set({action: "télécharger", etat: true, target: id});
        this.actionService.telechargerUrba(cle, `${this.telechargementUrbaUrl}/${id}`)
            .pipe(finalize(() => this.uiService.loadingBtnAction.set({action: "télécharger", etat: false, target: id})))
            .subscribe({
                next: (blob: Blob) => {
                    this.downloadService.downloadDemandeUrba(blob, cle);

                },
                error: () => {
                    this.uiService.message('Erreur lors de la récupération des fichiers.', 'Fermer', {
                        duration: 4000,
                        horizontalPosition: 'center',
                        verticalPosition: 'top',
                        panelClass: 'error'
                    });

                }
            });
    }

    annuler() {


        const { id } = this.data;
        this.uiService.loadingBtnAction.set({ action: "annuler", etat: true, target: id });
        this.actionService.annuler(id, this.annulerUrl)
            .pipe(
                finalize(() => {
                    this.uiService.loadingBtnAction.set({ action: "annuler", etat: false, target: id });
                })
            )
            .subscribe({
                next: (response: any) => {
                    this.etat = 4;
                    this.uiService.loadingBtnAction.set({ action: "annuler", etat: false, target: id });
                    this.uiService.message('Annulation effectuée avec succès.', 'Fermer', {
                        duration: 4000,
                        horizontalPosition: 'center',
                        verticalPosition: 'top',
                        panelClass: 'success'

                    }


                );


                },
                error: () => {
                    this.uiService.message('Erreur lors de l\'annulation.', 'Fermer', {
                        duration: 4000,
                        horizontalPosition: 'center',
                        verticalPosition: 'top',
                        panelClass: 'error'
                    });
                     this.uiService.loadingBtnAction.set({ action: "annuler", etat: false, target: id });
                }
            });
    }

    rembourser() {
        const { id } = this.data;

        this.uiService.loadingBtnAction.set({action: "rembourser", etat: true, target: id})
        this.actionService.rembourserUrba(id, `${this.rembourserUrbaUrl}`)
        .pipe(
            finalize(() => {
                this.uiService.loadingBtnAction.set({ action: "rembourser", etat: false, target: id });
            })
        )
            .subscribe({
                next: (response: any) => {
                    this.etat = 4;

                    this.uiService.message('remboursement effectuée avec succès.', 'Fermer', {
                        duration: 4000,
                        horizontalPosition: 'center',
                        verticalPosition: 'top',
                        panelClass: 'success'
                    });
                },
                error: () => {
                    this.uiService.message('Erreur lors du remboursement.', 'Fermer', {
                        duration: 4000,
                        horizontalPosition: 'center',
                        verticalPosition: 'top',
                        panelClass: 'error'
                    });

                }
            });
    }

    validerAnnulation(): void{
         this.dialog.open(ConfirmationDialogComponent, {
                    data: {
                        title: "Vous allez annuler la demande",
                        message: "Etes vous certain de vouloir annuler cette demande ?",
                        btnOkText: "Valider",
                        btnCancelText: "Annuler",
                    }
                }).afterClosed().subscribe((confirm: boolean) => {
                    if (confirm) {
                        this.annuler()
                    }
                })

    }

    validerRemboursement():void{
         this.dialog.open(ConfirmationDialogComponent, {
                    data: {
                        title: "Vous allez rembourser la demande",
                        message: "Etes vous certain de vouloir rembourser cette demande ?",
                        btnOkText: "Valider",
                        btnCancelText: "Annuler",
                    }
                }).afterClosed().subscribe((confirm: boolean) => {
                    if (confirm) {
                        this.rembourser()
                    }
                })

    }
}
