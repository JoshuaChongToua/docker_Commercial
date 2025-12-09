import { UserNot } from "./userNot.interface";

export interface StatutPaiement {
  id: number;
  plateforme: string;
  statut: number;
  created_at: string;
  etude: {
    id: number;
    societe: string;
    telephone: string;
     users: UserNot[]
  };
}
