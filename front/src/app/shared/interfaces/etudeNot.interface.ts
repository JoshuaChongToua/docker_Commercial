import {UserNot} from "./userNot.interface";

export interface EtudeNot {
    id: number,
    crpcen: string,
    siren: string,
    siret: string,
    societe: string,
    forme_juridique: string,
    telephone: string,
    adresse: string,
    ville: string,
    cp: string,
    // factures: Array<Facture>,
    facturation_differente: boolean,
    adresse_facturation: string,
    cp_facturation: string,
    ville_facturation: string,
    credit: {
        solde:number
    },
    // abonnements: Abonnement[]
    horaires: [],
    tenant_id: number,
    users: UserNot[],
    created_at: Date

}
