import {AfterViewInit, Component, ElementRef, EventEmitter, Input, OnInit, Output, ViewChild} from '@angular/core';
import {Departements} from "../../../shared/interfaces/departements.interface";
import {UserCommercial} from "../../../shared/interfaces/userCommercial.interface";
import {Observable} from "rxjs";

@Component({
    selector: 'app-map-departements',
    standalone: true,
    imports: [],
    templateUrl: './map-departements.component.html',
    styleUrl: './map-departements.component.sass'
})
export class MapDepartementsComponent implements OnInit, AfterViewInit {

    @ViewChild('mapFrance') map!: ElementRef;
    @Output() clickEmitter = new EventEmitter();
    @Input() context!: 'profil' | 'secteurs'
    @Input() userWithdepartements!: Observable<UserCommercial | null>;
    departements!: Departements[];

    ngOnInit(): void {

    }

    ngAfterViewInit() {
        this.handleFillUserDepartements()
    }

    openInfosDepartement(event: Event) {
        this.clickEmitter.emit(event)
    }

    //Dans le contexte Admin
    hoveredDepartement(userId: number, tabDepartements: Departements[]) {
        this.map.nativeElement.querySelectorAll('path').forEach((v: any) => {
            v.classList.remove('active')
            const result = tabDepartements.find((value: any) => value.numero == v.getAttribute('data-numerodepartement'))
            const tabUsersConcerned = result ? result.users : null
            if (tabUsersConcerned) {
                tabUsersConcerned.forEach((user: any) => {
                    if (user.id == userId) {
                        v.classList.add('active')
                    }
                })
            }
        })
    }

    //Dans le contexte profil
    handleFillUserDepartements() {
        this.userWithdepartements?.subscribe((u) => {
            if (u) {
                this.departements = u?.departements
                this.departements.map((d) => {
                    this.map.nativeElement.querySelectorAll('path').forEach((v: any) => {
                        if (v.getAttribute('data-numerodepartement') == d.numero) {
                            v.classList.add('active')
                        }
                    })
                })
            }
        })
    }
}
