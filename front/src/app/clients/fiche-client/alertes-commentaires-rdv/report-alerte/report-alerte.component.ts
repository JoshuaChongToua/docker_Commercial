import {Component, Inject, OnInit, WritableSignal} from '@angular/core';
import {MAT_DIALOG_DATA, MatDialog} from "@angular/material/dialog";
import {MatFormField, MatLabel, MatSuffix} from "@angular/material/form-field";
import {AlertesCommentairesRdvService} from "../services/alertes-commentaires-rdv.service";
import {FormControl, ReactiveFormsModule} from "@angular/forms";
import {MatInput} from "@angular/material/input";
import {MatIcon} from "@angular/material/icon";
import {DatePipe, NgIf} from "@angular/common";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";

@Component({
    selector: 'app-report-alerte',
    standalone: true,
    imports: [
        MatFormField,
        ReactiveFormsModule,
        MatInput,
        MatIcon,
        MatSuffix,
        NgIf,
        MatLabel,
        LoaderLogoComponent,
        DatePipe
    ],
    templateUrl: './report-alerte.component.html',
    styleUrl: './report-alerte.component.sass'
})
export class ReportAlerteComponent implements OnInit {

    constructor(@Inject(MAT_DIALOG_DATA) public data: any, private alerteCommentaireRdvServices: AlertesCommentairesRdvService, private dialog: MatDialog) {
        this.context = this.data.contextChargement;
    }

    context !: string
    isFirefox = navigator.userAgent.toLowerCase().includes("firefox");
    today: string = new Date().toISOString().split("T")[0]

    dateReportAlerteForm: FormControl = this.alerteCommentaireRdvServices.dateReportAlerteForm;
    sendingDateReport: WritableSignal<boolean> = this.alerteCommentaireRdvServices.sendingDateReport;

    ngOnInit(): void {
    }


    closeModal() {
        this.dialog.closeAll()
    }

    openCalendar(debut: string) {
        const elem = document.getElementById('date_report') as HTMLInputElement
        elem.showPicker()
    }

    sendDateReportAlerte(idAlerte: number) {
        const clientId = this.data.alerte.id_client ?? this.data.alerte.prospect_id;
        const plateforme = this.data.alerte.plateforme_client
        this.alerteCommentaireRdvServices.sendDateReportAlerte(idAlerte, clientId, plateforme, this.context)
    }
}
