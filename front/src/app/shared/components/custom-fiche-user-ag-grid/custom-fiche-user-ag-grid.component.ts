import { Component } from '@angular/core';
import {ICellRendererAngularComp} from "ag-grid-angular";
import {ICellRendererParams} from "ag-grid-community";

@Component({
  selector: 'app-custom-fiche-user-ag-grid',
  standalone: true,
  imports: [],
  templateUrl: './custom-fiche-user-ag-grid.component.html',
  styleUrl: './custom-fiche-user-ag-grid.component.sass'
})
export class CustomFicheUserAgGridComponent implements ICellRendererAngularComp {

    agInit(params: any): void {

    }

    refresh(params: ICellRendererParams) {
        return true;
    }
}
