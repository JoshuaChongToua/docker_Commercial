import { Component } from '@angular/core';

@Component({
  selector: 'app-masquer-erp',
  standalone: true,
  imports: [],
  templateUrl: './masquer-erp.component.html',
  styleUrl: './masquer-erp.component.sass'
})
export class MasquerErpComponent {


  context !: any
  constructor(){
     this.context = {
            componentParent: this
        }
  }
}
