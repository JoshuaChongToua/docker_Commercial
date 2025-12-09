import {Component, Input, OnChanges, OnInit, SimpleChanges} from '@angular/core';
import * as L from 'leaflet';


@Component({
    selector: 'app-leaflet-map',
    standalone: true,
    imports: [],
    templateUrl: './leaflet-map.component.html',
    styleUrl: './leaflet-map.component.sass'
})
export class LeafletMapComponent implements OnInit, OnChanges {
    @Input() coordAdresses !: any[];
    private map !: L.Map;
    private customIcon : any ={
        iconRetinaUrl: 'assets/leaflet-img/marker-icon-2x.png',
        iconUrl: 'assets/leaflet-img/marker-icon.png',
        shadowUrl: 'assets/leaflet-img/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    }

    /**
     * Méthode lifecycle Angular exécutée une fois que le composant est initialisé.
     * Elle est utilisée pour effectuer des initialisations ou des configurations nécessaires.
     *
     * @return {void} Aucun retour, initialise simplement les fonctionnalités nécessaires du composant.
     */
    ngOnInit() {
        this.initMap();
    }

    /**
     * Méthode Angular appelée à chaque fois qu'une ou plusieurs propriétés liées à un composant changent.
     * Cela permet de réagir aux changements des entrées et d'initier des ajustements nécessaires.
     *
     * @param {SimpleChanges} changes - Un objet contenant les différences de valeurs entre l'état actuel et l'état antérieur des propriétés d'entrée liées au composant.
     * @return {void} Cette méthode ne retourne aucun résultat.
     */
    ngOnChanges(changes: SimpleChanges) {

        if (this.map != undefined && changes['coordAdresses']) {
            this.map.off();
            this.map.remove();
            this.initMap();
        }
    }

    /**
     * Initialise la carte et configure les marqueurs avec leurs coordonnées et fenêtres contextuelles.
     *
     * @return {void} Ne retourne rien.
     */
    private initMap(): void {
        this.map = L.map('map').setView([48.8566, 2.3522], 6);
        this.coordAdresses.forEach((marker: any) => {

            L.marker(marker.coords, {icon: L.icon(this.customIcon)})
                .addTo(this.map)
                .bindPopup(marker.popup);
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(this.map);


    }
}
