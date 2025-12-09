import {Injectable} from '@angular/core';
import {NavigationEnd, Router} from "@angular/router";
import {filter} from "rxjs";

@Injectable({
    providedIn: 'root'
})
export class HandleNavigationService {

    private previousUrl: string | null = null;
    private currentUrl: string | null = '/';

    constructor(private router: Router) {
        this.router.events
            .pipe(filter(event => event instanceof NavigationEnd))
            .subscribe((event: any) => {
                this.previousUrl = this.currentUrl;
                this.currentUrl = event.urlAfterRedirects;
            });
    }

    getPreviousUrl(): string | null {
        return this.previousUrl;
    }


}
