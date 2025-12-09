import {Departements} from "./departements.interface";

export interface Regions {
    nom:string,
    code:string,
    departements: Departements[] | null
}
