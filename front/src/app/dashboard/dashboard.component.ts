import {Component} from '@angular/core';
import {Router, RouterLink, RouterLinkActive, RouterOutlet} from "@angular/router";

@Component({
    selector: 'app-dashboard',
    standalone: true,
    imports: [
        RouterOutlet,
        RouterLinkActive,
        RouterLink,

    ],
    templateUrl: './dashboard.component.html',
    styleUrl: './dashboard.component.sass'
})
export class DashboardComponent {

    constructor(private router: Router) {
    }

    navigateTo(target: string) {
        this.router.navigateByUrl('/dashboard/' + target)
    }
}
