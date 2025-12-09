<?php

namespace App\Service;

use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ErpApiService
{
    private $url = "https://ernmtapi.media-immo.fr/API/GetAccess";
    private $cle = "1603ab62dc0f30ad36da91dc29067c7e69331cb4";
    private $token;

    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly LoggerInterface $logger,
    ) {}

    /**
     * Envoie une commande à un service externe avec les informations fournies.
     *
     * @param array $data Les données relatives à la commande, incluant les parcelles et les informations ERP.
     * @param int $erp_id L'identifiant ERP spécifique de la commande.
     * @param object $user L'utilisateur effectuant cette action, contenant des informations comme l'identifiant client.
     *
     * @return mixed Retourne la première clé de la commande si elle a réussi, ou `false` en cas d'échec.
     */
    public function sendCommande($data, $erp_id, $user)
    {
        $parcelles = [];
        foreach ($data['parcelles'] as $parcelle) {
            $parcelles[] = [
                "prefixe" => isset($parcelle['prefixe']) ? $parcelle['prefixe'] : '',
                "section" => $parcelle['section'],
                "numero"  => $parcelle['numero_parcelle']
            ];
        }

        $values = [
            "action" => "commandes",
            "apiKey" => $this->cle,
            "numClient" => $user->getId(),
            "georisques" => 1,
            "withGeorisques" => $data['parametres_erp']['joindre_georisques'],
            "commandes" => [
                [
                    "idERNMT" => $erp_id,
                    "adresse" => $data['informations_erp']['adresse_bien'],
                    "cp" => $data['informations_erp']['code_postal'],
                    "ville" => $data['informations_erp']['ville'],
                    "transac" => $data['informations_erp']['type_bien'],
                    "transac1" => $data['informations_erp']['nom_prenom_vendeur'],
                    "transac2" => $data['informations_erp']['nom_prenom_acquereur'],
                    "numDossier" => $data['informations_erp']['reference_dossier'],
                    "cadastre" => $parcelles,
                    "commentaire" => $data['informations_erp']['commentaire'],
                    "assurance" => 1,
                    "test" => false,
                ]
            ]
        ];


        $retour = $this->httpClient->request('POST', $this->url, ['body' => $values]);

        
        $retour = json_decode($retour->getContent());
        return isset($retour->CLES) ? $retour->CLES[0] : false;
    }

    /**
     * Traite une requête vers l'ERP en ligne pour la création ou la gestion d'une action spécifique.
     *
     * @param object $data Données de l'ERP contenant les informations nécessaires pour l'action.
     * @param object $user Utilisateur courant initiant l'action.
     * @param string|null $cle Clé optionnelle pour identifier une action existante ou en cours.
     *
     * @return mixed Retourne la réponse du service externalisé ou false en cas d'échec.
     */
    public function erpEnLigne($data, $user, $cle = null, $passerelle = false) {
        $values = [
            'apiKey' 	=> $this->cle,
            'numClient' => $user->getId(),
            'commandeEvent' => $passerelle ? 'closeCommandePasserelle' : 'parent.closeErpEnLigne',
            'endEvent' => $passerelle ? 'closeErpEnLignePasserelle' : 'parent.closeErpEnLigne',
            "georisques" => 1,
            "withGeorisques" => $data->parametres_erp->joindre_georisques,
        ];

        if ($cle)
        {
            $values["action"] = "terminerRenouveler";
            $values["oldKey"] = $cle;
        } else {
            $values["action"] = "creation";
            $values["adresse"] = $data->informations_erp->adresse_bien;
            $values["cp"] = $data->informations_erp->code_postal;
            $values["ville"] = $data->informations_erp->ville;
            $values["assurance"] = '1';
        }

        $retour = $this->httpClient->request('POST', $this->url, ['body' => $values]);
        $retour = json_decode($retour->getContent());
        return $retour->RESPONSE ?? false;
    }

    /**
     *
     */
    public function getErpFile(string $cle)
    {
        $urlData = 'https://ernmtapi.media-immo.fr/tools/downloadLinks-' . $cle . '.json';
        $retour = $this->httpClient->request('POST', $urlData);
        if ($retour == null) {
            $this->logger->error('Fichier Erp non trouvé : ', ['cle' => $cle]);
        }
        $retour = json_decode($retour->getContent());
        return $retour;
    }

    /**
     * Récupère le QR code associé à une clé donnée depuis un service externe.
     *
     * @param string $cle Clé utilisée pour générer l'URL et interroger le service externe.
     * @return mixed Données décodées du QR code retournées par le service ou null si une erreur survient.
     */
    public function getErpQrCode(string $cle)
    {
        $urlQrcode = 'https://synthese-erp.media-immo.fr/Get-URL-' . $cle . '.json';
        $retour = $this->httpClient->request('POST', $urlQrcode);
        if ($retour == null) {
            $this->logger->error('QRcode non trouvé : ', ['cle' => $cle]);
        }
        $retour = json_decode($retour->getContent());
        return $retour;
    }

    /**
     * Renouvelle une commande ou termine un renouvellement en fonction du type spécifié.
     *
     * @param int $type Le type d'action à effectuer (1 pour terminer le renouvellement, 2 pour renouveler les commandes).
     * @param string $cle La clé associée à l'utilisateur pour effectuer l'action.
     * @param object $user L'utilisateur pour lequel l'action est effectuée.
     *
     * @return mixed Retourne les nouvelles clés générées ou false si aucune clé n'a été retournée par l'API.
     */
    public function renouveler($type, string $cle, $user) {
        $values = array(
            'apiKey' => $this->cle,
            'numClient' => $user->getId(),
            'oldKeys' => [$cle],
            'commandeEvent' => 'parent.closeErpCommande',
            'endEvent' => 'parent.closeErpEnLigne',
            'georisques' => 1,
            'withGeorisques' => $user->getParametresCompte()->isJoindreGeorisques(),
        );

        switch ($type) {
            case 1:
                $values['action'] = 'terminerRenouveler';
                $values['oldKey'] = $cle;
                break;
            case 2:
                $values['action'] = 'renouvelerCommandes';
                $values['oldKeys'] = [$cle];
                break;
        }

        $retour = $this->httpClient->request('POST', $this->url, ['body' => $values]);
        if ($type == 1)
        {
            $retour = json_decode($retour->getContent())->RESPONSE->CLE;
        } else
        {
            $retour = json_decode($retour->getContent())->CLES[0];
        }

        return $retour;
    }


    public function  sendFichierArpentage($uploadedFile,$filename, $cleRea)
    {
        $urlArpentage = 'http://ernmtapi.media-immo.fr/tools/fichierArpentage.json';

        $retour = $this->httpClient->request('POST', $urlArpentage, [
            'body' => [
            'file' => fopen($uploadedFile->getRealPath(),'r') ,
            'key' => $cleRea,
            'fileName' => $filename,
            ],
        ]);
        
        return $retour;

    }
}
