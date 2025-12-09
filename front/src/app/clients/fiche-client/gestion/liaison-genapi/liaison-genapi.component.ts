import { Component, Input, WritableSignal } from '@angular/core';
import { AbstractControl, FormControl, FormGroup, FormsModule, ReactiveFormsModule } from '@angular/forms';
import { MatError, MatFormField, MatLabel } from '@angular/material/form-field';
import { MatInput } from '@angular/material/input';
import { LiaisonGenapiService } from './services/liaison-genapi.service';
import { LoaderLogoComponent } from '../../../../shared/components/loader-logo/loader-logo.component';

@Component({
  selector: 'app-liaison-genapi',
  standalone: true,
  imports: [  MatFormField,
          MatLabel,
          MatInput, MatError,
          FormsModule,ReactiveFormsModule, LoaderLogoComponent,MatError,],
  templateUrl: './liaison-genapi.component.html',
  styleUrl: './liaison-genapi.component.sass'
})
export class LiaisonGenapiComponent {

  constructor(private liaisonGenapiService: LiaisonGenapiService) { }

  @Input() client!: any;

  loadingSendingLiaisonGenapiForm:  WritableSignal<boolean> = this.liaisonGenapiService.loadingSendingLiaisonGenapiForm

  liaisonGenapiForm : FormGroup = this.liaisonGenapiService.liaisonGenapiForm


  sendLiaisonGenapi(){
      this.liaisonGenapiService.sendLiaisonGenapi(this.client.etude.id)
   }




    getFormControlErrorText(ctrl: AbstractControl) {
        if (ctrl.hasError('required')) {
            return 'ce champ est requis';
        } else if (ctrl.hasError('pattern')) {
            return 'ce champ doit contenir uniquement des chiffres'
        } else {
            return 'Ce champ contient une erreur';
        }
  }
}
