import {Injectable, signal, WritableSignal} from '@angular/core';

@Injectable({
    providedIn: 'root'
})
export class ThemeService {

    isDarkMode: WritableSignal<boolean> = signal(false)

    constructor() {
    }


    /**
     * Permet de basculer le thème de l'application entre le mode clair et le mode sombre.
     * Vérifie la classe "dark" sur l'élément <body>, modifie la classe en conséquence,
     * met à jour la valeur d'un état local et enregistre le thème choisi dans le localStorage.
     *
     * @return {void} Ne retourne aucune valeur.
     */
    switchTheme() {
        const body = document.querySelector("body");
        if (body!.classList.contains("dark")) {
            body!.classList.remove("dark");
            this.isDarkMode.set(false)
            localStorage.setItem('commercial-theme', 'light')

        } else {
            body!.classList.add("dark");
            this.isDarkMode.set(true)
            localStorage.setItem('commercial-theme', 'dark')
        }


    }

    /**
     * Définit le thème de l'interface utilisateur en appliquant ou retirant la classe associée au mode sombre.
     *
     * @param {string} theme - Le nom du thème à appliquer. Utiliser "dark" pour activer le mode sombre.
     * @return {void} - Ne retourne rien.
     */
    setTheme(theme: string) {
        const body = document.querySelector("body");
        if (theme == "dark") {
            body!.classList.add("dark");
            this.isDarkMode.set(true)
        }
    }

}
