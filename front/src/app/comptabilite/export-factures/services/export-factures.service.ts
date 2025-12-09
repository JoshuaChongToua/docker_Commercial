import {Injectable, signal, WritableSignal} from '@angular/core';
import { FormControl, FormGroup } from "@angular/forms";
import { HttpClient } from "@angular/common/http";
import { environment } from "../../../../environment/environment";
import {Facture} from "../../../clients/fiche-client/factures/facture.interface";


@Injectable({
    providedIn: 'root'
})
export class ExportFacturesService {

    plateformeControl: FormControl = new FormControl('not')
    typeFactureControl: FormControl = new FormControl('erp')
    dateDebutInterval: FormControl = new FormControl('2025-04-12T14:29')
    dateFinInterval: FormControl = new FormControl('2025-05-19T14:29')

    exportFacturesForm: FormGroup = new FormGroup({
        plateforme: this.plateformeControl,
        type: this.typeFactureControl,
        debutInterval: this.dateDebutInterval,
        finInterval: this.dateFinInterval

    });


    constructor(private http: HttpClient) {
    }


    /**
     * Récupère les factures selon les champs du formulaire d'export.
     *
     * Cette méthode envoie une requête POST à l'API appropriée en fonction de la plateforme sélectionnée
     * dans le contrôle `plateformeControl`. Si la plateforme est 'not', l'URL de l'API NOT est utilisée.
     * Sinon, la même URL est utilisée pour le moment (à remplacer par les API NR et EP).
     *
     * @returns Un Observable contenant la réponse de l'API avec les factures filtrées.
     */
    getFacturesByFields() {
        const plateforme = this.plateformeControl.value;
        if (plateforme == 'not') {
            console.log(this.exportFacturesForm.value)

            return this.http.post(environment.apiNotURL + "/commercial/getFacturesExportCompta", this.exportFacturesForm.value)
        }

        // TODO :: remplacer par les api NR et EP
        else {
            return this.http.post(environment.apiNotURL + "/commercial/getFacturesExportCompta", this.exportFacturesForm.value)

        }

    }

    /**
     * Crée une liste de factures pour l'export au format NOT.
     *
     * Cette méthode prend une liste d'objets de factures et les transforme en un tableau d'objets
     * contenant les informations nécessaires pour l'export. Chaque objet de facture est transformé
     * en un format spécifique avec des propriétés telles que `compte`, `aboId`, `societe`, etc.
     *
     * @param liste La liste des factures à transformer.
     * @returns Un tableau d'objets formatés pour l'export.
     */
    public createFactureListNOT(liste: any) {
        var rowData = [];
        for (const [key, value] of Object.entries<any>(liste)) {
            rowData.push({
                id: value.id,
                compte: value.etude.id,
                aboId: value.abonnement.id,
                societe: value.etude.societe,
                nom: value.admin.nom,
                prenom: value.admin.prenom,
                numFact: value.numero,
                montantHT: value.montantHT,
                montantTTC: value.montantTTC,
                dateGen: value.created_at,
                moyenPaiement: value.moyen_paiement,
                type: value.type,
                tauxTva: value.tauxTva,
                iban: this.getDebitorInfo(value).iban,
                bic: this.getDebitorInfo(value).bic,
                aboAvenant: this.getMandatId(value),
                dateEcheance: value.dateEcheance,
                plateforme: value.plateforme,
                montant: value.montantHT + '€ / ' + value.montantTTC + '€',


            })
        }

        return rowData;
    }



    /**
     * Formate une valeur de date en une chaîne localisée selon le format français ('fr-FR').
     *
     * @param params - Objet contenant la propriété `value` représentant la date à formater.
     * @returns La date formatée en chaîne selon la locale française, ou une chaîne vide si la valeur est invalide ou absente.
     */
    public dateFormatter(params: any) {
        return params.value ? new Date(params.value).toLocaleDateString('fr-FR') : '';
    }


    /**
     * Récupère les informations du débiteur à partir des données fournies.
     *
     * @param data - Les données contenant les informations d'abonnement et bancaires.
     * @returns Un objet contenant l'IBAN et le BIC du débiteur. Si un avenant est présent dans l'abonnement,
     *          les informations bancaires de l'avenant sont utilisées, sinon celles de `infosBancaires`.
     */
    private getDebitorInfo(data: any) {
        return {
            iban: data.abonnement.avenant != null ? data.abonnement.avenant.iban : data.infosBancaires.iban,
            bic: data.abonnement.avenant != null ? data.abonnement.avenant.bic : data.infosBancaires.bic,

        }

    }

    /**
     * Retourne l'identifiant du mandat basé sur les données fournies.
     *
     * @param data - Les données contenant les informations d'abonnement et de type.
     * @returns Une chaîne représentant l'identifiant du mandat.
     *          Si le type est 'ERP', retourne l'ID de l'abonnement suivi éventuellement de l'ID de l'avenant.
     *          Sinon, retourne l'ID de l'abonnement précédé de 'URBA - '.
     */
    private getMandatId(data: any) {
        if (data.type.toUpperCase() == 'ERP') {
            return `${data.abonnement.id}${data.abonnement.avenant?.id ? ' - ' + data.abonnement.avenant.id : ''}`;
        }
        return `URBA - ${data.abonnement.id}`;
    }

    /**
     * Télécharge un fichier XML en utilisant le contenu fourni et le nom de fichier spécifié.
     *
     * @param xmlContent - Le contenu XML à inclure dans le fichier téléchargé.
     * @param filename - Le nom du fichier à utiliser pour le téléchargement.
     *
     * Cette méthode crée un objet Blob à partir du contenu XML, génère une URL temporaire,
     * puis déclenche le téléchargement du fichier via un élément `<a>` créé dynamiquement.
     * L'URL temporaire est ensuite révoquée pour libérer les ressources.
     */
    downloadXml(xmlContent: string, filename: string): void {
        const blob = new Blob([xmlContent], { type: 'application/xml' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        a.click();
        window.URL.revokeObjectURL(url);
    }

    /**
     * Retourne le nom et le type de la plateforme en fonction de la chaîne fournie.
     *
     * @param plateforme - Le code de la plateforme à évaluer (ex: 'NOT', 'EP', etc.).
     * @returns Un objet contenant le nom (`name`) et le type (`type`) de la plateforme.
     * - Si `plateforme` vaut 'NOT' (insensible à la casse), retourne `{ name: 'NOTA-RISQUES-URBA', type: 'not' }`.
     * - Si `plateforme` vaut 'EP' (insensible à la casse), retourne `{ name: 'ERE-PRO', type: 'ep' }`.
     * - Sinon, retourne `{ name: 'NATURAL-RISKS', type: 'nr' }`.
     */
    public getPlateformeName(plateforme: string) {

        if (plateforme.toUpperCase() == 'NOT') {
            return { name: 'NOTA-RISQUES-URBA', type: 'not' };
        }
        else if (plateforme.toUpperCase() == 'EP') {
            return { name: 'ERE-PRO', type: 'ep' };
        }
        else {
            return { name: 'NATURAL-RISKS', type: 'nr' };
        }
    }

    /**
     * Regroupe les factures par date d'échéance.
     *
     * @param factures - Tableau des factures à regrouper. Chaque facture doit contenir une propriété `dateEcheance` au format ISO (ex: '2024-06-01T00:00:00Z').
     * @returns Un objet dont les clés sont les dates d'échéance (au format 'YYYY-MM-DD') et les valeurs sont des tableaux de factures correspondant à chaque date.
     */
    public groupFacturesByEcheance(factures: any) {
        return factures.reduce((acc: any, facture: any) => {
            const dateOnly = facture.dateEcheance.split('T')[0];
            if (!acc[dateOnly]) {
                acc[dateOnly] = [];
            }
            acc[dateOnly].push(facture);
            return acc;
        }, {});
    }

    updateSepaFacture(factures: Facture[]) {
        return this.http.post(environment.apiNotURL + "/commercial/updateSepaFacture", factures)
    }

    getAllClientsNot() {
        return this.http.get(environment.apiNotURL + '/commercial/getAllEtudesForExport')
    }

    getAllFacturesNot() {
        return this.http.get(environment.apiNotURL + '/commercial/getFacturesForExport')
    }

    getAllAvoirsNot() {
        return this.http.get(environment.apiNotURL + '/commercial/getAvoirsForExport')
    }

    traitementFacturesExported(factures:any) {
        return this.http.post(environment.apiNotURL + '/commercial/traitementFacturesExported', factures)
    }

    traitementAvoirsExported(avoirs:any) {
        return this.http.post(environment.apiNotURL + '/commercial/traitementAvoirsExported', avoirs)
    }
}
