import {Component, Input} from '@angular/core';
import { ICellRendererAngularComp } from "ag-grid-angular";
import { ICellRendererParams } from "ag-grid-community";
import { ActionService } from "../../services/action.service";
import {finalize} from "rxjs";
import {DownloadService} from "../../services/document/download.service";
import {UiService} from "../../services/ui/ui.service";
import {MatProgressSpinner} from "@angular/material/progress-spinner";
import {environment} from "../../../../environment/environment";
import { ToolsService } from '../../services/tools/tools.service';
import { ConfirmationDialogComponent } from '../confirmation-dialog/confirmation-dialog.component';
import { MatDialog } from '@angular/material/dialog';
import { HistoErpService } from '../../../clients/fiche-client/histo-erp/services/histo-erp.service';

@Component({
    selector: 'app-custom-btn-ag-grid-action',
    standalone: true,
    imports: [
        MatProgressSpinner
    ],
    templateUrl: './custom-btn-ag-grid-action.component.html',
    styleUrl: './custom-btn-ag-grid-action.component.sass'
})
export class CustomBtnActionAgGridComponent implements ICellRendererAngularComp {
    params: any;
    credit_rembourser!: number;
    componentParent: any
    
    data: any;
    loading = false;

    private envNot = environment.apiNotURL
    private telechargementUrl = `${this.envNot}/commercial/getErpFile`;
    private remboursementUrl   = `${this.envNot}/commercial/rembourserErp`;
    private majUrl             = `${this.envNot}/commercial/miseAJourErp`;

    constructor(private actionService: ActionService,

                protected uiService: UiService,
                private downloadService: DownloadService,
                private toolsService: ToolsService,
                 private dialog: MatDialog,
                 private histoErpService : HistoErpService
    ) {}

    agInit(params: ICellRendererParams): void {
        this.params = params;
        this.componentParent = this.params.context.componentParent;
        this.data = params.data;
        
    }

    refresh(params: ICellRendererParams<any>): boolean {
        return false;
    }

    get etat(): number {
        return this.data?.etat;
    }

    telecharger(): void {
        const { cle, id } = this.data;
        this.uiService.loadingBtnAction.set({action: "télécharger", etat: true, target: id})
        this.actionService.telecharger(cle, this.telechargementUrl)
            .pipe(finalize(() =>  this.uiService.loadingBtnAction.set({action: "télécharger", etat: false, target: id})))
            .subscribe({
                next: (response: any[]) => {
                    this.downloadService.download(response, cle);
                },
                error: () => {
                    this.toolsService.openSnackBar('error', 'Erreur lors du téléchargement du fichier.');

                }
            });
    }

    rembourser(): void {
        const { id, credits } = this.data;
        this.credit_rembourser = credits;
        this.loading = true;
        if(this.data.etat === 4)
        {
            return;
        }
        this.uiService.loadingBtnAction.set({action: "rembourser", etat: true, target: id})
        this.actionService.remboursement(id, this.remboursementUrl)
            .pipe(finalize(() =>  this.uiService.loadingBtnAction.set({action: "rembourser", etat: false, target: id})))
            .subscribe({
                next: (res) => {
                    console.log(this.componentParent.client.plateforme)
                    const msg = res?.message || 'Remboursement effectué.';
                    this.histoErpService.masquerErp(this.componentParent.client.plateforme, this.data.id)
                    this.toolsService.openSnackBar('success', msg);

                },
                error: () => {
                    this.toolsService.openSnackBar('error', 'Erreur lors du remboursement.');

                }
            });
    }

    maj(): void {
        const { id } = this.data;
        this.loading = true;
        this.uiService.loadingBtnAction.set({action: "maj", etat: true, target: id})
        this.actionService.maj(id, this.majUrl)
            .pipe(finalize(() =>  this.uiService.loadingBtnAction.set({action: "maj", etat: false, target: id})))
            .subscribe({
                next: (res) => {
                    const msg = res?.message || 'Mise à jour effectuée.';
                    this.toolsService.openSnackBar('success', msg);
                },
                error: () => {
                    this.toolsService.openSnackBar('error', 'Erreur lors de la mise à jour.');
                }
            });
    }

      validerRemboursement():void{
             this.dialog.open(ConfirmationDialogComponent, {
                        data: {
                            title: "Vous allez rembourser la demande",
                            message: 'Etes vous certain de vouloir rembourser cette demande pour l\'adresse : '
                            + '\n' + this.params.data.adresse + '\n' +' et le bénéficiare : '
                            + this.params.data.beneficiaire+' ?',
                            btnOkText: "Valider",
                            btnCancelText: "Annuler",
                        }
                    }).afterClosed().subscribe((confirm: boolean) => {
                        if (confirm) {
                            this.rembourser()
                        }
                    })

        }


        validerMaj(){
             this.dialog.open(ConfirmationDialogComponent, {
                        data: {
                            title: "Vous allez mettre à jour la demande la demande",
                            message: "Etes vous certain de vouloir mettre à jour cette demande ?",
                            btnOkText: "Valider",
                            btnCancelText: "Annuler",
                        }
                    }).afterClosed().subscribe((confirm: boolean) => {
                        if (confirm) {
                            this.maj()
                        }
                    })
        }
}
