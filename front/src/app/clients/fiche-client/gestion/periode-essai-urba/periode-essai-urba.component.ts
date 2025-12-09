import {Component, Input, OnInit, signal, WritableSignal} from '@angular/core';
import {NgIf} from "@angular/common";
import {MatDatepicker, MatDatepickerInput, MatDatepickerToggle} from "@angular/material/datepicker";
import {MatExpansionPanel, MatExpansionPanelHeader} from "@angular/material/expansion";
import {MatFormField, MatHint, MatLabel, MatSuffix} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {FormControl, ReactiveFormsModule, Validators} from "@angular/forms";
import {PeriodeEssaiUrbaService} from "./services/periode-essai-urba.service";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";
import { ToolsService } from '../../../../shared/services/tools/tools.service';

@Component({
    selector: 'app-periode-essai-urba',
    standalone: true,
    imports: [
        MatDatepicker,
        MatDatepickerInput,
        MatDatepickerToggle,
        MatExpansionPanel,
        MatExpansionPanelHeader,
        MatFormField,
        MatHint,
        MatInput,
        MatLabel,
        MatSuffix,
        NgIf,
        ReactiveFormsModule,
        LoaderLogoComponent
    ],
    templateUrl: './periode-essai-urba.component.html',
    styleUrl: './periode-essai-urba.component.sass'
})
export class PeriodeEssaiUrbaComponent implements OnInit {
    @Input() client!: any;
    isPeriodeEssaiUrba!: boolean;
    dateFinPeriodeEssaiUrba!: Date;
    jourRestantsPeriodeEssaiUrba!: Number | string;
    minDate: Date = new Date();
    maxDate: Date = new Date(Date.now() + 90 * 24 * 60 * 60 * 1000)
    newDateExpiratonPeriodeEssaiUrba: FormControl = new FormControl(null, [Validators.required]);
    loadingNouvelleDateExpirationUrba: WritableSignal<boolean> = signal(false)

    constructor(private periodeEssaiService: PeriodeEssaiUrbaService, private toolsService:ToolsService) {
    }

    ngOnInit() {
        this.isPeriodeEssaiUrba = this.client.etude.periode_gratuite_urba
        this.dateFinPeriodeEssaiUrba = new Date(this.client.etude.date_fin_periode_gratuite_urba)
        if (this.isPeriodeEssaiUrba) {
            this.jourRestantsPeriodeEssaiUrba = this.calculJoursRestantsPeriodeEssai(this.dateFinPeriodeEssaiUrba)
        }
    }

    calculJoursRestantsPeriodeEssai(date: Date): number | string {
        const today = new Date();
        const datediff = date.getTime() - today.getTime();
        const dateDiffEnJours = (datediff / (24 * 60 * 60 * 1000))
        if (dateDiffEnJours > -1 && dateDiffEnJours <= 1) {
            return "aujourd'hui"
        } else {
            return (Math.ceil(datediff / (24 * 60 * 60 * 1000)))
        }
    }

    sendNouvelleDateExpirationUrba() {
        this.loadingNouvelleDateExpirationUrba.set(true)
        this.periodeEssaiService.sendNouvelleDateExpirationUrba(this.newDateExpiratonPeriodeEssaiUrba.value, this.client.etude.id).subscribe({
            next: (res: any) => {
                this.loadingNouvelleDateExpirationUrba.set(false)
                if (res.success) {
                    this.toolsService.openSnackBar('success', 'Changement effectué')
                    this.effectuerLaModificationVisuelle()

                }
            },
            error: (err: Error) => {
                this.loadingNouvelleDateExpirationUrba.set(false)
                this.toolsService.openSnackBar('error', 'Merci de contacter Benji')

            }
        })
    }

    effectuerLaModificationVisuelle() {
        this.isPeriodeEssaiUrba = true
        this.jourRestantsPeriodeEssaiUrba = this.calculJoursRestantsPeriodeEssai(this.newDateExpiratonPeriodeEssaiUrba.value)
        this.dateFinPeriodeEssaiUrba = this.newDateExpiratonPeriodeEssaiUrba.value
    }
}
