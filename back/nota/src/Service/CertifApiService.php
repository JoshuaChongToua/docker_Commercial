<?php

namespace App\Service;

use App\Entity\Urbanisme;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class CertifApiService
{
    private $url = "https://certif.media-immo.fr/Demande/";
    private $cle = "de54a30d3104372079d0e15059b420c2a46994b9";

    public function __construct(private readonly HttpClientInterface $httpClient) {}

    /**
     * Envoie un certificat en fonction des données fournies et du type spécifié.
     *
     * Cette méthode construit les données nécessaires, formate les informations sur les parcelles,
     * détermine le type de certificat en fonction du type fourni, et effectue une requête HTTP POST
     * pour créer une demande.
     *
     * @param array $data Données liées au certificat, incluant les informations sur les parcelles, l'urbanisme et autres détails.
     * @param int $urba_id Identifiant unique de l'objet urbanistique.
     * @param object $user Objet utilisateur contenant des informations sur le client (identifiant, nom, prénom).
     * @param string $type Type de certificat ('chnps', 'ca', 'cn', 'cc').
     *
     * @return string|bool Retourne la clé de succès si la demande a été créée avec succès, sinon retourne false.
     */
    public function sendCertif($data, $urba_id, $user, $type)
    {
        $parcelles = [];
        foreach ($data['parcelles'] as $parcelle) {
            $parcelles[] = [
                "prefixeCad" => isset($parcelle['prefixe']) ? $parcelle['prefixe'] : '',
                "sectionCad" => $parcelle['section'],
                "numeroCad"  => $parcelle['parcelle'] ?? $parcelle['numero_parcelle']
            ];
        }

        switch ($type) {
            case 'chnps':
                $type = 1;
                break;
            case 'ca':
                $type = 2;
                break;
            case 'cn':
                $type = 3;
                break;
            case 'cc':
                $type = 4;
                break;
        }

        $values = [
            "cle" => $this->cle,
            "numDossier" => $data['informations_urbanisme']['reference_dossier'],
            "adresse" => $data['informations_urbanisme']['adresse_bien'],
            "cp" => $data['informations_urbanisme']['code_postal'],
            "ville" => $data['informations_urbanisme']['ville'],
            "insee" => $data['informations_urbanisme']['insee'],
            "commentaire" => $data['informations_urbanisme']['commentaire'],
            "refClient" => $user->getId(),
            "type" => $type,
            "parcelles" => $parcelles,
            "idUrba" => $urba_id,
            "dateSignature" => 0,
            "nomClient" => $user->getNom() . ' ' . $user->getPrenom(),
            "dev" => 0
        ];

        $retour = $this->httpClient->request('POST', $this->url . 'CreerDemande', ['body' => $values]);
        $retour = json_decode($retour->getContent());

        return isset($retour->SUCCESS) ? $retour->SUCCESS->CLE : false;
    }

    /**
     * Récupère un fichier PDF en fonction du type et de la clé fournis.
     *
     * @param string $type Le type de fichier PDF demandé.
     * @param string $cle La clé utilisée pour identifier le fichier PDF.
     * @return string Le contenu du fichier PDF récupéré.
     */
    public function getPdf($type, $cle)
    {
        $retour = $this->httpClient->request('GET', $this->url . 'Download-' . $type . '-' . $cle . ".pdf");
        return $retour->getContent();
    }

    public function annulerCertif(Urbanisme $urba)
    {
        $retour = $this->httpClient->request('POST', $this->url . 'Annuler-'.$urba->getCle().'.json', ['body' => ['cle' => $this->cle]]);
        return json_decode($retour->getContent());
    }
}
