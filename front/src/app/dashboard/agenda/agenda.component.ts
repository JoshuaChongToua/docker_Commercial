import {
    ChangeDetectorRef,
    Component, effect, OnDestroy,
    OnInit,
    signal,
    ViewChild,
    ViewContainerRef,
    ViewEncapsulation,
    WritableSignal
} from '@angular/core';
import {CalendarOptions, DateSelectArg, EventApi, EventClickArg, EventInput} from "@fullcalendar/core";
import interactionPlugin from "@fullcalendar/interaction";
import dayGridPlugin from "@fullcalendar/daygrid";
import {FullCalendarComponent, FullCalendarModule} from "@fullcalendar/angular";
import {CommonModule} from "@angular/common";
import frLocale from "@fullcalendar/core/locales/fr";
import timeGridPlugin from '@fullcalendar/timegrid';
import listPlugin from '@fullcalendar/list';
import {MatDialog} from "@angular/material/dialog";
import {AgendaService} from "./services/agenda.service";
import {LoginService} from "../../login/services/login-service.service";
import {formateDateTimePourFullCalendar} from "../../shared/functions/formateDateFullCalendar";
import {ShowEventComponent} from "./show-event/show-event.component";
import {Observable, Subscription} from "rxjs";
import {ReactiveFormsModule} from "@angular/forms";
import {SelectCommercialComponent} from "./select-commercial/select-commercial.component";
import {AddEventComponent} from "./add-event/add-event.component";

@Component({
    selector: 'app-agenda',
    standalone: true,
    imports: [
        CommonModule,
        FullCalendarModule,
        ReactiveFormsModule,
        SelectCommercialComponent,
    ],
    templateUrl: './agenda.component.html',
    styleUrl: './agenda.component.sass',
    encapsulation: ViewEncapsulation.None
})
export class AgendaComponent implements OnInit, OnDestroy {


    constructor(private agendaService: AgendaService, private loginService: LoginService, private changeDetector: ChangeDetectorRef, private dialog: MatDialog, private vcr: ViewContainerRef) {
        let commercialSelectedId: number | null = null
        effect(() => {
            const id = this.agendaService.commercialSelect();
            if (id !== null && id !== commercialSelectedId) {
                commercialSelectedId = id;
                this.agendaService.getEventsForCurrentUser(id);
                this.fillAgenda();
            }

            if (this.userConnected()?.roles.includes('ROLE_RESPONSABLE_COMMERCIAL')) {
                this.isResponsable.set(true);
            }
        }, {allowSignalWrites: true});
    }

    @ViewChild('calendar') calendarComponent!: FullCalendarComponent;

    display: boolean = false
    eventAgenda: WritableSignal<EventInput> = signal([])

    liste_event: Observable<any> = this.agendaService.liste_event$
    events!: any
    currentCalendarView: string = 'timeGridWeek'

    userConnected: WritableSignal<any> = signal(null)
    isResponsable: WritableSignal<boolean> = signal(false)

    headerToolbar = {
        left: 'prev,next today', //addRdv
        center: 'title',
        right: 'timeGridDay,timeGridWeek,dayGridMonth'
    }

    ngOnInit() {

        //permet d'afficher plus convenablement le calendrier
        setTimeout(() => {
            this.display = true
        }, 100)

        this.getCommercialConnecte()

        this.liste_event.subscribe((events: any) => {
            if (events) {
                this.events = events
                this.fillAgenda()
            }
        })
    }

    calendarOptions: WritableSignal<CalendarOptions> = signal<CalendarOptions>({
        plugins: [
            interactionPlugin,
            timeGridPlugin,
            dayGridPlugin,
            listPlugin
        ],
        headerToolbar: this.headerToolbar,
        buttonText: {
            listWeek: 'Alertes'
        },
        // customButtons: {
        //     addRdv: {
        //         text: 'Ajouter rendez-vous',
        //         click: () => this.openCreateRdv(),
        //
        //     }
        // },

        locales: [frLocale],
        initialView: 'timeGridWeek',
        events: [],
        weekends: false,
        editable: true,
        selectable: false,
        selectMirror: true,
        dayMaxEvents: true,
        select: this.handleDateSelect.bind(this),
        eventClick: this.handleEventClick.bind(this),
        eventsSet: this.handleEvents.bind(this),
        slotMinTime: '07:00:00',
        slotMaxTime: '22:00:00',
        allDaySlot: false,
        height: 'auto',
        slotLabelInterval: '01:00:00',
        snapDuration: '00:15:00',
        viewDidMount: this.getCurrentView.bind(this),
        nowIndicator: true,
        eventStartEditable: false,

    });

    currentEvents = signal<EventApi[]>([]);
    subscriptionEvents !: Subscription

    handleDateSelect(selectInfo: DateSelectArg) {
    }

    handleEventClick(clickInfo: EventClickArg) {
        const data_event = clickInfo.event._def.extendedProps
        this.dialog.open(ShowEventComponent, {
            width: '600px',
            maxHeight: '95vh',
            data: data_event
        }).afterClosed().subscribe(e => console.log(e))
    }

    handleEvents(events: EventApi[]) {
        this.currentEvents.set(events);
        this.changeDetector.detectChanges(); // workaround for pressionChangedAfterItHasBeenCheckedError
    }


    getCommercialConnecte() {
        if (this.loginService._userConnected$.getValue()) {
            this.agendaService.getEventsForCurrentUser()
            this.userConnected.set(this.loginService._userConnected$.getValue())
        } else {
            this.subscriptionEvents = this.loginService.userConnected$.subscribe(userConnected => {
                if (userConnected) {
                    this.agendaService.getEventsForCurrentUser()
                    this.userConnected.set(userConnected)
                }
            })
        }
    }

    fillAgenda() {
        if (!this.events) {
            return
        }
        let eventsFormatted: any[] = []
        eventsFormatted = this.events['rdv'].map((event: any, i: number) => ({
            id: i.toString(),
            title: event.sujet,
            start: formateDateTimePourFullCalendar(event.date_debut),
            end: formateDateTimePourFullCalendar(event.date_fin),
            type: 'rdv',
            root_data: event,
            classNames: this.getClassNameForPlateforme(event.plateforme_client.libelle),
        }))
        this.eventAgenda.update(events => eventsFormatted)
        this.calendarOptions.update((prevOptions) => ({
            ...prevOptions,
            events: this.eventAgenda()
        }));
    }

    getCurrentView(arg: any) {
        this.currentCalendarView = arg.view.type
        this.fillAgenda()
    }


    // //TODO A SUPPRIMER LORSQUE NOUS AURONS DE REELLES RANGE D'HEURES
    // dateAddHours(a: number, b: any) {
    //     const d = new Date(b || new Date());
    //     d.setHours(d.getHours() + a);
    //     return d;
    // }


    getClassNameForPlateforme(libelle: string) {
        switch (libelle) {
            case 'NOT':
                return 'nota'
            case 'EP':
                return 'ere'
            case 'NR':
                return 'nr'
            default:
                return libelle
        }
    }

    ngOnDestroy(): void {

        if (this.subscriptionEvents) {
            this.subscriptionEvents.unsubscribe()
        }
    }

    openCreateRdv() {
        this.dialog.open(AddEventComponent, {
            maxHeight: '95vh',
            width: '600px'
        })
    }

}
