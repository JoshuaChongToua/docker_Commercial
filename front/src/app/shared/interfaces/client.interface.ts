import {Facture} from "../../clients/fiche-client/factures/facture.interface"
import {UserNot} from "./userNot.interface"
import {Logiciel} from "./logiciel.interface";

export interface Client {
    plateforme: string
    id: number,
    crpcen: string,
    siren: string,
    siret: string,
    societe: string,
    forme_juridique: any,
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
        solde: number,
        solde_dernier_achat: number,
    },
    // abonnements: Abonnement[]
    horaires: [],
    tenant_id: number,
    users: UserNot[],
    created_at: Date,
    factures: Facture[]
    logiciel: Logiciel

}
