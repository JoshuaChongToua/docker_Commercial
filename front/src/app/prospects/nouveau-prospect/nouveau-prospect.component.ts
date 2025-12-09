import {Component, OnInit, signal, WritableSignal} from '@angular/core';
import {MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {FormControl, FormGroup, FormsModule, ReactiveFormsModule, Validators} from "@angular/forms";
import {NouveauProspectService} from "./services/nouveau-prospect.service";
import {MatOption, MatSelect} from "@angular/material/select";
import {NgIf} from "@angular/common";
import {LoaderLogoComponent} from "../../shared/components/loader-logo/loader-logo.component";

@Component({
    selector: 'app-nouveau-prospect',
    standalone: true,
    imports: [
        MatFormField,
        MatInput,
        MatLabel,
        FormsModule,
        ReactiveFormsModule,
        MatSelect,
        MatOption,
        NgIf,
        LoaderLogoComponent
    ],
    templateUrl: './nouveau-prospect.component.html',
    styleUrl: './nouveau-prospect.component.sass'
})
export class NouveauProspectComponent implements OnInit {

    constructor(private nouveauProspectService: NouveauProspectService) {
    }

    loading: WritableSignal<boolean> = this.nouveauProspectService.loading
    plateformeControl: FormControl = this.nouveauProspectService.plateformeControl;
    listeStatuts: WritableSignal<any> = this.nouveauProspectService.listeStatuts
    listeActivites: WritableSignal<any> = this.nouveauProspectService.listeActivites
    newProspectForm: FormGroup = this.nouveauProspectService.newProspectForm

    ngOnInit(): void {
        this.nouveauProspectService.getListeStatuts()
        this.nouveauProspectService.getListeActivites()
        this.handleValidatorForm()
    }


    sendNewProspectForm() {
        this.nouveauProspectService.createProspect()
    }

    handleValidatorForm() {
        this.plateformeControl.valueChanges.subscribe((v) => {
            //NOTA RISQUES
            if (v == '1') {
                this.newProspectForm.get('crpcen')?.addValidators([Validators.required, Validators.minLength(5)])
                this.newProspectForm.get('activite')?.patchValue('1')
                this.newProspectForm.get('activite')?.disable()
            }
            //NATURAL RISKS
            else if (v == '2') {
                this.newProspectForm.get('crpcen')?.clearValidators()
                this.newProspectForm.get('activite')?.patchValue('2')
                this.newProspectForm.get('activite')?.disable()
            }
            //ERE PRO
            else if (v == '3') {
                this.newProspectForm.get('crpcen')?.clearValidators()
                this.newProspectForm.get('activite')?.enable()
            }
            //NON SPECIFIE
            else {
                this.newProspectForm.get('crpcen')?.clearValidators()
                this.newProspectForm.get('activite')?.enable()
            }
            this.newProspectForm.get('crpcen')?.updateValueAndValidity()
        })
    }
}
