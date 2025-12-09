import {Component, OnInit, WritableSignal} from '@angular/core';
import {FormControl, FormGroup, FormsModule, ReactiveFormsModule} from "@angular/forms";
import {MatFormField, MatFormFieldModule, MatLabel} from "@angular/material/form-field";
import {MatInput, MatInputModule} from "@angular/material/input";
import {LoaderLogoComponent} from "../../shared/components/loader-logo/loader-logo.component";
import {CommonModule} from "@angular/common";
import {RechercheFactureService} from "./services/recherche-facture.service";
import {FacturesComponent} from "./factures/factures.component";
import {AvoirsComponent} from "./avoirs/avoirs.component";

@Component({
  selector: 'app-recherche-facture',
  standalone: true,
    imports: [
        FormsModule,
        MatFormField,
        MatInput,
        MatLabel,
        ReactiveFormsModule,
        LoaderLogoComponent,
        CommonModule,
        ReactiveFormsModule,
        MatFormFieldModule,
        MatInputModule,
        FacturesComponent,
        AvoirsComponent,
    ],
  templateUrl: './recherche-facture.component.html',
  styleUrl: './recherche-facture.component.sass'
})
export class RechercheFactureComponent implements OnInit {

    plateformeControl: FormControl = this.rechercheFactureService.plateformeControl;

    rechercheFactureForm: FormGroup = this.rechercheFactureService.rechercheForm

    loading: WritableSignal<boolean> = this.rechercheFactureService.loading;
    showFactureResult: WritableSignal<boolean> = this.rechercheFactureService.showFactureResult;
    showAvoirsResult: WritableSignal<boolean> = this.rechercheFactureService.showAvoirResult;

    constructor(private rechercheFactureService : RechercheFactureService) { }

    ngOnInit(): void {
        ['numCompte', 'numAbonnement', 'numFacture'].forEach(controlName => {
            this.rechercheFactureForm.get(controlName)?.valueChanges.subscribe(value => {
                if (value === '') {
                    this.rechercheFactureForm.get(controlName)?.setValue(null, { emitEvent: false });
                }
            });
        });

    }

    recherche() {
        this.rechercheFactureService.getFactures()
    }



}
