export interface Achat {
  moyen_paiement: string;
  montantHT: number;
  montantTTC: number;
  created_at: Date; // ou `Date` si tu le convertis en Date
  type:  string;
  etude: {
    id: number;
    societe: string;
      }
  prestation: {
    nb_credits: number;
    type: string;
      }
  plateforme: string;
  }

