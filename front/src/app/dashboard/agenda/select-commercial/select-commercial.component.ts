import {Component, OnInit, signal, ViewEncapsulation, WritableSignal} from '@angular/core';
import {MatFormField, MatLabel} from "@angular/material/form-field";
import {MatOption} from "@angular/material/autocomplete";
import {MatSelect} from "@angular/material/select";
import {AsyncPipe} from "@angular/common";
import {ReactiveFormsModule} from "@angular/forms";
import {InfosClientService} from "../../../clients/fiche-client/client/infos-client/services/infos-client.service";
import {Observable, Subscription} from "rxjs";
import {AgendaService} from "../services/agenda.service";
import {LoginService} from "../../../login/services/login-service.service";

@Component({
  selector: 'app-select-commercial',
  standalone: true,
    imports: [
        MatFormField,
        MatLabel,
        MatOption,
        MatSelect,
        ReactiveFormsModule,
        AsyncPipe
    ],
  templateUrl: './select-commercial.component.html',
  styleUrl: './select-commercial.component.sass',
  encapsulation: ViewEncapsulation.None,
})
export class SelectCommercialComponent implements OnInit {

    constructor( private infosClientService: InfosClientService, private agendaService: AgendaService, private loginService: LoginService) { }


    infosAllCommerciaux$: Observable<any> = this.infosClientService.infosAllCommerciaux$
    commercialConnected: WritableSignal<any> = signal(null)
    subscriptionEvents !: Subscription;

    ngOnInit(): void {
        this.infosClientService.getInfosAllCommerciaux()

        this.commercialConnected.set(this.loginService._userConnected$.getValue()?.id)
        if (!this.commercialConnected()) {
            this.subscriptionEvents = this.loginService.userConnected$.subscribe(userConnected => {
                this.commercialConnected.set(userConnected)
            })
        }
    }

    onSelectCommercial(selectedId: number) {
        this.agendaService.commercialSelect.set(selectedId)
    }
}
