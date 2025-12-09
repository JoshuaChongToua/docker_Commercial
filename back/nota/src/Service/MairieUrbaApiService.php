<?php

namespace App\Service;

use App\Entity\Urbanisme;
use DateTimeImmutable;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class MairieUrbaApiService 
{
    private $url = "https://mairie-urba.media-immo.fr/api/";
    private $cle = '$2y$10$oAVp3c.UCPOs7QjiQ/o.iuTgK';

	public function __construct(private readonly HttpClientInterface $httpClient)
	{
        
	}

    /**
     * Envoie une demande de certificat d'urbanisme (CU) à l'API externe et, en cas de succès,
     * effectue une clôture tacite du dossier.
     *
     * @param array $data Données nécessaires pour la demande de CU, incluant des informations sur l'urbanisme et les parcelles.
     * @param int $urba_id Identifiant de l'urbanisme concerné.
     * @param int $user_id Identifiant de l'utilisateur qui effectue la demande.
     * @param string $select Type de certificat sélectionné ('cua' pour type A, tout autre valeur pour type B).
     *
     * @return string|bool Retourne la clé de la demande si elle a réussi, ou false en cas d'échec.
     *
     * @throws \Exception Lance une exception en cas d'erreur dans la manipulation des dates.
     */
    public function sendCu($data, $urba_id, $user_id, $select)
    { 
        $parcelles = [];
        foreach ($data['parcelles'] as $parcelle) {
            $parcelles[] = [
                "prefixeCad" => $parcelle['prefixe'],
                "sectionCad" => $parcelle['section'],
                "numeroCad"  => $parcelle['parcelle'] ?? $parcelle['numero_parcelle']
            ];
        }

        $adresse=$data['informations_urbanisme']['adresse_bien'];
        $complements = ['bis', 'ter', 'quater', 'quinquies' ];
        $regexComplements = implode('|', $complements);
        if (preg_match('/^(\d+(?:\s*(?:' . $regexComplements . '))?)/i', $adresse, $matches)) {
                $numero = $matches[1]; 
            } else {
                $numero = ''; // Aucun numéro détecté
            }


         $rue= trim(preg_replace('/^\d+(?:\s*(?:' . $regexComplements . '))?\s*/i', '', $adresse));   

        $values = [
            "cleApi" => $this->cle,
            "refDossier" => $data['informations_urbanisme']['reference_dossier'] ?? '',
            "adresse" =>  $rue,// $data['informations_urbanisme']['adresse_bien'],
            "cp" => $data['informations_urbanisme']['code_postal'],
            "ville" => $data['informations_urbanisme']['ville'],
            "insee" => $data['informations_urbanisme']['insee'],
            "refClient" => $user_id,
            "parcelles" => json_encode($parcelles),
            "idUrba" => $urba_id,
            "numero" =>$numero,
            "lieuDit" => $data['informations_urbanisme']['lieu_dit'],
            "bp" => $data['informations_urbanisme']['boite_postale'],
            "cedex" => $data['informations_urbanisme']['cedex'],
            "noteBatiment" => $data['c_u_b']['c_u_b_commentaire_CU_2_localisation'],
            "noteDescription" => $data['c_u_b']['c_u_b_commentaire_CU_2'],
            "noteDestination" => $data['c_u_b']['c_u_b_commentaire_destination'],
            "typeCertificat" => $select == 'cua' ? 'A' : 'B',
            "save" => 1,
            "test" => 0,
            //"cu3" => $data['c_u_b']['cu3'],
            //"fichierAdd"=> $data['c_u_b']['fichierAdd']
        ];
       
     

       
        $boundary = uniqid();
        $body = '';

        foreach ($values as $key => $value) {
            $body .= "--$boundary\r\n";
            $body .= "Content-Disposition: form-data; name=\"$key\"\r\n\r\n";
            $body .= $value."\r\n";
        }
      
        foreach ( $data['c_u_b']['cu3'] as $file) {
          
            $body .= "--$boundary\r\n";
            $body .= "Content-Disposition: form-data; name=\"cu3\"; filename=\"{$file['filename']}\"\r\n";
            $body .= "Content-Type: application/pdf\r\n\r\n"; // adapte selon ton type
            $body .= stream_get_contents($file['contents']) . "\r\n";
        }
        $body .= "--$boundary--\r\n";

        foreach ( $data['c_u_b']['fichierAdd'] as $file) {
           
            $body .= "--$boundary\r\n";
            $body .= "Content-Disposition: form-data; name=\"fichier\"; filename=\"{$file['filename']}\"\r\n";
            $body .= "Content-Type: application/pdf\r\n\r\n"; // adapte selon ton type
            $body .= stream_get_contents($file['contents']) . "\r\n";
        }

        $body .= "--$boundary--\r\n";

		$retour = $this->httpClient->request('POST', $this->url.'setDemande', [
        'headers' => [ 'Content-Type' => 'multipart/form-data; boundary='.$boundary ],
        'body' => $body,
        ]);
       
        $retour=json_decode($retour->getContent());

        if (isset($retour->success) && $retour->success == 1) {
            $values = [
                "cleApi" => $this->cle,
                "cleDemande" => $retour->cle, 
                "refClient" => $user_id
            ];

        $this->httpClient->request('POST', $this->url.'clotureTaciteDevPartenaire', ['body' => $values]);
    }
        
        return isset($retour->success) && $retour->success == 1 ? $retour->cle :  false;
    }

    /**
     * Envoie une requête POST pour télécharger un document PDF.
     *
     * @param string $cle La clé urba pour identifier le document à télécharger.
     * @return string Le contenu du PDF téléchargé.
     */
    public function getPdf($cle)
    {
        $values = [
            'cleApi' => $this->cle,
            'cleUrba' => $cle
        ];
        $retour = $this->httpClient->request('POST', $this->url.'telechargerCu', ['body' => $values]);
        return $retour->getContent();
    }

    public function annulerCu(Urbanisme $urba)
    {
        $values = [
            'cleApi' => $this->cle,
            'key' => $urba->getCle(),
            'refClient' => $urba->getUser()->getId(),
        ];

        $retour = $this->httpClient->request('POST', $this->url . 'annulerDemandeCu', ['body' => $values]);
        return json_decode($retour->getContent());
    }
}