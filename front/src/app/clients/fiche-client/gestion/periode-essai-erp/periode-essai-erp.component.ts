import {Component, Input, OnInit, signal, WritableSignal} from '@angular/core';
import {DatePipe, NgIf} from "@angular/common";
import {MatFormField, MatHint, MatLabel, MatSuffix} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {MatDatepicker, MatDatepickerInput, MatDatepickerToggle} from "@angular/material/datepicker";
import {MatExpansionPanel, MatExpansionPanelHeader} from "@angular/material/expansion";
import {FormControl, ReactiveFormsModule, Validators} from "@angular/forms";
import {PeriodeEssaiErpService} from "./services/periode-essai-erp.service";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";
import { ToolsService } from '../../../../shared/services/tools/tools.service';

@Component({
    selector: 'app-periode-essai-erp',
    standalone: true,
    imports: [
        DatePipe,
        MatFormField,
        MatLabel,
        MatInput,
        MatHint,
        MatSuffix,
        MatDatepickerInput,
        MatDatepickerToggle,
        MatDatepicker,
        MatExpansionPanel,
        MatExpansionPanelHeader,
        NgIf,
        ReactiveFormsModule,
        LoaderLogoComponent
    ],
    templateUrl: './periode-essai-erp.component.html',
    styleUrl: './periode-essai-erp.component.sass'
})
export class PeriodeEssaiErpComponent implements OnInit {

    constructor(private periodeEssaiService: PeriodeEssaiErpService, private toolsService : ToolsService) {
    }

    @Input() client!: any;
    isPeriodeEssaiErp!: boolean;
    dateFinPeriodeEssaiErp!: Date;
    jourRestantsPeriodeEssaiErp!: Number | string;
    minDate: Date = new Date();
    maxDate: Date = new Date(Date.now() + 90 * 24 * 60 * 60 * 1000)
    newDateExpiratonPeriodeEssaiErp: FormControl = new FormControl(null, [Validators.required]);
    loadingNouvelleDateExpirationErp: WritableSignal<boolean> = signal(false);

    ngOnInit() {
        this.isPeriodeEssaiErp = this.client.etude.periode_gratuite_erp
        this.dateFinPeriodeEssaiErp = new Date(this.client.etude.date_fin_periode_gratuite_erp)
        if (this.isPeriodeEssaiErp) {
            this.jourRestantsPeriodeEssaiErp = this.calculJoursRestantsPeriodeEssai(this.dateFinPeriodeEssaiErp)
        }
    }

    calculJoursRestantsPeriodeEssai(date: Date): number | string {
        const today = new Date();
        today.setHours(0, 0, 0)
        const datediff = date.getTime() - today.getTime();
        const dateDiffEnJours = datediff / (24 * 60 * 60 * 1000)

        if (dateDiffEnJours > -1 && dateDiffEnJours <= 1) {
            return "aujourd'hui"
        } else {
            return Math.floor(datediff / (24 * 60 * 60 * 1000))
        }
    }

    sendNouvelleDateExpirationErp() {
        this.periodeEssaiService.sendNouvelleDateExpirationErp(this.newDateExpiratonPeriodeEssaiErp.value, this.client.etude.id).subscribe({
            next: (res: any) => {
                this.loadingNouvelleDateExpirationErp.set(false)
                if (res.success) {
                    this.toolsService.openSnackBar('success', 'Changement effectué')
                   
                    this.effectuerLaModificationVisuelle()
                }
            },
            error: (err: Error) => {
                this.loadingNouvelleDateExpirationErp.set(false)
                this.toolsService.openSnackBar('error', 'Merci de contacter Benji')
             
            }
        })
    }

    effectuerLaModificationVisuelle() {
        this.isPeriodeEssaiErp = true
        this.jourRestantsPeriodeEssaiErp = this.calculJoursRestantsPeriodeEssai(this.newDateExpiratonPeriodeEssaiErp.value)
        this.dateFinPeriodeEssaiErp = this.newDateExpiratonPeriodeEssaiErp.value
    }
}
