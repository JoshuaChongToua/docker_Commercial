import {Injectable} from '@angular/core';
import {formatDate} from "@angular/common";
import {create} from 'xmlbuilder2';

@Injectable({providedIn: 'root'})
export class SepaService {

    /**
     * Génère un document XML SEPA (format pain.008.001.02) à partir des données fournies.
     *
     * @param sepaData - Données des factures à inclure dans le fichier SEPA, structurées par date.
     * @param plateforme - Informations sur la plateforme, sous forme de clé/valeur (ex : nom, identifiants, etc.).
     * @returns Le contenu XML du fichier SEPA généré sous forme de chaîne de caractères.
     *
     */
    generateSepaXml(sepaData: any, plateforme: Record<string, string>) {
        const totalTTC = this.montantTotal(sepaData);
        const typeLibelleSepa = this.getSepaType();
        const currentDate = new Date();
        const formattedDate = currentDate.toISOString().split('T')[0];
        const formattedTime = currentDate.toTimeString().split(' ')[0];
        const { creancier, societe, iban } = this.getCreditorInfo(plateforme);

        const doc = create({ version: '1.0', encoding: 'UTF-8' })
            .ele('Document', {
                'xmlns:xsi': 'http://www.w3.org/2001/XMLSchema-instance',
                xmlns: 'urn:iso:std:iso:20022:tech:xsd:pain.008.001.02'
            })
            .ele('CstmrDrctDbtInitn');

        doc.ele('GrpHdr')
                .ele('MsgId').txt(`SEPA ${formattedDate}`).up()
                .ele('CreDtTm').txt(`${formattedDate}T${formattedTime}`).up()
                .ele('NbOfTxs').txt(String(this.nombreTotalFactures(sepaData))).up()
                .ele('CtrlSum').txt(String(this.roundToTwoDecimals(totalTTC))).up()
                .ele('InitgPty')
                    .ele('Nm').txt(societe).up()
                .up()
            .up();

        for (const [date, factures] of Object.entries(sepaData)) {
            this.generatePaymentInfo(doc, factures, typeLibelleSepa, date, creancier, societe, iban, plateforme);
        }

        return doc.end({ prettyPrint: true });
    }

    /**
     * Génère et ajoute au document XML la section des informations de paiement (PmtInf) pour un groupe de factures.
     *
     * @param doc - Le document XML en cours de génération.
     * @param factures - Tableau des factures à inclure dans le paiement.
     * @param typeLibelleSepa - Type de libellé SEPA (ex : 'FRST', 'RCUR', etc.).
     * @param dateEcheance - Date d'échéance de la collecte (format ISO ou Date).
     * @param creancier - Identifiant du créancier SEPA.
     * @param societe - Nom de la société créancière.
     * @param iban - IBAN du compte créancier.
     * @param plateforme - Informations sur la plateforme (doit contenir au moins la clé 'name').
     * */
    private generatePaymentInfo(doc: any, factures: any, typeLibelleSepa: string, dateEcheance: string, creancier: string, societe: string, iban: string, plateforme: Record<string, string>) {
        const currentDate = new Date();
        const formattedDate = currentDate.toISOString().split('T')[0];
        const typeFact = factures[0].type;
        const totalTTC = this.montantTotal(factures);
        const lib = typeFact.toUpperCase() === 'ERP'
            ? `Abo ${plateforme['name']}`
            : `Service Urbanisme ${plateforme['name']}`;

        const pmtInf = doc.ele('PmtInf')
            .ele('PmtInfId').txt(`${plateforme['name']} ${formattedDate}`).up()
            .ele('PmtMtd').txt('DD').up()
            .ele('NbOfTxs').txt(String(factures.length)).up()
            .ele('CtrlSum').txt(String(this.roundToTwoDecimals(totalTTC))).up()
            .ele('PmtTpInf')
                .ele('SvcLvl')
                    .ele('Cd').txt('SEPA').up()
                .up()
                .ele('LclInstrm')
                    .ele('Cd').txt('CORE').up().
                up()
                .ele('SeqTp').txt(typeLibelleSepa).up()
            .up()
            .ele('ReqdColltnDt').txt(typeFact === 'ERP' ? formattedDate : dateEcheance).up()
            .ele('Cdtr')
                .ele('Nm').txt(societe).up()
            .up()
            .ele('CdtrAcct')
                .ele('Id')
                    .ele('IBAN').txt(iban).up()
                .up()
            .up()
            .ele('CdtrAgt')
                .ele('FinInstnId')
                    .ele('BIC').txt('CRLYFRPPXXX').up()
                .up()
            .up()
            .ele('ChrgBr').txt('SLEV').up()
            .ele('CdtrSchmeId')
                .ele('Id')
                    .ele('PrvtId')
                        .ele('Othr')
                            .ele('Id').txt(creancier).up()
                            .ele('SchmeNm')
                                .ele('Prtry').txt('SEPA').up()
                            .up()
                        .up()
                    .up()
                .up()
            .up();

        for (const facture of factures) {
            this.generateTransaction(pmtInf, facture, typeFact, lib, plateforme);
        }
    }

    /**
     * Génère et ajoute une transaction de prélèvement SEPA (DrctDbtTxInf) à la section de paiement (PmtInf).
     *
     * @param pmtInf - L'élément XML contenant la section de paiement (PmtInf) où ajouter la transaction.
     * @param facture - L'objet facture contenant les informations nécessaires à la génération de la transaction.
     * @param typeFact - Le type de facture (ex: 'ERP', 'URBA').
     * @param lib - Le libellé à utiliser dans l'information de remise.
     * @param plateforme - Un objet représentant la plateforme, utilisé pour déterminer la date de prélèvement.
     */
    private generateTransaction(pmtInf: any, facture: any, typeFact: string, lib: string, plateforme: Record<string, string>) {
        const abo = typeFact === 'ERP'
            ? facture.aboAvenant
            : `URBA-${facture.aboId}`;
        const libelle = `${lib} ${abo}`;
        const prelevementInfo = typeFact.toUpperCase() === 'URBA'
            ? ` - Prélèvement prévu le ${this.getDatePrelevement(facture.dateGen, typeFact, plateforme)}`
            : '';

        const mandatDate = new Date(facture.dateGen).toISOString().split('T')[0];

        const tx = pmtInf.ele('DrctDbtTxInf');

        tx.ele('PmtId')
                .ele('InstrId').txt(`TRANS ${facture.numFact}`).up()
                .ele('EndToEndId').txt(`TRANS ${facture.numFact}`).up()
                .up()
                .ele('InstdAmt', { Ccy: 'EUR' }).txt(String(this.roundToTwoDecimals(facture.montantTTC))).up()
                .ele('DrctDbtTx')
                    .ele('MndtRltdInf')
                        .ele('MndtId').txt(abo).up()
                        .ele('DtOfSgntr').txt(mandatDate).up()
                    .up()
                .up()
                .ele('DbtrAgt')
                    .ele('FinInstnId')
                        .ele('BIC').txt(this.cleanBic(facture.bic)).up()
                    .up()
                .up()
                .ele('Dbtr')
                    .ele('Nm').txt(`${plateforme['type'].toUpperCase()}${facture.compte} ${facture.societe?.substring(0, 140)}`).up()
                .up()
                .ele('DbtrAcct')
                    .ele('Id')
                        .ele('IBAN').txt(this.cleanIban(facture.iban)).up()
                    .up()
                .up()
                .ele('RmtInf').ele('Ustrd').txt(libelle + prelevementInfo).up()
            .up()
    }

    /**
     * Retourne le type de prélèvement SEPA correspondant au code fourni.
     *
     * @param sepaType - Le code numérique du type de prélèvement SEPA :
     *   - 1 : 'FRST' (premier prélèvement)
     *   - 2 : 'RCUR' (prélèvement récurrent, valeur par défaut)
     *   - 3 : 'FNAL' (dernier prélèvement)
     *   Toute autre valeur retourne 'RCUR'.
     * @returns Le type de prélèvement SEPA sous forme de chaîne de caractères.
     */
    private getSepaType(sepaType: number = 2): string {
        switch (sepaType) {
            case 1:
                return 'FRST';
            case 2:
                return 'RCUR';
            case 3:
                return 'FNAL';
            default:
                return 'RCUR';
        }
    }

    /**
     * Récupère les informations du créancier en fonction de la plateforme.
     *
     * @param plateforme - Un objet contenant les informations de la plateforme, dont la clé 'nom'.
     * @returns Un objet contenant le créancier, la société et l'IBAN associés à la plateforme.
     */
    private getCreditorInfo(plateforme: Record<string, string>): { creancier: string, societe: string, iban: string } {
        if (plateforme['nom'] === 'NATURALS-RISKS') {
            return {
                creancier: 'FR32ZZZ897557',
                societe: 'QUATREISTE',
                iban: 'FR6030002056460000460589T97'
            };
        } else {
            return {
                creancier: 'FR57ZZZ616971',
                societe: 'MEDIA IMMO',
                iban: 'FR7130002056460000230444R66'
            };
        }
    }

    /**
     * Calcule et retourne la date de prélèvement formatée selon le type de facture et la plateforme.
     *
     * @param dateGen - La date de génération initiale (peut être un objet Date ou une chaîne compatible).
     * @param typeFact - Le type de facture (ex: 'URBA').
     * @param plateforme - Un objet contenant les informations de la plateforme, notamment la propriété 'type'.
     * @returns La date de prélèvement formatée sous forme de chaîne ('dd-MM-Y', locale 'fr-FR').
     *
     * - Si le type de facture est 'URBA' et le type de plateforme est 'NOT', ajoute 2 mois à la date de génération.
     * - Si le type de facture est 'URBA' et le type de plateforme est 'EP', ajoute 1 mois à la date de génération et place le jour au dernier du mois.
     * - Sinon, retourne la date de génération formatée.
     */
    private getDatePrelevement(dateGen: any, typeFact: string, plateforme: Record<string, string>) {
        if (typeFact.toUpperCase() == 'URBA' && plateforme['type'].toUpperCase() == 'NOT') {
            const date = new Date(dateGen);
            date.setMonth(date.getMonth() + 2);
            return formatDate(date, 'dd-MM-Y', 'fr-FR');
        } else if (typeFact.toUpperCase() == 'URBA' && plateforme['type'].toUpperCase() == 'EP') {
            const date = new Date(dateGen);
            date.setMonth(date.getMonth() + 1, 0);
            return formatDate(date, 'dd-MM-Y', 'fr-FR');
        } else {
            return formatDate(dateGen, 'dd-MM-Y', 'fr-FR');
        }

    }

    /**
     * Nettoie un IBAN en supprimant tous les espaces et en le convertissant en majuscules.
     *
     * @param iban - La chaîne IBAN à nettoyer.
     * @returns L'IBAN nettoyé, sans espaces et en majuscules. Retourne une chaîne vide si l'IBAN est indéfini ou vide.
     */
    private cleanIban(iban: string): string {
        return iban ? iban.toUpperCase().replace(/\s+/g, '') : '';
    }

    /**
     * Nettoie une chaîne BIC en supprimant tous les espaces et en la convertissant en majuscules.
     *
     * @param bic - La chaîne BIC à nettoyer.
     * @returns La chaîne BIC nettoyée (sans espaces, en majuscules), ou une chaîne vide si la valeur d'entrée est falsy.
     */
    private cleanBic(bic: string): string {
        return bic ? bic.toUpperCase().replace(/\s+/g, '') : '';
    }

    /**
     * Calcule le montant total TTC de toutes les factures fournies.
     *
     * @param factures - Un tableau (ou tableau de tableaux) d'objets facture, chaque objet pouvant contenir une propriété `montantTTC`.
     * @returns Le montant total TTC de toutes les factures. Si une facture ne possède pas de `montantTTC`, elle est considérée comme 0.
     */
    private montantTotal(factures: any[]): number {

        return Object.values(factures)
            .flat() // aplatit tous les tableaux de factures en un seul
            .reduce((total, facture) => total + (facture.montantTTC || 0), 0);
    }

    /**
     * Calcule le nombre total de factures à partir d'un objet regroupant les factures par date.
     *
     * @param facturesParDate - Un objet dont les clés sont des dates (au format string) et les valeurs sont des tableaux de factures.
     * @returns Le nombre total de factures présentes dans tous les tableaux.
     */
    private nombreTotalFactures(facturesParDate: Record<string, any[]>): number {
        return Object.values(facturesParDate)
            .reduce((total, factures) => total + factures.length, 0);
    }

    /**
     * Arrondit une valeur numérique à deux décimales.
     *
     * @param value - La valeur à arrondir.
     * @returns Le nombre arrondi à deux décimales.
     */
    private roundToTwoDecimals(value: number): number {
        return Math.round(value * 100) / 100;
    }


}
