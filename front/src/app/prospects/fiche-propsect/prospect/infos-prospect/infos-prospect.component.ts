import {Component, EventEmitter, Input, OnInit, Output, signal, WritableSignal} from '@angular/core';
import {AsyncPipe} from "@angular/common";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";
import {SortieNumTelPipe} from "../../../../shared/custom_pipes/sortieNumTel/sortie-num-tel.pipe";
import {TrimPipe} from "../../../../shared/custom_pipes/trim/trim.pipe";
import {InfosProspectService} from "./services/infos-prospect.service";
import {InfosClientService} from "../../../../clients/fiche-client/client/infos-client/services/infos-client.service";
import {map} from "rxjs";

@Component({
    selector: 'app-infos-prospect',
    standalone: true,
    imports: [
        AsyncPipe,
        LoaderLogoComponent,
        SortieNumTelPipe,
        TrimPipe
    ],
    templateUrl: './infos-prospect.component.html',
    styleUrl: './infos-prospect.component.sass'
})
export class InfosProspectComponent implements OnInit {

    @Input() prospect: any
    @Output() switchMode = new EventEmitter();

    constructor(private infosProspectService: InfosProspectService, private infosClientService: InfosClientService) {
    }

    infosProspect$ = this.infosProspectService.infosProspect$;
    infosListeFormesJuridiques$ = this.infosProspectService.infosListeFormesJuridiques$;
    loadingInfosProspect: WritableSignal<boolean> = this.infosProspectService.loadingInfosProspect

    civilites: { [key: number]: string } = {
        1: 'Monsieur',
        2: 'Madame',
        3: 'Maître'
    };

    ngOnInit(): void {
        this.infosProspectService.getInfosProspect(this.prospect.id)
        this.infosProspectService.getListeFormeJuridique()

        this.handleFormeJuridique()

    }

    switchToEditMode() {
        this.switchMode.emit(true);
    }

    handleFormeJuridique() {
        this.infosListeFormesJuridiques$.subscribe(e => {
            if (e) {
                this.infosProspect$.pipe(map((value: any) => {
                    if (value) {
                        const fj = e.find((v: any) => v.id == value.forme_juridique);
                        value.libelle_forme_juridique = fj?.libelle
                    }
                })).subscribe()
            }
        })
    }


}
