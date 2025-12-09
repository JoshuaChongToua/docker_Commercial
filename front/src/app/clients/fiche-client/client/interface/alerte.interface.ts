export interface Alerte {

    id: number,
    id_client: number,
    traite_par: number,
    id_user: number,
    categorie: string,
    etat: string,
    date: Date,
    date_format: Date,
    commentaire: string,
    sujet: string,
    created_at: Date,
    updated_at: Date
}
