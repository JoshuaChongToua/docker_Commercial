import {Component, OnInit} from '@angular/core';
import {TransfertProspectToClientService} from "./services/transfert-prospect-to-client.service";
import {MatDialog} from "@angular/material/dialog";
import {
    ConfirmationDialogComponent
} from "../../../../shared/components/confirmation-dialog/confirmation-dialog.component";
import {NgClass} from "@angular/common";
import {FormGroup} from "@angular/forms";
import {AlerteMessageComponent} from "../../../../shared/components/alerte-message/alerte-message.component";
import {InfosProspectService} from "../infos-prospect/services/infos-prospect.service";
import {EtatTransfertComponent} from "./etat-transfert/etat-transfert.component";

@Component({
    selector: 'app-transfert-prospect-to-client',
    standalone: true,
    imports: [
        NgClass
    ],
    templateUrl: './transfert-prospect-to-client.component.html',
    styleUrl: './transfert-prospect-to-client.component.sass'
})
export class TransfertProspectToClientComponent implements OnInit {

    constructor(private transfertProspectToClientService: TransfertProspectToClientService, private dialog: MatDialog, private infosProspectService: InfosProspectService) {
    }

    prospectToClientForm: FormGroup = this.transfertProspectToClientService.prospectToClientForm
    tableauDesChampsInvalidOuManquant: string[] = []
    infoProspect$ = this.infosProspectService.infosProspect$
    prospect!: any

    currentExecutedTask = this.transfertProspectToClientService.currentExecutedTask
    progression = this.transfertProspectToClientService.progression

    ngOnInit() {
        this.fillForm()
    }


    openConfirm(context: 'convertir' | 'associer') {
        this.transfertProspectToClientService.crpcenControl.reset()
        const title = context == 'convertir' ? 'Conversion du prospect en client' : 'Association du prospect à une entité cliente existante'
        const message = context == 'convertir' ? 'Êtes vous certains de vouloir convertir ce prospect en client ?' : 'Êtes vous certains de vouloir associer ce prospect à une entité cliente existante ?'

        if (this.prospectToClientForm.valid) {
            this.dialog.open(ConfirmationDialogComponent, {
                data: {
                    title: title,
                    message: message,
                    btnOkText: context,
                    btnCancelText: "Annuler",
                    crpcen: context === "associer",
                }

            }).afterClosed().subscribe((confirmed) => {
                if (confirmed) {
                    this.progression.set(20)
                    this.currentExecutedTask.set("Début du transfert prospect en client...")
                    this.transformToClient(context === 'associer')
                }
            })
        } else {
            this.dialog.open(AlerteMessageComponent, {
                data: {
                    'erreurs': this.tableauDesChampsInvalidOuManquant,
                    'title': 'Prospect invalide',
                    'message': 'Merci de remplir/corriger les champs suivants pour pouvoir convertir ce prospect en client.',
                    'btnCloseText': 'J\'ai compris',
                },
                maxHeight: '95vh'
            })
        }
    }

    fillForm() {

        this.infoProspect$.subscribe(prospect => {
            if (prospect) {
                console.log(prospect)
                this.prospect = prospect
                this.prospectToClientForm.get('id')?.patchValue(prospect.id)
                this.prospectToClientForm.get('crpcen')?.patchValue(prospect.crpcen)
                this.prospectToClientForm.get('plateforme')?.patchValue(prospect.plateforme.id)
                this.prospectToClientForm.get('societe')?.patchValue(prospect.societe)
                this.prospectToClientForm.get('siren')?.patchValue(prospect.siren)
                this.prospectToClientForm.get('civilite')?.patchValue(prospect.civilite)
                this.prospectToClientForm.get('nom')?.patchValue(prospect.nom_dirigeant)
                this.prospectToClientForm.get('prenom')?.patchValue(prospect.prenom_dirigeant)
                this.prospectToClientForm.get('email')?.patchValue(prospect.email)
                this.prospectToClientForm.get('telephone')?.patchValue(prospect.telephone)
                this.prospectToClientForm.get('adresse')?.patchValue(prospect.adresse)
                this.prospectToClientForm.get('cp')?.patchValue(prospect.cp)
                this.prospectToClientForm.get('ville')?.patchValue(prospect.ville)
                this.prospectToClientForm.get('forme_juridique')?.patchValue(prospect.forme_juridique)
                this.prospectToClientForm.get('logiciel')?.patchValue(prospect.logiciel)
                this.prospectToClientForm.get('forme_juridique')?.patchValue(prospect.forme_juridique)

                this.tableauDesChampsInvalidOuManquant = []

                for (const [key, value] of Object.entries(this.prospectToClientForm.controls)) {
                    if (value.status == 'INVALID') {
                        this.tableauDesChampsInvalidOuManquant.push(key)
                    }
                }
            }
        })
    }

    transformToClient(associer: boolean) {
        this.dialog.open(EtatTransfertComponent, {
            data: {
                plateforme: this.prospect.plateforme,
                idProspect: this.prospect.id,
            },
            maxHeight: '95vh',
            minWidth: '600px'
        })
        if (associer) {
            this.transfertProspectToClientService.transformToClient(this.prospect.id)
        } else {
            this.transfertProspectToClientService.transformToClient(this.prospect.id, true)
        }
    }
}
