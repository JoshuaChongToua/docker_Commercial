import {Component, Input, OnInit, WritableSignal} from '@angular/core';
import {MatFormField, MatLabel} from "@angular/material/form-field";
import {MatInput} from "@angular/material/input";
import {FormControl, FormsModule, ReactiveFormsModule} from "@angular/forms";
import {MatOption} from "@angular/material/autocomplete";
import {MatSelect} from "@angular/material/select";
import {GenerationAchatPackService} from "./services/generation-achat-pack.service";
import {NgClass} from "@angular/common";
import {MatDialog} from "@angular/material/dialog";
import {
    ConfirmationDialogComponent
} from "../../../../shared/components/confirmation-dialog/confirmation-dialog.component";
import {LoaderLogoComponent} from "../../../../shared/components/loader-logo/loader-logo.component";

@Component({
    selector: 'app-generation-achat-pack',
    standalone: true,
    imports: [
        MatFormField,
        MatLabel,
        MatInput,
        FormsModule,
        MatOption,
        MatSelect,
        ReactiveFormsModule,
        NgClass,
        LoaderLogoComponent
    ],
    templateUrl: './generation-achat-pack.component.html',
    styleUrl: './generation-achat-pack.component.sass'
})
export class GenerationAchatPackComponent implements OnInit {
    @Input() client!: any;
    listeDesPacks !: any[];
    choixPack: FormControl = this.generationPackService.choixPack;
    tarifUnitaire: FormControl = this.generationPackService.tarifUnitaire;
    prixTotal: FormControl = this.generationPackService.prixTotal;

    sendingGenerePackLoading: WritableSignal<boolean> = this.generationPackService.sendingGenerePackLoading;

    constructor(private generationPackService: GenerationAchatPackService, private dialog: MatDialog) {
    }

    ngOnInit(): void {
        this.getAllPackCredits()
        this.handleChangePack()
    }

    getAllPackCredits(): void {
        this.generationPackService.getAllPackCredits().subscribe({
            next: (data: any) => {
                this.listeDesPacks = data;
            },
            error: (err: Error) => {
                console.log(err.message);
            }
        })
    }

    handleChangePack() {
        this.choixPack.valueChanges.subscribe((v) => {
            const packChoisi = this.listeDesPacks.filter((p) => p.id == v)[0]
            console.log(packChoisi)
            this.prixTotal.patchValue(packChoisi.prixHT + ' €')
        });
    }

    sendGenerationAchatPack(): void {
        this.dialog.open(ConfirmationDialogComponent, {
            data: {
                title: 'Générer l\'achat d\'un pack de crédit',
                message: 'Êtes vous certain vouloir générer un pack pour ce client ?',
                btnOkText: 'Générer',
                btnCancelText: 'Annuler'
            }
        }).afterClosed().subscribe((confirm: boolean) => {
            if (confirm) {
                this.generationPackService.sendGenerationAchatPack(this.client.etude.id, this.choixPack.value)
            }
        })

    }


}
