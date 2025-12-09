import {Injectable, signal, WritableSignal} from '@angular/core';
import {environment} from "../../../../../environment/environment";
import {HttpClient} from "@angular/common/http";

@Injectable({
    providedIn: 'root'
})
export class StatistiquesService {

    constructor(private http: HttpClient) {
    }

    typePage: string = "";

    clickOnStatsSignalPeriod: WritableSignal<string | null> = signal("")
    label: WritableSignal<string | null> = signal("")

    todayValue: WritableSignal<number> = signal(0)
    rapportJ1Value: WritableSignal<number> = signal(0)
    rapportJ1Amount: WritableSignal<number> = signal(0)
    rapportJ1Percent: WritableSignal<number> = signal(0)

    weekValue: WritableSignal<number> = signal(0)
    rapportS1Value: WritableSignal<number> = signal(0)
    rapportS1Amount: WritableSignal<number> = signal(0)
    rapportS1Percent: WritableSignal<number> = signal(0)

    monthValue: WritableSignal<number> = signal(0)
    rapportM1Value: WritableSignal<number> = signal(0)
    rapportM1Amount: WritableSignal<number> = signal(0)
    rapportM1Percent: WritableSignal<number> = signal(0)

    yearValue: WritableSignal<number> = signal(0)
    rapportN1Value: WritableSignal<number> = signal(0)
    rapportN1Amount: WritableSignal<number> = signal(0)
    rapportN1Percent: WritableSignal<number> = signal(0)

    packPercent: WritableSignal<number> = signal(0)
    abonnementPercent: WritableSignal<number> = signal(0)

    endIn2Days: WritableSignal<number> = signal(0)

    periods = [
        {
            value: this.todayValue,
            nb: this.rapportJ1Value,
            percent: this.rapportJ1Percent,
            euro: this.rapportJ1Amount,
            current: 'today',
            previous: 'yesterday',
            currentAmount: 'todayAmount',
            previousAmount: 'yesterdayAmount',
        },
        {
            value: this.weekValue,
            nb: this.rapportS1Value,
            percent: this.rapportS1Percent,
            euro: this.rapportS1Amount,
            current: 'week',
            previous: 'lastWeek',
            currentAmount: 'weekAmount',
            previousAmount: 'lastWeekAmount'
        },
        {
            value: this.monthValue,
            nb: this.rapportM1Value,
            percent: this.rapportM1Percent,
            euro: this.rapportM1Amount,
            current: 'month',
            previous: 'lastMonth',
            currentAmount: 'monthAmount',
            previousAmount: 'lastMonthAmount',
        },
        {
            value: this.yearValue,
            nb: this.rapportN1Value,
            euro: this.rapportN1Amount,
            percent: this.rapportN1Percent,
            current: 'year',
            previous: 'lastYear',
            currentAmount: 'yearAmount',
            previousAmount: 'lastYearAmount',
        }
    ];

    getStatistiquesAchats() {
        this.http.get(environment.apiNotURL + '/commercial/getStatistiques/' + this.typePage).subscribe({
            next: (result: any) => {
                this.periods.forEach(p => {
                    const currentValue = Number(result[p.current]);
                    const previousValue = Number(result[p.previous]);
                    p.value.set(currentValue);

                    const nbAchats = currentValue - previousValue;
                    p.nb.set(nbAchats);

                    let percent = 0;
                    if (previousValue === 0) {
                        percent = currentValue > 0 ? 100 : 0;
                    } else {
                        percent = (nbAchats / previousValue) * 100;
                    }
                    p.percent.set(Number(percent.toFixed(2)));

                    if (this.typePage === "achats") {
                        const currentAmount = Number(result[p.currentAmount]);
                        const previousAmount = Number(result[p.previousAmount]);
                        const euro = currentAmount - previousAmount;
                        p.euro.set(Number(euro.toFixed(2)));
                    }
                });

                if (this.typePage === "achats") {
                    const total = Number(result['packAmount']) + Number(result['abonnementAmount']);
                    const packPercent = total > 0 ? (result['packAmount'] / total) * 100 : 0;
                    const aboPercent = total > 0 ? (result['abonnementAmount'] / total) * 100 : 0;

                    this.packPercent.set(Number(packPercent.toFixed(2)));
                    this.abonnementPercent.set(Number(aboPercent.toFixed(2)));
                }

                if (this.typePage === "essais") {
                    this.endIn2Days.set(result['endIn2Days']);
                }
            },
            error: (err) => {
                console.log(err);
            }
        })
    }

}
