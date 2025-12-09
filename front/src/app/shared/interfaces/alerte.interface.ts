//TODO voir pour le type de etat

export interface Alerte {
    id: number,
    categorie: string,
    etat: string | number | boolean,
    commentaire: string,
    traite_par: {},
    cree_par: {
        id: number,
        username: string,
        nom: string,
        prenom: string
    },
    sujet: string,
    created_at: Date,
    updated_at: Date,
    masquer: boolean,
    attribue_a: {
        id: number,
        username: string,
        nom: string,
        prenom: string
    },
    plateforme_client: {
        id: number,
        libelle: string
    },
    id_client: number,
    date_debut: Date,
    date_fin: Date
    societe: string
}
