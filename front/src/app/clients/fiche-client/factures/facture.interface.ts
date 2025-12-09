export interface Facture {
    id: number,
    abonnement_id: number,
    numero: string,
    moyen_paiement: string,
    paye: boolean,
    montant_ht: number,
    montant_ttc: number,
    export_sage: boolean,
    created_at: Date,
    type: string,
    etude: {
        id:number
    },
    statut_paiement_id: number,
    etat: string,
    prestation :{

        id: number,
        nb_credits: number,
    }
    offre_id: number,
    notification_fin_pack: string
}
