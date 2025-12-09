import {Component, EventEmitter, Input, OnInit, Output, WritableSignal} from '@angular/core';
import {InfosClientService} from "./services/infos-client.service";
import {Observable} from "rxjs";
import {AsyncPipe} from "@angular/common";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";
import {TrimPipe} from "../../../../shared/custom_pipes/trim/trim.pipe";
import {SortieNumTelPipe} from "../../../../shared/custom_pipes/sortieNumTel/sortie-num-tel.pipe";
import {
    InfosProspectService
} from "../../../../prospects/fiche-propsect/prospect/infos-prospect/services/infos-prospect.service";

@Component({
    selector: 'app-infos-client',
    standalone: true,
    imports: [
        AsyncPipe,
        LoaderLogoComponent,
        TrimPipe,
        SortieNumTelPipe,
    ],
    templateUrl: './infos-client.component.html',
    styleUrl: './infos-client.component.sass'
})
export class InfosClientComponent implements OnInit {


    constructor(private infosClientService: InfosClientService) {
    }

    @Input() client!: any;
    @Output() switchMode = new EventEmitter();
    infosClient$: Observable<any> = this.infosClientService.infosClient$;
    loadingInfosClient: WritableSignal<boolean> = this.infosClientService.loadingInfosClient

    ngOnInit() {
        this.infosClientService.getInfosClient(this.client.etude.id, this.client.plateforme);
        this.infosClient$.subscribe(e => console.log(e))
    }

    switchToEditMode() {
        this.switchMode.emit(true);
    }

}
