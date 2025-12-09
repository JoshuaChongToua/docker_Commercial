import {PieceJointe} from "./pieceJointe.interface";

export interface Message {
    id: number,
    contenu: string,
    created_at: Date,
    auteur: number,
    piece_jointes: PieceJointe[]

}
