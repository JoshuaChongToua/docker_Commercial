import {AfterViewInit, Component, OnInit, signal, ViewChild, WritableSignal} from '@angular/core';
import {SecteursCommerciauxService} from "./services/secteurs-commerciaux.service";
import {GestionUtilisateursService} from "../gestion-utilisateurs/services/gestion-utilisateurs.service";
import {Observable} from "rxjs";
import {UserCommercial} from "../../shared/interfaces/userCommercial.interface";
import {AsyncPipe, NgClass} from "@angular/common";
import {MatDialog} from "@angular/material/dialog";
import {ListeDepartementsComponent} from "./liste-departements/liste-departements.component";
import {MapDepartementsComponent} from "./map-departements/map-departements.component";
import {Departements} from "../../shared/interfaces/departements.interface";

@Component({
    selector: 'app-secteurs-commerciaux',
    standalone: true,
    imports: [
        AsyncPipe,
        NgClass,
        MapDepartementsComponent
    ],
    templateUrl: './secteurs-commerciaux.component.html',
    styleUrl: './secteurs-commerciaux.component.sass'
})
export class SecteursCommerciauxComponent implements OnInit, AfterViewInit {


    constructor(private secteursCommerciauxService: SecteursCommerciauxService, private gestionUtilisateursService: GestionUtilisateursService, private dialog: MatDialog) {
    }

    liste = this.secteursCommerciauxService.listeSecteur$
    @ViewChild(MapDepartementsComponent) mapDepartementsComponent!: MapDepartementsComponent;
    tabDepartement: any[] = [];
    departementSelected !: Departements
    listeUtilisateurs$: Observable<UserCommercial[]> = this.gestionUtilisateursService.listeUtilisateurs$

    hoveredId: WritableSignal<number | null> = signal(null)
    hoveredUser: WritableSignal<UserCommercial | null> = signal(null)

    ngOnInit() {
        this.gestionUtilisateursService.getListeUtilisateurs()
        this.secteursCommerciauxService.getSecteurs()
        this.addActiveClass()
    }

    ngAfterViewInit() {

    }

    openInfosDepartement(e: Event) {
        const target = e.target as HTMLElement
        const numDepartementClicked = target.getAttribute('data-numerodepartement')
        document.querySelector('.selected-departement')?.classList.remove('selected-departement');
        target.classList.add('selected-departement')
        this.departementSelected = this.tabDepartement.find((value: any) => value.numero == numDepartementClicked)
    }

    addActiveClass() {
        this.liste.subscribe((l) => {
            if (l.length > 0) {
                this.tabDepartement = l
            }
        })
    }

    openListeDepartement(user: UserCommercial) {
        this.dialog.open(ListeDepartementsComponent, {
            maxHeight: '95vh',
            minWidth: '90vw',

            data: {departements: this.tabDepartement, user: user}
        }).afterClosed().subscribe(() => this.secteursCommerciauxService.departementForm.reset())
    }

    onRowHover(user: UserCommercial) {
        this.hoveredId.set(user.id)
        this.hoveredUser.set(user)
        this.mapDepartementsComponent.hoveredDepartement(this.hoveredId()!, this.tabDepartement)
    }

    resetValue() {
        // this.hoveredId.set(null)
        // this.hoveredUser.set(null)
        // this.map.nativeElement.querySelectorAll('path').forEach((v: any) => {
        //     v.classList.remove('active')
        // })
    }
}
