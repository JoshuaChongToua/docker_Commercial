import {Departements} from "./departements.interface";

export interface UserCommercial {
    id: number,
    roles: Array<string>
    nom: string,
    prenom: string,
    email: string,
    mail: string,
    username: string,
    compte_bloque: boolean
    departements: Departements[]
}
