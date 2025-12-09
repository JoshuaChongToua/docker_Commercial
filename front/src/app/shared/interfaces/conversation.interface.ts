import {Message} from "./message.interface";
import {UserNot} from "./userNot.interface";

export interface Conversation {

    id: number,
    titre: string,
    lu: boolean,
    luByCommercial: boolean,
    created_at: Date,
    updated_at: Date,
    commercial: number,
    user: UserNot,
    service: {
        libelle: string,
        slug: string
    },
    messages: Message[],
    notifications: { [key: string]: Notification },
    updated_hour: Date
}
