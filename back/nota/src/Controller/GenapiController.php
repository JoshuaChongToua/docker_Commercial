<?php

namespace App\Controller;

use App\Repository\UserRepository;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use function Symfony\Component\DependencyInjection\Loader\Configurator\env;

class GenapiController extends AbstractController
{
    private $token;
    private $tenantId;

    private $baseUrlGenapi_connexion;
    private $baseUrlGenapi;


    public function __construct(private HttpClientInterface $client, private UserRepository $userRepository)
    {
//        $_ENV['APP_ENV'] == 'prod' ? $this->baseUrlGenapi_connexion = "https://login-public.genapicloud.com/Authorization/OAuth/Token" : $this->baseUrlGenapi_connexion = "https://login-public-pprod.genapicloud.com/Authorization/OAuth/Token";
//        $_ENV['APP_ENV'] == 'prod' ? $this->baseUrlGenapi = "https://api-public.genapicloud.com/" : $this->baseUrlGenapi = "https://api-public-pprod.genapicloud.com/";
        $this->baseUrlGenapi_connexion = $_ENV['GENAPI_URL_CONNEXION_PROD'];
        $this->baseUrlGenapi = $_ENV['GENAPI_URL_API_PROD'];
    }

    /**
     * Route pour établir une connexion avec l'API Genapi.
     *
     * @return Response Une réponse JSON indiquant le succès ou l'échec de la connexion.
     * @throws Exception En cas d'erreur lors de la communication avec l'API Genapi.
     */
    #[Route('/api/genapi', name: 'app_genapi_connexion', methods: 'GET')]
    public function connexionGenapi(): Response
    {
        if (!$this->tenantId) {
            $this->tenantId = $this->getUser()->getTenantId();
        }

        if ($this->tenantId == 70)
        {
            $this->baseUrlGenapi_connexion = $_ENV['GENAPI_URL_CONNEXION_DEV'];
            $this->baseUrlGenapi = $_ENV['GENAPI_URL_API_DEV'];
            define('GENAPI_CREDENTIALS', $this->basicCredentials($_ENV['GENAPI_USERNAME_DEV'],$_ENV['GENAPI_PASSWORD_DEV']));
        } else {
            define('GENAPI_CREDENTIALS', $this->basicCredentials($_ENV['GENAPI_USERNAME_PROD'],$_ENV['GENAPI_PASSWORD_PROD']));
        }

        $scopes = $this->urlEncodedScopes();

        try {
            $curl = curl_init();


            curl_setopt_array($curl, array(
                CURLOPT_URL => $this->baseUrlGenapi_connexion,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => "grant_type=client_credentials&scope={$scopes}",
                CURLOPT_HTTPHEADER => [
                    "Content-Type: application/x-www-form-urlencoded",
                    "tenantId:" . $this->tenantId . "",
                    "Authorization: Basic " . GENAPI_CREDENTIALS . ""
                ],
                CURLOPT_SSL_VERIFYHOST => 0,
                CURLOPT_SSL_VERIFYPEER => FALSE,
                CURLOPT_SSLVERSION => 1

            ));

            $response = curl_exec($curl);
            curl_close($curl);


            $this->token = json_decode($response, true)['access_token'];

            if ($this->token != '' && $this->token != null) {
                return new JsonResponse(['message' => 'connexion réalisée avec succès', 'success' => true]);
            } else {
                return new JsonResponse(['message' => 'echec lors de la connexion -> token incorrect', 'success' => false]);
            }
        } catch (Exception $e) {
            return $this->json($e->getMessage());
        }
    }

    /**
     *
     */
    public function basicCredentials($username, $password)
    {
        return base64_encode("{$username}:{$password}");
    }

    /**
     * Renvoie les scopes encodés pour une requête URL.
     *
     * @return string Chaîne contenant les scopes encodés.
     */
    public function urlEncodedScopes()
    {
        $scopes = [
            "actes.client:read",
            "actes.partenaire:read",
            "actes.immeuble:read",
            "actes.sousdossier:read",
            "actes.sousdossier.links:read",
            "actes.sousdossier.document:write",
            "actes.client.document:write",
            "actes.document:write",
            "actes.document:read"
        ];
        return urlencode(implode(" ", $scopes));
    }

    /**
     * Gère l'envoi d'une requête à l'API Genapi.
     *
     * Cette méthode est accessible via les méthodes HTTP GET et POST.
     * Elle vérifie d'abord si un token est disponible, et si ce n'est pas le cas, elle établit une connexion avec Genapi.
     * Elle extrait les informations de la requête entrante (méthode et endpoint),
     * construit les en-têtes nécessaires à l'appel API, en particulier l'autorisation avec le token,
     * puis effectue la requête vers Genapi.
     *
     * En cas de succès, elle retourne la réponse de l'API avec un statut HTTP 200.
     * En cas d'erreur, elle capture les exceptions et retourne un message d'erreur avec un statut HTTP 500.
     *
     * @param Request $request La requête HTTP reçue contenant les données nécessaires à l'appel API.
     *
     * @return Response La réponse HTTP contenant le contenu de la réponse de l'API ou un message d'erreur.
     */
    #[Route('/api/genapi/sendRequest', name: 'app_genapi_search_by_name', methods: ['GET', 'POST'])]
    public function sendRequestToGenapi(Request $request)
    {
        if (!$this->token) {
            $this->connexionGenapi();
        }

        $method = json_decode($request->getContent(), true)['method'];
        $endpoint = json_decode($request->getContent(), true)['endpoint'];

        $headers = [
            'tenantId' => $this->tenantId,
            'Authorization' => 'Bearer ' . $this->token,
            'Content-Type' => 'application/json'
        ];

        try {
            $response = $this->client->request($method, $this->baseUrlGenapi . $endpoint, ['headers' => $headers]);
            $content = $response->getContent();
        } catch (\Exception $e) {
            return new JsonResponse(['error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return new Response($content, 200, []);
    }


    /**
     * Upload un fichier PDF vers Genapi en deux étapes : création d'un Edocument, puis envoi du fichier.
     *
     * Cette méthode :
     * 1. Établit une connexion à l'API Genapi avec le tenantId
     * 2. Récupère l'identifiant du sous-dossier lié à la commande Genapi.
     * 3. Crée un Edocument avec le hash MD5 du fichier PDF.
     * 4. Upload le fichier vers Genapi dans l'Edocument précédemment créé.
     *
     * @return JsonResponse|array Liste contenant les informations du fichier envoyé (nom, id Edocument, réponse d'upload).
     *
     */
    public function uploadFiles($files, $fileUrls, $sousDossierId, $tenantId = null, $fromRetour = false, $justif = null)
    {
        if ($tenantId !== null) {
            $this->tenantId = $tenantId;
        }
        if (!$this->token) {
            $this->connexionGenapi();
        }
        $uploadedFiles = [];
        if ($fromRetour) {
            if ($fileUrls){
                $urba = $fileUrls[0];
            }
            $fileUrls = [];
            $newFiles = [];

            foreach ($files as $file) {
                if (isset($file->URL)) {
                    $fileUrls[] = $file->URL;
                    $fileContent = file_get_contents($file->URL);

                    $tempPath = tempnam(sys_get_temp_dir(), 'upload_');
                    file_put_contents($tempPath, $fileContent);

                    $originalName = basename(parse_url($file->URL, PHP_URL_PATH));
                    $prefixe = explode("-", $originalName)[0];
                    switch ($prefixe) {
                        case "COMPLET":
                            $prefixe = "ERP_COMPLET";
                            break;
                        case "ESRIS":
                            $prefixe = "ERP";
                            break;
                    }
                    $mimeType = mime_content_type($tempPath);
                } else {
                    $tempPath = tempnam(sys_get_temp_dir(), 'pdf_');
                    file_put_contents($tempPath, $file);
                    $mimeType = mime_content_type($tempPath);
                    switch ($urba->getType()) {
                        case 1:
                        case 2:
                            if ($urba->getEtat() == 9) {
                                $prefixe = "Attestation tacite";
                            } else {
                                $prefixe = "CU";
                            }
                            break;

                        case 3:
                            $prefixe = "NRU";
                            break;

                        case 4:
                            $prefixe = "DPC";
                            break;

                        case 6:
                            $prefixe = "CA";
                            break;

                        case 7:
                            $prefixe = "CC";
                            break;

                        case 8:
                            $prefixe = "CN";
                            break;

                        case 9:
                            $prefixe = "CHNPS";
                            break;
                    }

                    $prefixe = $prefixe . '.pdf';
                }

                $uploadedFile = new UploadedFile(
                    $tempPath,
                    $prefixe,
                    $mimeType,
                    null,
                    true
                );

                $newFiles[] = $uploadedFile;
            }

            if ($justif)
            {
                $newFiles[] = new UploadedFile(
                    $justif,
                    'JUSTIFICATIF_ERP.pdf',
                    mime_content_type($justif),
                    null,
                    true
                );
            }
            $files = $newFiles;
        }
        foreach ($files as $index => $file) {
            if ($fileUrls) {
                $url = $fileUrls[$index];
                $extension = $url ? pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) : 'pdf';
                $nomFichier = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . '.' . $extension  ;
            } else {
                $nomFichier = $file->getClientOriginalName();
            }
            $md5 = md5_file($file->getPathname());

            $eFileResponse = $this->client->request('POST', "{$this->baseUrlGenapi}actes/api/v1/sousdossiers/$sousDossierId/Edocument", [
                'headers' => [
                    'tenantId' => $this->tenantId,
                    'Authorization' => "Bearer {$this->token}",
                    'Content-Type' => 'application/json'
                ],
                'json' => [
                    'intitule' => $fileUrls ? $file->getClientOriginalName() : explode('.', $nomFichier)[0],
                    'nomFichier' => $nomFichier,
                    'hashFichierUpload' => $md5,
                    'idClasseurParent' => 0
                ]
            ]);

            if ($eFileResponse->getStatusCode() >= 400) {
                return new JsonResponse([
                    'error' => 'Erreur lors de la création de l\'Edocument',
                    'status' => $eFileResponse->getStatusCode(),
                    'body' => $eFileResponse->getContent(false) // ← important !
                ], 500);
            }


            $eFile = json_decode($eFileResponse->getContent(false), true);

            if (!isset($eFile['id'])) {
                return new JsonResponse(['error' => 'Réponse de Genapi invalide (id manquant)'], 500);
            }

            $eFileId = $eFile['id'];

            $uploadResponse = $this->client->request('POST', "{$this->baseUrlGenapi}actes/api/v1/Documents/$eFileId/Data", [
                'headers' => [
                    'tenantId' => $this->tenantId,
                    'Authorization' => "Bearer {$this->token}",
                    'Content-Type' => 'multipart/form-data'
                ],
                'body' => [
                    'HashMd5' => $md5,
                    'file' => fopen($file->getPathname(), 'r')
                ]
            ]);

            if ($uploadResponse->getStatusCode() >= 400) {
                return new JsonResponse([
                    'error' => 'Erreur lors de l\'upload du fichier',
                    'status' => $uploadResponse->getStatusCode(),
                    'body' => $uploadResponse->getContent(false)
                ], 500);
            }

            $uploadedFiles[] = [
                'fileName' => $file->getClientOriginalName(),
                'eFileId' => $eFileId,
                'uploadResponse' => json_decode($uploadResponse->getContent(false), true)
            ];

            unlink($file->getPathname());

        }

        $this->tenantId = null;

        return $uploadedFiles;
    }


}
