import { Injectable } from '@angular/core';

@Injectable({
  providedIn: 'root'
})
export class DataFiltresService {

    constructor() {}

    private activites = [
        // {nom:"Agence Immobilière"},
        // {nom:"Agent immobilier indépendant"},
        // {nom:"Architecte"},
        // {nom:"Assurances"},
        // {nom:"AUTRE"},
        // {nom:"Avocat"},
        // {nom:"Bailleur privé"},
        // {nom:"Bailleur social"},
        // {nom:"Diagnostiqueur immobilier"},
        // {nom:"Ecole de formation"},
        // {nom:"Expert immobilier"},
        // {nom:"Géomètre"},
        // {nom:"Marchand de biens"},
        {nom:"Notaire"},
        // {nom:"Promoteur"},
        // {nom:"SAFER"}
    ];
    private statut_client = [
        {nom:"crédit épuisé (avec achat pack de moins d'1 an)"},
        {nom:"Pas connecté depuis 3 mois"},
        {nom:"Jamais connecté"},
        {nom:"Etat suivi : Mois offert"},
        {nom:"Etat suivi : Ne pas relancer"}
    ];
    private type_client = [
        {nom:"Abonné"},
        {nom:"Pack"},
        {nom:"Non client"}
    ]

    getActivites():any[]{
        return this.activites;
    }
    getTypeClient():any[]{
        return this.type_client;
    }

}
