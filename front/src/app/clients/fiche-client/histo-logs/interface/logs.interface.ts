export interface Logs {
    id: number;
    modification: string;
    avant: string;
    apres: string;
    client_id: number;
    dateModif: Date | string;
    plateforme_client: string;

    user: {
        username: string;
        nom: string;
        prenom: string;
        id?: number;
    };
}
