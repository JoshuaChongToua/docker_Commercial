import {Component, signal} from '@angular/core';
import {ILoadingCellRendererAngularComp} from 'ag-grid-angular';
import {ILoadingCellRendererParams} from 'ag-grid-community';
import {LoaderLogoComponent} from "../loader-logo/loader-logo.component";


@Component({
    selector: 'app-loader-logo-ag-grid',
    standalone: true,
    imports: [
        LoaderLogoComponent
    ],
    templateUrl: './loader-logo-ag-grid.component.html',
    styleUrl: './loader-logo-ag-grid.component.sass'
})
export class LoaderLogoAgGridComponent implements ILoadingCellRendererAngularComp {
    agInit(): void {
    }
}
