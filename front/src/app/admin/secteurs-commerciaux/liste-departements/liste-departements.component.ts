import {Component, Inject} from '@angular/core';
import {MAT_DIALOG_DATA, MatDialog} from "@angular/material/dialog";
import {SecteursCommerciauxService} from "../services/secteurs-commerciaux.service";
import {FormControl, FormGroup, ReactiveFormsModule} from "@angular/forms";
import {Departements} from "../../../shared/interfaces/departements.interface";
import {LoaderLogoComponent} from "../../../shared/components/loader-logo/loader-logo.component";

@Component({
    selector: 'app-liste-departements',
    standalone: true,
    imports: [
        ReactiveFormsModule,
        LoaderLogoComponent,
    ],
    templateUrl: './liste-departements.component.html',
    styleUrl: './liste-departements.component.sass'
})
export class ListeDepartementsComponent {

    constructor(@Inject(MAT_DIALOG_DATA) public data: any, private secteurCommerciauxService: SecteursCommerciauxService, private dialog: MatDialog) {
    }

    departementForm: FormGroup = this.secteurCommerciauxService.departementForm;
    allCheck: FormControl = new FormControl(false);

    sendingListeDepartementLoading = this.secteurCommerciauxService.sendingListeDepartementLoading;

    ngOnInit() {
        this.fillFormEdit()
        this.handleAllCheck()
    }

    fillFormEdit() {
        this.data.user.departements.map((v: Departements) => {
            console.log(v)
            this.departementForm.get(v.numero)?.patchValue(true)
        })
    }

    closeModal() {
        this.dialog.closeAll()
    }

    handleAllCheck() {
        this.allCheck.valueChanges.subscribe((check: boolean) => {
            Object.keys(this.departementForm.controls).forEach(control => {
                this.departementForm.get(control)?.patchValue(check)
            })
        })
    }

    sendListeDepartements() {
        // console.log(this.departementForm.value)
        this.secteurCommerciauxService.sendListeDepartements(this.data.user.id)
    }
}
