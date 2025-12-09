import {Component, Input, OnInit} from '@angular/core';
import {NgStyle} from "@angular/common";
import {ThemeService} from "../../services/theme-service/theme.service";

@Component({
    selector: 'app-loader-logo',
    standalone: true,
    imports: [
        NgStyle
    ],
    templateUrl: './loader-logo.component.html',
    styleUrl: './loader-logo.component.sass'
})
export class LoaderLogoComponent implements OnInit {

    constructor(private themeService: ThemeService) {
    }

    @Input() width!: number;
    @Input() height!: number;

    isDarkMode = this.themeService.isDarkMode;

    couleur: '#ffffff' | '#7551FF' = '#7551FF'

    ngOnInit() {
        this.isDarkMode() ? this.couleur = '#ffffff' : this.couleur = '#7551FF'
    }

}
