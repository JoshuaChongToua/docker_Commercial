import {UserCommercial} from "./userCommercial.interface";

export interface Departements {
    id: number
    nom: string;
    code: string;
    codeRegion: string;
    numero: string;
    users: UserCommercial[]
}
