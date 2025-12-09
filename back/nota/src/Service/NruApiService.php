<?php

namespace App\Service;

use App\Entity\Urbanisme;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class NruApiService
{
    private $url = "https://nru-api.media-immo.fr/Demande/";
    private $cle = "a0c4fd358c14dd2c98c98ccb6cf5903d13fc1552";

    public function __construct(private readonly HttpClientInterface $httpClient) {}

    /**
     * Envoie une nouvelle demande d'urbanisme avec les données données, crée les structures nécessaires
     * et les transmet via une requête HTTP POST.
     *
     * @param array $data Données contenant les informations d'urbanisme et les parcelles associées.
     * @param int $urba_id Identifiant unique lié à l'urbanisme.
     * @param int $user_id Identifiant unique de l'utilisateur effectuant la demande.
     * @param string $type Type de demande, "nru" ou autre.
     *
     * @return string|false Retourne la clé de succès si disponible, sinon retourne false.
     */
    public function sendNru($data, $urba_id, $user_id, $type)
    {
        $parcelles = [];
        foreach ($data['parcelles'] as $parcelle) {
            $parcelles[] = [
                "prefixeCad" => isset($parcelle['prefixe']) ? $parcelle['prefixe'] : '',
                "sectionCad" => $parcelle['section'],
                "numeroCad"  => $parcelle['parcelle'] ?? $parcelle['numero_parcelle']
            ];
        }

        $values = [
            "numDossier"      => $data['informations_urbanisme']['reference_dossier'],
            "adresse"         => $data['informations_urbanisme']['adresse_bien'],
            "cp"              => $data['informations_urbanisme']['code_postal'],
            "ville"           => $data['informations_urbanisme']['ville'],
            "insee"           => $data['informations_urbanisme']['insee'],
            "commentaire"     => $data['informations_urbanisme']['commentaire'],
            "refClient"       => $user_id,
            "type"            => $type == 'nru' ? 1 : 2,
            "cle"             => $this->cle,
            "parcelles"       => $parcelles,
            "idUrba"          => $urba_id,
            "dateSignature"   => 0,
            "dev" => 0
        ];

        $retour = $this->httpClient->request('POST', $this->url . 'CreerDemande', ['body' => $values]);
        $retour = json_decode($retour->getContent());

        return isset($retour->SUCCESS) ? $retour->SUCCESS->CLE : false;
    }

    /**
     * Récupère le contenu PDF depuis une URL construite basée sur les paramètres fournis.
     *
     * @param string $type Le type de document à récupérer.
     * @param string $cle La clé associée au document.
     *
     * @return string Le contenu du fichier PDF obtenu.
     */
    public function getPdf($type, $cle)
    {
        $retour = $this->httpClient->request('GET', $this->url . 'Download-' . $type . '-' . $cle . ".pdf");
        return $retour->getContent();
    }

    /**
     *
     */
    public function getInfosXml($urba)
    {
        $values = [
            'refClient' => $urba->getUser()->getId(),
            'key' => $urba->getCle(),
            'cle' => $this->cle
        ];

        $retour = $this->httpClient->request('POST', $this->url . 'GetDetail.xml', ['body' => $values]);
        
        return $retour->getContent();
    }

    public function annulerNru(Urbanisme $urba)
    {
        $values = [
            'cle' => $this->cle,
            'key' => $urba->getCle(),
            'refClient' => $urba->getUser()->getId(),
        ];

        $retour = $this->httpClient->request('POST', $this->url . 'Annuler', ['body' => $values]);
        return json_decode($retour->getContent());
    }

    public  function sendFichierArpentage(Urbanisme $urba, $file) 
    {
        $values = [
            'cle' => $this->cle,
            'key' => $urba->getCle(),
            'refClient' => $urba->getUser()->getId(),
        ];
        $values[] = $file;

        $retour = $this->httpClient->request('POST', $this->url . 'Annuler', ['body' => $values]);
        return json_decode($retour->getContent());
    }
}
