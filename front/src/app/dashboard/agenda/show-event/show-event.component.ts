import {Component, Inject, Input, OnInit, signal, WritableSignal} from '@angular/core';
import {DatePipe, NgClass, NgIf} from "@angular/common";
import {FormsModule, ReactiveFormsModule} from "@angular/forms";
import {LoaderLogoComponent} from "../../../shared/components/loader-logo/loader-logo.component";
import {MAT_DIALOG_DATA, MatDialog} from "@angular/material/dialog";
import {EditEventComponent} from "../edit-event/edit-event.component";
import {ShowEventService} from "./services/show-event.service";
import {EditEventService} from "../edit-event/services/edit-event.service";

@Component({
    selector: 'app-show-event',
    standalone: true,
    imports: [
        FormsModule,
        LoaderLogoComponent,
        NgIf,
        ReactiveFormsModule,
        EditEventComponent,
        NgClass
    ],
    templateUrl: './show-event.component.html',
    styleUrl: './show-event.component.sass'
})
export class ShowEventComponent implements OnInit {

    @Input() contextChargement!: string

    constructor(private showEventService: ShowEventService, @Inject(MAT_DIALOG_DATA) public data: any, private dialog: MatDialog, private editEventService: EditEventService) {
    }

    context!: 'rdv' | 'commentaires';
    mode: WritableSignal<'show' | 'edit'> = signal('show')

    infosContactClient: WritableSignal<any> = this.showEventService.infosContactClient
    loadingInfosContact: WritableSignal<boolean> = this.showEventService.loadingInfosContact
    sendingMasquerLoading: WritableSignal<boolean> = this.showEventService.sendingMasquerLoading


    ngOnInit(): void {
        this.getInfosClient()
        if (this.data.root_data) {
            this.context = this.data.type
        }
        this.contextChargement = this.data.contextChargement
    }

    getInfosClient() {
        if (this.data.root_data.prospect_id) {
            this.showEventService.getInfosClient(this.data.root_data.prospect_id, this.data.root_data.plateforme_client.libelle, true)
        } else {
            this.showEventService.getInfosClient(this.data.root_data.id_client, this.data.root_data.plateforme_client.libelle)
        }
    }

    closeModal() {
        this.dialog.closeAll()
    }

    switchToEditMode() {
        this.mode.set('edit')
    }

    switchToShowMode() {
        this.mode.set('show')
    }

    convertTime(time: any) {
        return (new Date(time).toLocaleTimeString('fr-FR', {
            timeZone: 'UTC',
            hour: '2-digit',
            minute: '2-digit'
        }))
    }

    masquerEvent(event: any) {
        this.showEventService.masquerEvent(event)
    }

}
