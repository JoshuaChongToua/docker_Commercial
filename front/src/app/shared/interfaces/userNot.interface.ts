import {EtudeNot} from "./etudeNot.interface";

export interface UserNot {
    id: number,
    roles: Array<string>
    civilite: number,
    nom: string,
    prenom: string,
    email: string,
    email_communication: string,
    password_passerelle: string,
    adresse: string,
    cp: string,
    ville: string,
    code_insee: string,
    code_insee_fact: string,
    telephone_1: string,
    telephone_2: string,
    created_at: Date,
    is_grand_compte: boolean,
    parametres_compte: {
        "compte_valide": boolean,
        "compte_bloque": boolean
    },
    token_active_account: string,
    // abonnements: Array<Abonnement>,
    etude: EtudeNot
}
