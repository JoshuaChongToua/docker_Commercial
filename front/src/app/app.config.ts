import {ApplicationConfig, LOCALE_ID} from '@angular/core';
import {provideRouter} from '@angular/router';
import {routes} from './app.routes';
import {provideAnimationsAsync} from '@angular/platform-browser/animations/async';
import {provideHttpClient, withInterceptors} from "@angular/common/http";
import {AuthInterceptor} from "./login/interceptors/AuthInterceptor";
import {JWT_OPTIONS, JwtHelperService} from "@auth0/angular-jwt";
import {registerLocaleData} from "@angular/common";
import localeFr from '@angular/common/locales/fr';
import {provideLottieOptions} from 'ngx-lottie';
import player from 'lottie-web';

registerLocaleData(localeFr, 'fr-FR');

export const appConfig: ApplicationConfig = {
    providers: [
        provideRouter(routes),
        provideAnimationsAsync(),
        provideHttpClient(withInterceptors([AuthInterceptor])),
        JwtHelperService,
        {provide: JWT_OPTIONS, useValue: JWT_OPTIONS},
        {provide: LOCALE_ID, useValue: 'fr-FR'},
        provideLottieOptions({
            player: () => player,
        }),
    ]
};
