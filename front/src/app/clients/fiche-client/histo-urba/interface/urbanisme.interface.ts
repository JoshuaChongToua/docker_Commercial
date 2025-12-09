export interface Urbanisme {
    id: number,
    type: number,
    etat: number,
    cle: string,
    created_at: Date
    generated_at: Date
    user: {
        id: number,
    },
    facture: {
        id: number,
        type: string,
    },
    packUrba: {
        id: number,
        etat: number,
    },
    commandeGenapi: {},
    notifications: {},
    statutPaiement: {}
    reference_dossier: string,
    vendeur: string,
    acquereur: string,
    adresse: string,
    cp: string,
    ville: string,
    user_id: number,
    facture_id: number,
    pack_urba_id: number,
    commentaire: string,

}
