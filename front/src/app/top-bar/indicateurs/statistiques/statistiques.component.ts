import {Component, effect, Input, OnDestroy, OnInit, WritableSignal} from '@angular/core';
import {StatistiquesService} from "./services/statistiques.service";
import {DecimalPipe, NgClass} from "@angular/common";

@Component({
    selector: 'app-statistiques',
    standalone: true,
    imports: [
        NgClass,
        DecimalPipe
    ],
    templateUrl: './statistiques.component.html',
    styleUrl: './statistiques.component.sass'
})
export class StatistiquesComponent implements OnInit, OnDestroy {

    constructor(private statistiquesService: StatistiquesService) {
        effect(() => {
            if (this.statistiquesService.clickOnStatsSignalPeriod() === null) {
                this.selectedIndex = null
            }
        });
    }

    @Input() type !: string;


    todayValue: WritableSignal<number> = this.statistiquesService.todayValue
    rapportJ1Nb: WritableSignal<number> = this.statistiquesService.rapportJ1Value
    rapportJ1Amount: WritableSignal<number> = this.statistiquesService.rapportJ1Amount
    rapportJ1Percent: WritableSignal<number> = this.statistiquesService.rapportJ1Percent

    weekValue: WritableSignal<number> = this.statistiquesService.weekValue
    rapportS1Nb: WritableSignal<number> = this.statistiquesService.rapportS1Value
    rapportS1Amount: WritableSignal<number> = this.statistiquesService.rapportS1Amount
    rapportS1Percent: WritableSignal<number> = this.statistiquesService.rapportS1Percent

    monthValue: WritableSignal<number> = this.statistiquesService.monthValue
    rapportM1Nb: WritableSignal<number> = this.statistiquesService.rapportM1Value
    rapportM1Amount: WritableSignal<number> = this.statistiquesService.rapportM1Amount
    rapportM1Percent: WritableSignal<number> = this.statistiquesService.rapportM1Percent

    yearValue: WritableSignal<number> = this.statistiquesService.yearValue
    rapportN1Nb: WritableSignal<number> = this.statistiquesService.rapportN1Value
    rapportN1Amount: WritableSignal<number> = this.statistiquesService.rapportN1Amount
    rapportN1Percent: WritableSignal<number> = this.statistiquesService.rapportN1Percent

    packPercent: WritableSignal<number> = this.statistiquesService.packPercent
    abonnementPercent: WritableSignal<number> = this.statistiquesService.abonnementPercent

    endIn2Days: WritableSignal<number> = this.statistiquesService.endIn2Days

    selectedIndex: number | null = null;

    displayMode: 'percent' | 'number' | 'amount' = 'percent';

    interval: any;

    stats: any = []

    ngOnInit(): void {
        this.statistiquesService.typePage = this.type
        this.statistiquesService.getStatistiquesAchats()
        if (this.type !== "echecs") {
            this.interval = setInterval(() => {
                if (this.displayMode === 'percent') {
                    this.displayMode = 'number';
                } else if (this.displayMode === 'number' && this.type === "achats") {
                    this.displayMode = 'amount';
                } else {
                    this.displayMode = 'percent';
                }
            }, 3000);
        }
        if (this.type !== "essais") {
            this.stats = [
                {
                    label: "Aujourd'hui",
                    ref: "today",
                    type: this.type,
                    value: this.todayValue,
                    rapportNb: this.rapportJ1Nb,
                    rapportAmount: this.rapportJ1Amount,
                    rapportPercent: this.rapportJ1Percent,
                    rapportLabel: "Rapport J-1"
                },
                {
                    label: "Cette semaine",
                    ref: "week",
                    type: this.type,
                    value: this.weekValue,
                    rapportNb: this.rapportS1Nb,
                    rapportAmount: this.rapportS1Amount,
                    rapportPercent: this.rapportS1Percent,
                    rapportLabel: "Rapport S-1"
                },
                {
                    label: "Ce mois-ci",
                    ref: "month",
                    type: this.type,
                    value: this.monthValue,
                    rapportNb: this.rapportM1Nb,
                    rapportAmount: this.rapportM1Amount,
                    rapportPercent: this.rapportM1Percent,
                    rapportLabel: "Rapport M-1"
                },
                {
                    label: "Cette année",
                    ref: "year",
                    type: this.type,
                    value: this.yearValue,
                    rapportNb: this.rapportN1Nb,
                    rapportAmount: this.rapportN1Amount,
                    rapportPercent: this.rapportN1Percent,
                    rapportLabel: "Rapport N-1"
                }
            ];
        } else {
            this.stats = [
                {
                    label: "En cours",
                    ref: "today",
                    type: this.type,
                    value: this.todayValue,
                    rapportNb: this.rapportJ1Nb,
                    rapportAmount: this.rapportJ1Amount,
                    rapportPercent: this.rapportJ1Percent,
                    rapportLabel: "Rapport J-1"
                },
                {
                    label: "Ce mois-ci",
                    ref: "month",
                    type: this.type,
                    value: this.monthValue,
                    rapportNb: this.rapportM1Nb,
                    rapportAmount: this.rapportM1Amount,
                    rapportPercent: this.rapportM1Percent,
                    rapportLabel: "Rapport M-1"
                },
                {
                    label: "Fin dans -2 jours",
                    ref: "endIn2Days",
                    type: this.type,
                    value: this.endIn2Days,
                    rapportNb: this.rapportS1Nb,
                    rapportAmount: this.rapportS1Amount,
                    rapportPercent: this.rapportS1Percent,
                    rapportLabel: "Rapport S-1"
                },
            ];
        }
    }

    ngOnDestroy() {
        clearInterval(this.interval);
        this.resetData()
    }

    getFormattedRapport(value: number, amount: number, percentValue: number) {
        switch (this.displayMode) {
            case 'percent':
                return (percentValue >= 0 ? '+' : '') + percentValue + '%';
            case 'number':
                return (value >= 0 ? '+' : '') + value + " " + this.type;
            case 'amount' :
                return (amount >= 0 ? '+' : '') + amount + ' €';
            default:
                return (value >= 0 ? '+' : '') + value + " " + this.type;
        }
    }

    getRapportClass(value: number, amount: number, percentValue: number): string {
        switch (this.displayMode) {
            case 'number':
                return value < 0 ? 'stat-rapport down' : 'stat-rapport';
            case 'amount':
                return amount < 0 ? 'stat-rapport down' : 'stat-rapport';
            case 'percent':
                return percentValue < 0 ? 'stat-rapport down' : 'stat-rapport';
            default:
                return 'stat-rapport';
        }
    }

    getCurrentRapportValue(nb: number, amount: number, percent: number): number {
        switch (this.displayMode) {
            case 'number':
                return nb;
            case 'amount':
                return amount;
            case 'percent':
                return percent;
            default:
                return 0;
        }
    }

    resetData() {
        this.todayValue.set(0)
        this.rapportJ1Nb.set(0)
        this.rapportJ1Amount.set(0)
        this.rapportJ1Percent.set(0)
        this.weekValue.set(0)
        this.rapportS1Nb.set(0)
        this.rapportS1Amount.set(0)
        this.rapportS1Percent.set(0)
        this.monthValue.set(0)
        this.rapportM1Nb.set(0)
        this.rapportM1Amount.set(0)
        this.rapportM1Percent.set(0)
        this.yearValue.set(0)
        this.rapportN1Nb.set(0)
        this.rapportN1Amount.set(0)
        this.rapportN1Percent.set(0)
        this.packPercent.set(0)
        this.abonnementPercent.set(0)
    }

    toggleClass(index: number) {
        this.selectedIndex = index;
    }

    getClass(index: number) {
        if (this.selectedIndex === index) {
            return this.type === "achats" ? 'five-bloc selected' : 'min-bloc selected';
        }
        return this.type === "achats" ? 'five-bloc' : 'min-bloc';
    }

    search(stat: any) {
        this.statistiquesService.clickOnStatsSignalPeriod.set(null);
        this.statistiquesService.clickOnStatsSignalPeriod.set(stat.ref)
        this.statistiquesService.label.set(stat.label)
    }


}
