<?php

namespace App\Controller;

use App\Service\PasserelleService;
use App\Service\PdfGenerator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;

class PasserelleController extends AbstractController
{
    public function __construct(
        private PasserelleService $passerelleService,
        private readonly PdfGenerator $pdfGenerator,
    ) {
    }

    #[Route('/passerelle/{logiciel}/TESTER-COMPTE.html', name: 'passerelle_tester_compte', methods: ['POST'])]
    #[OA\Post(
        description: 'La vérification du compte client permet de contrôler si le client dispose d\'un compte chez Nota-Risques-Urba.',
        summary: 'Vérification du compte client',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/x-www-form-urlencoded',
                schema: new OA\Schema(
                    required: ['cle'],
                    properties: [
                        new OA\Property(
                            property: 'cle',
                            description: 'Clé de connexion au compte. Cette clé est le résultat d\'un SHA1 de la chaine suivante : MailCompte@FAI.fr:MotDePasse',
                            type: 'string',
                            example: '0f622d619dc7a20f8faf971f3f7d375017eb72b8',
                        ),
                    ],
                    type: 'object'
                )
            )
        ),
        tags: ['Client'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Compte invalide',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 402,
                description: 'Clé non fournie',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Clé invalide',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 423,
                description: 'Compte  bloqué',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function testerCompte(Request $request)
    {
        $testCompte = $this->passerelleService->testerCompte($request);

        return $this->json($testCompte['retour'], $testCompte['code_http']);
    }

    #[Route('/passerelle/{logiciel}/ABOUT-CLIENT.html', name: 'passerelle_about_client', methods: ['POST'])]
    #[OA\Post(
        description: 'La vérification des crédits permet de connaître le nombre de crédits restants d\'un client ainsi que s\'il possède un abonnement actif.',
        summary: 'Vérification des crédits',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/x-www-form-urlencoded',
                schema: new OA\Schema(
                    required: ['cle'],
                    properties: [
                        new OA\Property(
                            property: 'cle',
                            description: 'Clé de connexion au compte. Cette clé est le résultat d\'un SHA1 de la chaine suivante : MailCompte@FAI.fr:MotDePasse',
                            type: 'string',
                            example: '0f622d619dc7a20f8faf971f3f7d375017eb72b8'
                        ),
                    ],
                    type: 'object'
                )
            )
        ),
        tags: ['Client'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Compte invalide',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 402,
                description: 'Clé non fournie',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Clé invalide',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 423,
                description: 'Compte  bloqué',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function aboutClient(Request $request)
    {
        $testCompte = $this->testerCompte($request);
        if(!json_decode($testCompte->getContent())->success) {
            return $testCompte;
        }

        $retourAboutClient = $this->passerelleService->aboutClient($request);

        $xml = new \SimpleXMLElement($retourAboutClient);
        $response = new Response($xml->asXML());
        $response->headers->set('Content-Type', 'application/xml');

        return $response;
    }

    /**
     * Gère la création d'un ERP en ligne.
     *
     * @param Request $request Requête HTTP contenant les données nécessaires.
     *
     * @return Response Réponse en JSON contenant soit le résultat de la création, soit une erreur liée au compte.
     */
    #[Route('/passerelle/{logiciel}/CREER-ESRIS-EN-LIGNE.html', name: 'passerelle_creer_erp_en_ligne', methods: ['POST'], format: 'xml')]
    #[OA\Post(
        description: 'La préparation d\'un ERP contrôle les informations saisies et renvoie les URL permettant de générer l\'ERP.',
        summary: 'Préparation d\'un ERP en ligne',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/x-www-form-urlencoded',
                schema: new OA\Schema(
                    required: ['cle', 'adresse', 'cp', 'ville'],
                    properties: [
                        new OA\Property(
                            property: 'cle',
                            description: 'Clé de connexion au compte. Cette clé est le résultat d\'un SHA1 de la chaine suivante : MailCompte@FAI.fr:MotDePasse',
                            type: 'string',
                            example: '0f622d619dc7a20f8faf971f3f7d375017eb72b8'
                        ),
                        new OA\Property(
                            property: 'georisques',
                            description: '0 pour ne pas joindre Géorisques, 1 pour joindre Géorisques',
                            type: 'integer',
                            example: 1
                        ),
                        new OA\Property(
                            property: 'transac',
                            description: '"V"pour une vente "L" pour une location',
                            type: 'string',
                            example: 'V'
                        ),
                        new OA\Property(
                            property: 'transac1',
                            description: 'Nom du vendeur ou du bailleur',
                            type: 'string',
                            example: 'M. Durand'
                        ),
                        new OA\Property(
                            property: 'transac2',
                            description: 'Nom de l\'acquéreur ou du locataire',
                            type: 'string',
                            example: 'Mme Dupuis'
                        ),
                        new OA\Property(
                            property: 'adresse',
                            description: 'Adresse du bien',
                            type: 'string',
                            example: '12 rue de la liberté'
                        ),
                        new OA\Property(
                            property: 'cp',
                            description: 'Code postal',
                            type: 'string',
                            example: '75015'
                        ),
                        new OA\Property(
                            property: 'ville',
                            description: 'Ville',
                            type: 'string',
                            example: 'PARIS'
                        ),
                        new OA\Property(
                            property: 'cadPrefixe',
                            description: 'Préfixe cadastral',
                            type: 'string',
                            example: '000'
                        ),
                        new OA\Property(
                            property: 'cadSection',
                            description: 'Section cadastrale',
                            type: 'string',
                            example: 'ZD'
                        ),
                        new OA\Property(
                            property: 'cadParcelle',
                            description: 'Parcelle cadastrale',
                            type: 'string',
                            example: '254'
                        ),
                        new OA\Property(
                            property: 'numDossier',
                            description: 'Numéro de dossier',
                            type: 'string',
                            example: '2014-12-0210'
                        ),
                    ],
                    type: 'object'
                )
            )
        ),
        tags: ['ERP'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide + fichier XML',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 205,
                description: 'Ville introuvable',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 402,
                description: 'Clé non fournie',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Clé invalide',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function creerErpEnLigne(Request $request)
    {
        $host = $_ENV['FRONT_URL_BASE'];
        $logiciel = strtoupper($request->get('logiciel'));

        $testCompte = $this->testerCompte($request);
        if(!json_decode($testCompte->getContent())->success) {
            return $testCompte;
        }

        $retourErpEnLigne = $this->passerelleService->creerErpEnLigne($request, $logiciel, $host);

        $xml = new \SimpleXMLElement($retourErpEnLigne);
        $response = new Response($xml->asXML());
        $response->headers->set('Content-Type', 'application/xml');

        return $response;
    }

    #[Route('/passerelle/{logiciel}/CREER-ESRIS-SUR-COMMANDE.html', name: 'passerelle_creer_commande_erp', methods: ['POST'])]
    #[OA\Post(
        description: 'La commande d\'un ERP contrôle les informations saisies et renvoie les URL permettant de vérifier le statut d\'avancement ainsi que les URLs de téléchargement du dossier, qui seront actives une fois le dossier traité.',
        summary: 'Création d\'un ERP sur commande',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/x-www-form-urlencoded',
                schema: new OA\Schema(
                    required: ['cle', 'transac', 'transac1', 'adresse', 'cp', 'ville', 'cadastre'],
                    properties: [
                        new OA\Property(
                            property: 'cle',
                            description: 'Clé de connexion au compte. Cette clé est le résultat d\'un SHA1 de la chaine suivante : MailCompte@FAI.fr:MotDePasse',
                            type: 'string',
                            example: '0f622d619dc7a20f8faf971f3f7d375017eb72b8'
                        ),
                        new OA\Property(
                            property: 'georisques',
                            description: '0 pour ne pas joindre Géorisques, 1 pour joindre Géorisques',
                            type: 'integer',
                            example: 1
                        ),
                        new OA\Property(
                            property: 'transac',
                            description: '"V"pour une vente "L" pour une location',
                            type: 'string',
                            example: 'V'
                        ),
                        new OA\Property(
                            property: 'transac1',
                            description: 'Nom du vendeur ou du bailleur',
                            type: 'string',
                            example: 'M. Durand'
                        ),
                        new OA\Property(
                            property: 'transac2',
                            description: 'Nom de l\'acquéreur ou du locataire',
                            type: 'string',
                            example: 'Mme Dupuis'
                        ),
                        new OA\Property(
                            property: 'adresse',
                            description: 'Adresse du bien',
                            type: 'string',
                            example: '12 rue de la liberté'
                        ),
                        new OA\Property(
                            property: 'cp',
                            description: 'Code postal',
                            type: 'string',
                            example: '75015'
                        ),
                        new OA\Property(
                            property: 'ville',
                            description: 'Ville',
                            type: 'string',
                            example: 'PARIS'
                        ),
                        new OA\Property(
                            property: 'cadastre',
                            description: 'Tableau de parcelles cadastrales (minimum une parcelle cadastrale, maximum 50 parcelles cadastrales, pour effectuer la commande)',
                            type: 'array',
                            items: new OA\Items(
                                required: ['prefixe', 'section', 'numero'],
                                properties: [
                                new OA\Property(property: 'prefixe', type: 'string', example: '000'),
                                new OA\Property(property: 'section', type: 'string', example: 'AI'),
                                new OA\Property(property: 'numero', type: 'string', example: '15'),
                                ],
                                type: 'object'
                            ),
                            maxItems: 50,
                            minItems: 1,
                            example: [
                            ['prefixe' => '000', 'section' => 'AP', 'numero' => '55'],
                            ['prefixe' => '000', 'section' => 'AP', 'numero' => '56'],
                            ]
                        ),
                        new OA\Property(
                            property: 'numDossier',
                            description: 'Numéro de dossier',
                            type: 'string',
                            example: '2014-12-0210'
                        ),
                    ],
                    type: 'object'
                )
            )
        ),
        tags: ['ERP'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide + fichier XML',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 205,
                description: 'Ville introuvable',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 402,
                description: 'Clé non fournie',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Clé invalide',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 406,
                description: 'Champs obligatoire manquant',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 409,
                description: 'Quantité de crédits insuffisante',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 413,
                description: 'Quantité de parcelles trop élevée',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function creerCommandeErp(Request $request)
    {
        $host = $_ENV['FRONT_URL_BASE'];

        $testCompte = $this->testerCompte($request);
        if(!json_decode($testCompte->getContent())->success) {
            return $testCompte;
        }

        $retourErpCommande = $this->passerelleService->creerCommandeErp($request, $host);

        $xml = new \SimpleXMLElement($retourErpCommande);
        $response = new Response($xml->asXML());
        $response->headers->set('Content-Type', 'application/xml');

        return $response;
    }

    #[Route('/passerelle/{logiciel}/LANCER-ESRIS-{token}-{cle}.html', name: 'passerelle_lancer_esris', methods: ['GET'])]
    #[OA\Get(
        description: 'URL vers laquelle le client doit être redirigé afin de générer son ERP (en ligne uniquement).',
        summary: 'Générer ERP en ligne',
        tags: ['ERP'],
    )]
    public function lancerErpEnLigne(Request $request, SessionInterface $session)
    {
        $token = $request->get('token');
        $retourApi = $this->passerelleService->lancerErpEnLigne($token);

        $session->set('cle-erp', $retourApi->CLE);

        return $this->render('passerelle/erp_en_ligne.html.twig', [
            'jquery' => $retourApi->JS[0],
            'erp' => $retourApi->JS[1],
            'google' => $retourApi->JS[2],
        ]);
    }

    #[Route('/passerelle/{logiciel}/READY-ESRIS-{token}-{cle}.html', name: 'passerelle_etat_erp', methods: ['GET'])]
    #[OA\Get(
        description: 'URL retournant l\'avancement de l\'ERP au format XML : 1 : Erp en attente de traitement, 2 : Erp en ligne en attente de génération, 3 : Erp généré et prêt à être téléchargé.',
        summary: 'Etat d\'avancement',
        tags: ['ERP'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide + état d\'avancement',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function etatErp(Request $request)
    {
        $token = $request->get('token');
        $erp = $this->passerelleService->getErp($token);

        $xml = "<?xml version='1.0' encoding='UTF-8'?>" .
            "<reponse>" .
            "<etape>".$erp->getEtat()."</etape>" .
            "</reponse>";

        $xml = new \SimpleXMLElement($xml);
        $response = new Response($xml->asXML());
        $response->headers->set('Content-Type', 'application/xml');

        return $response;
    }

    #[Route('/passerelle/{logiciel}/TELECHARGER-{file}-{format}-{token}-{cle}.html', name: 'passerelle_telecharger_erp', requirements: ['file' => 'ESRIS|ERPS|ICPE|ESRIS-COMPLET|INFOS|JUSTIF-TRANSAC1|JUSTIF-TRANSAC2|GEORISQUES', 'format' => 'PDF|ZIP|XML'], methods: ['GET'])]
    #[OA\Get(
        description: 'URL permettant de télécharger les différents documents constituant l\'ERP au format PDF ou ZIP.',
        summary: 'Télécharger les fichiers de l\'ERP',
        tags: ['ERP'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide + téléchargement en cours',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Fichier introuvable (Pour urlDownloadJustifTransac2PDF, si le nom de l\'acquéreur ou du locataire n\'est pas renseigné, le code 404 sera également retourné). Pour urlDownloadGeorisquesPDF et urlDownloadGeorisquesZIP, le code 404 sera retourné si le client n\'a pas demandé Géorisques pour son dossier.',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function telechargerErp(Request $request)
    {
        $token = $request->get('token');
        $file = $request->get('file') == 'ESRIS-COMPLET' ? 'COMPLET' : $request->get('file');
        $format = $request->get('format');

        $erp = $this->passerelleService->getErp($token);
        if (!$erp || ($erp->getEtat() != 3)) {
            return $this->json(["success" => false, "message" => "Demande d'erp introuvable ou non terminée"], 404);
        }

        return match ($format) {
            'PDF' => $this->passerelleService->getPdfErp($erp, $file, 'TELECHARGER'),
            'ZIP' => $this->passerelleService->getZipErp($erp, $file),
            'XML' => (function () use ($erp, $file) {
                $fileContent = $this->passerelleService->getXmlErp($erp, $file);
                $xmlFilePath = sys_get_temp_dir() . "/$file.xml";
                file_put_contents($xmlFilePath, $fileContent);

                return new BinaryFileResponse($xmlFilePath, 200, [], true, ResponseHeaderBag::DISPOSITION_ATTACHMENT);
            })()
        };
    }

    #[Route('/passerelle/{logiciel}/TELECHARGER-REGLEMENT-{cle}-{token}.html', name: 'passerelle_telecharger_reglement_erp', methods: ['GET'])]
    #[OA\Get(
        description: 'URL permettant de télécharger les différents réglements de l\'ERP au format PDF ou ZIP.',
        summary: 'Télécharger les réglements de l\'ERP',
        tags: ['ERP'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide + téléchargement en cours',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Fichier introuvable (Pour urlDownloadJustifTransac2PDF, si le nom de l\'acquéreur ou du locataire n\'est pas renseigné, le code 404 sera également retourné). Pour urlDownloadGeorisquesPDF et urlDownloadGeorisquesZIP, le code 404 sera retourné si le client n\'a pas demandé Géorisques pour son dossier.',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function telechargerReglementErp(Request $request)
    {
        $token = $request->get('token');
        return $this->passerelleService->getReglementErp($token);
    }

    #[Route('/passerelle/{logiciel}/READ-{file}-XML-{token}-{cle}.html', name: 'passerelle_lire_erp', requirements: ['file' => 'JUSTIF|INFOS|INFOS-ENSA|INFOS-ICPE|INFOS-ERPS|REGLEMENTS'], methods: ['GET'])]
    #[OA\Get(
        description: 'URL permettant d\afficher les différents documents constituant l\'ERP sans les télécharger.',
        summary: 'Afficher les fichiers de l\'ERP',
        tags: ['ERP'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide + affichage sans téléchargement',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 404,
                description: 'ERP introuvable / information indisponible pour cet ERP.',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function lireErp(Request $request)
    {
        $cle = $request->get('cle');
        $token = $request->get('token');
        $file = $request->get('file');
        $host = $_ENV['FRONT_URL_BASE'];
        $logiciel = strtoupper($request->get('logiciel'));

        $erp = $this->passerelleService->getErp($token);
        if (!$erp || ($erp->getEtat() != 3)) {
            return $this->json(["success" => false, "message" => "Demande d'erp introuvable ou non terminée"], 404);
        }

        switch ($file) {
            case 'JUSTIF':
                $xml =  $this->passerelleService->getXmlJustifErp($erp);
                break;
            case 'INFOS':
                $xml =  $this->passerelleService->getXmlErp($erp, $file);
                break;
            case 'INFOS-ENSA':
                $file = 'ENSA';
                $xml =  $this->passerelleService->getXmlErp($erp, $file);
                break;
            case 'INFOS-ICPE':
                $file = 'ICPE';
                $xml =  $this->passerelleService->getXmlErp($erp, $file);
                break;
            case 'INFOS-ERPS':
                $file = 'ERPS';
                $xml =  $this->passerelleService->getXmlErp($erp, $file);
                break;
            case 'REGLEMENTS':
                $xml = $this->passerelleService->getXmlReglementErp($cle, $erp, $host, $logiciel);
                break;
        }

        $xml = new \SimpleXMLElement($xml);
        $response = new Response($xml->asXML());
        $response->headers->set('Content-Type', 'application/xml');
        return $response;
    }

    #[Route('/passerelle/{logiciel}/MAJ-COMMANDE-ESRIS-{token}-{cle}.html', name: 'passerelle_maj_commande_erp', methods: ['GET'])]
    #[OA\Get(
        description: 'URL permettant de mettre à jour une commande ERP. Disponible uniquement si le dossier a été traité en commande et qu\'une mise à jour est disponible.',
        summary: 'Mise à jour d\'une commande ERP',
        tags: ['ERP'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide + affichage sans téléchargement',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Pas de mise à jour pour cette commande.',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 404,
                description: 'ERP introuvable (Si ERP déjà généré en ligne, un 404 sera également retourné).',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function majCommandeErp(Request $request)
    {
        $token = $request->get('token');

        $infosXml = $this->passerelleService->majCommandeErp($token);

        if (!is_array($infosXml)) {
            $xml = new \SimpleXMLElement($infosXml);
            $response = new Response($xml->asXML());
            $response->headers->set('Content-Type', 'application/xml');
            return $response;
        }
        return $this->json($infosXml);
    }

    #[Route('/passerelle/{logiciel}/RELOAD-ESRIS-{token}-{cle}.html', name: 'passerelle_recharger_erp', methods: ['GET'])]
    #[OA\Get(
        description: 'URL permettant de récupérer les URL d\'un dossier déjà réalisé dont la "key" est connue.',
        summary: 'Rechargement d\'un ERP',
        tags: ['ERP'],
    )]
    public function rechargerErp(Request $request)
    {
        $token = $request->get('token');
        $cle = $request->get('cle');
        $host = $_ENV['FRONT_URL_BASE'];
        $logiciel = strtoupper($request->get('logiciel'));

        $retourRechargementErp = $this->passerelleService->rechargementErp($token, $cle, $host, $logiciel);

        if (!is_array($retourRechargementErp)) {
            $xml = new \SimpleXMLElement($retourRechargementErp);
            $response = new Response($xml->asXML());
            $response->headers->set('Content-Type', 'application/xml');
            return $response;
        }
        return $this->json($retourRechargementErp);
    }

    #[Route('/passerelle/{logiciel}/MAJ-{type}.html', name: 'passerelle_check_maj_erp', requirements: ['type' => 'CLIENT|DOSSIER'], methods: ['POST'])]
    #[OA\Post(
        description: 'URL permettant de vérifier si une mise à jour est disponible pour tous les dossier d\'un client ou pour un dossier précis.',
        summary: 'Vérification des mises à jour',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/x-www-form-urlencoded',
                schema: new OA\Schema(
                    required: ['cle'],
                    properties: [
                        new OA\Property(
                            property: 'cle',
                            description: 'Clé de connexion au compte. Cette clé est le résultat d\'un SHA1 de la chaine suivante : MailCompte@FAI.fr:MotDePasse',
                            type: 'string',
                            example: '0f622d619dc7a20f8faf971f3f7d375017eb72b8'
                        ),
                        new OA\Property(
                            property: 'nomDossier',
                            description: 'Numéro de dossier FIDUCIAL, ce champ est utilisé dans le cas de MAJ-DOSSIER mais est inutile dans le cas de MAJ-CLIENT',
                            type: 'string',
                            example: '2014-12-0210'
                        ),
                        new OA\Property(
                            property: 'token',
                            description: 'Cle « key » de l\'ERP pour lequel on souhaite effectuer la mise à jour. Ce champ est utilisé dans le cas de MAJDOSSIER mais est inutile dans le cas deMAJ-CLIENT',
                            type: 'string',
                            example: 'gf5gfd654gf5f4g5d6g4f5rd6g456d4grvn1neqd'
                        ),
                    ],
                    type: 'object'
                )
            )
        ),
        tags: ['ERP'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 402,
                description: 'Clé non fournie.',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Clé invalide.',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function checkMajErp(Request $request)
    {
        $testCompte = $this->testerCompte($request);
        if(!json_decode($testCompte->getContent())->success) {
            return $testCompte;
        }

        $type = $request->get('type');
        $xml = $this->passerelleService->checkMajErp($type, $request);

        $xml = new \SimpleXMLElement($xml);
        $response = new Response($xml->asXML());
        $response->headers->set('Content-Type', 'application/xml');

        return $response;
    }

    /**
     * @param Request $request
     * @return JsonResponse|Response
     * @throws \Exception
     */
    #[Route('/passerelle/{logiciel}/MAJ-EN-LIGNE-ESRIS.html', name: 'passerelle_maj_erp_en_ligne', methods: ['POST'])]
    #[OA\Post(
        description: 'URL permettant d\'effectuer une mise à jour pour un ERP en ligne.',
        summary: 'Mises à jour d\'un ERP en ligne',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/x-www-form-urlencoded',
                schema: new OA\Schema(
                    required: ['cle'],
                    properties: [
                        new OA\Property(
                            property: 'cle',
                            description: 'Clé de connexion au compte. Cette clé est le résultat d\'un SHA1 de la chaine suivante : MailCompte@FAI.fr:MotDePasse',
                            type: 'string',
                            example: '0f622d619dc7a20f8faf971f3f7d375017eb72b8'
                        ),
                        new OA\Property(
                            property: 'token',
                            description: 'Cle « key » de l\'ERP pour lequel on souhaite effectuer la mise à jour.',
                            type: 'string',
                            example: 'gf5gfd654gf5f4g5d6g4f5rd6g456d4grvn1neqd'
                        ),
                    ],
                    type: 'object'
                )
            )
        ),
        tags: ['ERP'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé et token valide + fichier XML joint',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Aucune mise à jour disponible.',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 404,
                description: 'ERP introuvable.',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function majErpEnLigne(Request $request)
    {
        $testCompte = $this->testerCompte($request);
        if(!json_decode($testCompte->getContent())->success) {
            return $testCompte;
        }
        $host = $_ENV['FRONT_URL_BASE'];
        $logiciel = strtoupper($request->get('logiciel'));

        $retourMajErp = $this->passerelleService->majErpEnLigne($request, $host, $logiciel);

        if (!is_array($retourMajErp)) {
            $xml = new \SimpleXMLElement($retourMajErp);
            $response = new Response($xml->asXML());
            $response->headers->set('Content-Type', 'application/xml');
            return $response;
        }
        return $this->json($retourMajErp);
    }

    #[Route('/passerelle/{logiciel}/RENOUVELLEMENT-GRATUIT-ESRIS-SUR-COMMANDE.html', name: 'passerelle_renouveler_gratuitement_commande_erp', methods: ['POST'])]
    #[OA\Post(
        description: 'URL permettant de renouveler gratuitement une commande ERP.',
        summary: 'Renouvellement gratuit d\'une commande ERP',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/x-www-form-urlencoded',
                schema: new OA\Schema(
                    required: ['cle'],
                    properties: [
                        new OA\Property(
                            property: 'cle',
                            description: 'Clé de connexion au compte. Cette clé est le résultat d\'un SHA1 de la chaine suivante : MailCompte@FAI.fr:MotDePasse',
                            type: 'string',
                            example: '0f622d619dc7a20f8faf971f3f7d375017eb72b8'
                        ),
                        new OA\Property(
                            property: 'token',
                            description: 'Cle « key » de l\'ERP pour lequel on souhaite effectuer la mise à jour.',
                            type: 'string',
                            example: 'gf5gfd654gf5f4g5d6g4f5rd6g456d4grvn1neqd'
                        ),
                    ],
                    type: 'object'
                )
            )
        ),
        tags: ['ERP'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé et token valide + fichier XML joint',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Le renouvellement gratuit de la commande a déjà été effectué.',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 404,
                description: 'ERP introuvable. (Si ERP déjà généré en ligne, un 404 sera également retourné).',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function renouvelerGratuitementCommandeErp(Request $request)
    {
        $testCompte = $this->testerCompte($request);
        if(!json_decode($testCompte->getContent())->success) {
            return $testCompte;
        }
        $host = $_ENV['FRONT_URL_BASE'];
        $logiciel = strtoupper($request->get('logiciel'));

        $retourRenouvellementGratuit = $this->passerelleService->renouvelerGratuitementCommandeErp($request, $host, $logiciel);

        if (!is_array($retourRenouvellementGratuit)) {
            $xml = new \SimpleXMLElement($retourRenouvellementGratuit);
            $response = new Response($xml->asXML());
            $response->headers->set('Content-Type', 'application/xml');
            return $response;
        }
        return $this->json($retourRenouvellementGratuit);
    }

    /**
     * Route pour créer une demande d'urbanisme.
     *
     * Cette méthode utilise les paramètres de la route pour récupérer le
     * logiciel et le type d'urbanisme. Elle effectue une vérification du
     * compte à l'aide de la méthode `testerCompte`. En cas d'échec, elle
     * renvoie une réponse négative. Sinon, elle utilise les données reçues
     * pour appeler le service de création d'urbanisme correspondant.
     *
     * @param Request $request La requête HTTP contenant les informations
     *                          nécessaires à l'exécution de l'action.
     *
     * @return Response La réponse en format JSON incluant le résultat
     *                       de l'opération ou l'éventuel message d'erreur.
     */
    #[Route(path: '/passerelle/{logiciel}/CREER-URBANISME-{type}.html', name: 'passerelle_creer_urbanisme', requirements: ['type' => 'CUA|CUB|NRU|DPC|CA|CC|CHNPS|CN'], methods: ['POST'])]
    #[OA\Post(
        description: 'URL permettant de créer une demande d\'urbanisme.',
        summary: 'Création d\'une demande d\'urbanisme',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/x-www-form-urlencoded',
                schema: new OA\Schema(
                    required: ['cle', 'adresse', 'cp', 'ville', 'cadastre'],
                    properties: [
                        new OA\Property(
                            property: 'cle',
                            description: 'Clé de connexion au compte. Cette clé est le résultat d\'un SHA1 de la chaine suivante : MailCompte@FAI.fr:MotDePasse',
                            type: 'string',
                            example: '0f622d619dc7a20f8faf971f3f7d375017eb72b8'
                        ),
                        new OA\Property(
                            property: 'transac1',
                            description: 'Nom du vendeur ou du bailleur',
                            type: 'string',
                            example: 'M. Durand'
                        ),
                        new OA\Property(
                            property: 'transac2',
                            description: 'Nom de l\'acquéreur ou du locataire',
                            type: 'string',
                            example: 'Mme Dupuis'
                        ),
                        new OA\Property(
                            property: 'numero',
                            description: 'Numéro de l\'adresse',
                            type: 'string',
                            example: '12'
                        ),
                        new OA\Property(
                            property: 'adresse',
                            description: 'Adresse du bien',
                            type: 'string',
                            example: 'rue de la liberté'
                        ),
                        new OA\Property(
                            property: 'cp',
                            description: 'Code postal',
                            type: 'string',
                            example: '75015'
                        ),
                        new OA\Property(
                            property: 'ville',
                            description: 'Ville',
                            type: 'string',
                            example: 'PARIS'
                        ),
                        new OA\Property(
                            property: 'lieuDit',
                            description: 'Lieudit du bien',
                            type: 'string',
                            example: 'Bois-Joly'
                        ),
                        new OA\Property(
                            property: 'bp',
                            description: 'Boite Postale du bien',
                            type: 'string',
                            example: '90123'
                        ),
                        new OA\Property(
                            property: 'cedex',
                            description: 'CEDEX du bien',
                            type: 'string',
                            example: '11'
                        ),
                        new OA\Property(
                            property: 'cadastre',
                            description: 'Tableau de parcelles cadastrales (minimum une parcelle cadastrale, maximum 15 parcelles cadastrales, pour effectuer la commande)',
                            type: 'array',
                            items: new OA\Items(
                                required: ['prefixe', 'section', 'numero'],
                                properties: [
                                    new OA\Property(property: 'prefixe', type: 'string', example: '000'),
                                    new OA\Property(property: 'section', type: 'string', example: 'AI'),
                                    new OA\Property(property: 'numero', type: 'string', example: '15'),
                                ],
                                type: 'object'
                            ),
                            maxItems: 15,
                            minItems: 1,
                            example: [
                                ['prefixe' => '000', 'section' => 'AI', 'numero' => '15'],
                                ['prefixe' => '000', 'section' => 'AI', 'numero' => '16'],
                            ]
                        ),
                        new OA\Property(
                            property: 'numDossier',
                            description: 'Numéro de dossier',
                            type: 'string',
                            example: '2014-12-0210'
                        ),
                        new OA\Property(
                            property: 'commentaire',
                            description: 'Commentaire sur la commande apporté par le client',
                            type: 'string',
                            example: 'Parcelle mère : AP 100'
                        ),
                        new OA\Property(
                            property: 'noteDescription',
                            description: 'Uniquement pour les certificats d\'urbanisme. Description sommaire de l\'opération (CU-2).',
                            type: 'string',
                            example: 'Construction d\'une extension de 40m²...'
                        ),
                        new OA\Property(
                            property: 'noteDestination',
                            description: 'Uniquement pour les certificats d\'urbanisme. Si votre projet concerne un ou plusieurs bâtiments, indiquez la destination et la localisation approximative des bâtiments projetés dans l\'unité foncière.',
                            type: 'string',
                            example: 'L\'extension sera implantée à 7 mètres au plus proche de la voie publique...'
                        ),
                        new OA\Property(
                            property: 'noteBatiment',
                            description: 'Uniquement pour les certificats d\'urbanisme. Si votre projet concerne un ou plusieurs bâtiments, indiquez la destination des bâtiments à conserver ou à démolir.',
                            type: 'string',
                            example: 'Destination du bâtiment à conserver : Habitation'
                        ),
                        new OA\Property(
                            property: 'cu3',
                            description: 'Plan du terrain',
                            type: 'file',
                            example: 'cu3 = "plan_du_terrain.pdf"'
                        ),
                        new OA\Property(
                            property: 'dateSignature',
                            description: 'Date de la signature au format timestamp',
                            type: 'string',
                            example: '1756684800'
                        ),
                        new OA\Property(
                            property: 'fichierAdd',
                            description: 'Fichier additionnel optionnel. Ne rien envoyer si pas de fichier.',
                            type: 'file',
                            example: 'fichierAdd0 = "plan_de_situation.pdf"'
                        ),
                        new OA\Property(
                            property: 'fichierArpentage',
                            description: 'Fichier d\'arpentage optionnel. Ne rien envoyer si pas de fichier. 5 fichiers maximum par envoie. Pas d\'erreur si le nombre de fichiers est supérieur à 5, mais ils ne seront pas stockés. Taille max TOTAL 5Mo',
                            type: 'file',
                            example: 'fichierArpentage0 = "arpentage.pdf"'
                        ),
                    ],
                    type: 'object'
                )
            )
        ),
        tags: ['Urbanisme'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide + fichier XML',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 205,
                description: 'Ville introuvable',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 402,
                description: 'Clé non fournie',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Clé invalide',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 406,
                description: 'Champs obligatoire manquant',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function creerUrbanisme(Request $request)
    {
        $host = $_ENV['FRONT_URL_BASE'];

        $testCompte = $this->testerCompte($request);
        if(!json_decode($testCompte->getContent())->success) {
            return $testCompte;
        }

        $retourCreerUrba = $this->passerelleService->creerUrbanisme($request, $request->get('type'), $host);

        if (is_array($retourCreerUrba)) {
            return $this->json($retourCreerUrba['retour'], $retourCreerUrba['code_http']);
        }

        $xml = new \SimpleXMLElement($retourCreerUrba);
        $response = new Response($xml->asXML());
        $response->headers->set('Content-Type', 'application/xml');

        return $response;
    }

    /**
     * Route pour créer un pack urbanisme.
     *
     * Cette méthode utilise les paramètres de la route pour récupérer le
     * logiciel et le type d'urbanisme. Elle effectue une vérification du
     * compte à l'aide de la méthode `testerCompte`. En cas d'échec, elle
     * renvoie une réponse négative. Sinon, elle utilise les données reçues
     * pour appeler le service de création d'urbanisme correspondant.
     *
     * @param Request $request La requête HTTP contenant les informations
     *                          nécessaires à l'exécution de l'action.
     *
     * @return Response La réponse en format JSON incluant le résultat
     *                       de l'opération ou l'éventuel message d'erreur.
     */
    #[Route(path: '/passerelle/{logiciel}/CREER-PACK-URBANISME.html', name: 'passerelle_creer_pack_urbanisme', methods: ['POST'])]
    #[OA\Post(
        description: 'URL permettant de créer un pack urbanisme.',
        summary: 'Création d\'un pack urbanisme',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/x-www-form-urlencoded',
                schema: new OA\Schema(
                    required: ['cle', 'typeCertificat', 'adresse', 'cp', 'ville', 'cadastre'],
                    properties: [
                        new OA\Property(
                            property: 'cle',
                            description: 'Type de certificat d’urbanisme souhaité (A ou B)',
                            type: 'string',
                            example: 'A'
                        ),
                        new OA\Property(
                            property: 'typeCertificat',
                            description: 'Clé de connexion au compte. Cette clé est le résultat d\'un SHA1 de la chaine suivante : MailCompte@FAI.fr:MotDePasse',
                            type: 'string',
                            example: '0f622d619dc7a20f8faf971f3f7d375017eb72b8'
                        ),
                        new OA\Property(
                            property: 'numero',
                            description: 'Numéro de l\'adresse',
                            type: 'string',
                            example: '12'
                        ),
                        new OA\Property(
                            property: 'adresse',
                            description: 'Adresse du bien',
                            type: 'string',
                            example: 'rue de la liberté'
                        ),
                        new OA\Property(
                            property: 'cp',
                            description: 'Code postal',
                            type: 'string',
                            example: '75015'
                        ),
                        new OA\Property(
                            property: 'ville',
                            description: 'Ville',
                            type: 'string',
                            example: 'PARIS'
                        ),
                        new OA\Property(
                            property: 'lieuDit',
                            description: 'Lieudit du bien',
                            type: 'string',
                            example: 'Bois-Joly'
                        ),
                        new OA\Property(
                            property: 'bp',
                            description: 'Boite Postale du bien',
                            type: 'string',
                            example: '90123'
                        ),
                        new OA\Property(
                            property: 'cedex',
                            description: 'CEDEX du bien',
                            type: 'string',
                            example: '11'
                        ),
                        new OA\Property(
                            property: 'cadastre',
                            description: 'Tableau de parcelles cadastrales (minimum une parcelle cadastrale, maximum 15 parcelles cadastrales, pour effectuer la commande)',
                            type: 'array',
                            items: new OA\Items(
                                required: ['prefixe', 'section', 'numero'],
                                properties: [
                                    new OA\Property(property: 'prefixe', type: 'string', example: '000'),
                                    new OA\Property(property: 'section', type: 'string', example: 'AI'),
                                    new OA\Property(property: 'numero', type: 'string', example: '15'),
                                ],
                                type: 'object'
                            ),
                            maxItems: 15,
                            minItems: 1,
                            example: [
                                ['prefixe' => '000', 'section' => 'AI', 'numero' => '15'],
                                ['prefixe' => '000', 'section' => 'AI', 'numero' => '16'],
                            ]
                        ),
                        new OA\Property(
                            property: 'numDossier',
                            description: 'Numéro de dossier',
                            type: 'string',
                            example: '2014-12-0210'
                        ),
                        new OA\Property(
                            property: 'commentaire',
                            description: 'Commentaire sur la commande apporté par le client',
                            type: 'string',
                            example: 'Parcelle mère : AP 100'
                        ),
                        new OA\Property(
                            property: 'noteDescription',
                            description: 'Uniquement pour les certificats d\'urbanisme. Description sommaire de l\'opération (CU-2).',
                            type: 'string',
                            example: 'Construction d\'une extension de 40m²...'
                        ),
                        new OA\Property(
                            property: 'noteDestination',
                            description: 'Uniquement pour les certificats d\'urbanisme. Si votre projet concerne un ou plusieurs bâtiments, indiquez la destination et la localisation approximative des bâtiments projetés dans l\'unité foncière.',
                            type: 'string',
                            example: 'L\'extension sera implantée à 7 mètres au plus proche de la voie publique...'
                        ),
                        new OA\Property(
                            property: 'noteBatiment',
                            description: 'Uniquement pour les certificats d\'urbanisme. Si votre projet concerne un ou plusieurs bâtiments, indiquez la destination des bâtiments à conserver ou à démolir.',
                            type: 'string',
                            example: 'Destination du bâtiment à conserver : Habitation'
                        ),
                        new OA\Property(
                            property: 'cu3',
                            description: 'Plan du terrain',
                            type: 'file',
                            example: 'cu3 = "plan_du_terrain.pdf"'
                        ),
                        new OA\Property(
                            property: 'dateSignature',
                            description: 'Date de la signature au format timestamp',
                            type: 'string',
                            example: '1756684800'
                        ),
                        new OA\Property(
                            property: 'fichierAdd',
                            description: 'Fichier additionnel optionnel. Ne rien envoyer si pas de fichier.',
                            type: 'file',
                            example: 'fichierAdd0 = "plan_de_situation.pdf"'
                        ),
                        new OA\Property(
                            property: 'fichierArpentage',
                            description: 'Fichier d\'arpentage optionnel. Ne rien envoyer si pas de fichier. 5 fichiers maximum par envoie. Pas d\'erreur si le nombre de fichiers est supérieur à 5, mais ils ne seront pas stockés. Taille max TOTAL 5Mo',
                            type: 'file',
                            example: 'fichierArpentage0 = "arpentage.pdf"'
                        ),
                    ],
                    type: 'object'
                )
            )
        ),
        tags: ['Urbanisme'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide + fichier XML',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 205,
                description: 'Ville introuvable',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 402,
                description: 'Clé non fournie',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Clé invalide',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 406,
                description: 'Champs obligatoire manquant',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function creerPackUrbanisme(Request $request)
    {
        $host = $_ENV['FRONT_URL_BASE'];
        $logiciel = strtoupper($request->get('logiciel'));

        $testCompte = $this->testerCompte($request);
        if(!json_decode($testCompte->getContent())->success) {
            return $testCompte;
        }

        $retourCreerUrba = $this->passerelleService->creerUrbanisme($request, 'pack-urba', $logiciel, $host);

        if (is_array($retourCreerUrba)) {
            return $this->json($retourCreerUrba['retour'], $retourCreerUrba['code_http']);
        }

        $xml = new \SimpleXMLElement($retourCreerUrba);
        $response = new Response($xml->asXML());
        $response->headers->set('Content-Type', 'application/xml');

        return $response;
    }

    /**
     * Gère la requête pour l'urbanisme READY-URBANISME.
     *
     * Cette méthode reçoit une requête avec des paramètres de route, récupère le token,
     * obtient les données d'urbanisme correspondantes via le service lié, et retourne une
     * réponse au format JSON contenant un fragment XML.
     *
     * @param Request $request La requête HTTP contenant les paramètres nécessaires.
     *
     * @return Response Une réponse JSON contenant un fragment XML avec l'état obtenu.
     */
    #[Route('/passerelle/{logiciel}/READY-URBANISME-{token}-{cle}.html', name: 'passerelle_ready_urbanisme', methods: ['GET'])]
    #[OA\Get(
        description: 'URL retournant l\'avancement de la demande d\'urbanisme au format XML : 1 : Demande en attente de traitement, 3 : Demande générée et prête à être téléchargée, 4 : Demande annulée, 9 : Demande clôturée tacite (CU, CA, CC, CN et CHNPS uniquement).',
        summary: 'Etat d\'avancement',
        tags: ['Urbanisme'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide + état d\'avancement',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function readyUrbanisme(Request $request)
    {
        $token = $request->get('token');
        $urba = $this->passerelleService->getUrbanisme($token);

        $xml = "<?xml version='1.0' encoding='UTF-8'?>" .
                "<reponse>" .
                    "<etape>".$urba->getEtat()."</etape>" .
                "</reponse>";

        $xml = new \SimpleXMLElement($xml);
        $response = new Response($xml->asXML());
        $response->headers->set('Content-Type', 'application/xml');

        return $response;
    }

    /**
     * Point d'entrée pour recharger les données d'urbanisme via un logiciel spécifique.
     *
     * @param Request $request Requête HTTP contenant les paramètres nécessaires pour le traitement.
     *
     * @return Response Retourne une réponse JSON contenant soit les données rechargées en XML,
     *                      soit un message d'erreur si les données d'urbanisme sont introuvables.
     */
    #[Route('/passerelle/{logiciel}/RELOAD-URBANISME-{token}-{cle}.html', name: 'passerelle_reload_urbanisme', methods: ['GET'])]
    #[OA\Get(
        description: 'URL permettant de récupérer les URL d\'un dossier déjà réalisé dont la "key" est connue.',
        summary: 'Rechargement d\'une demande d\'urbanisme',
        tags: ['Urbanisme'],
    )]
    public function reloadUrbanisme(Request $request)
    {
        $host = $_ENV['FRONT_URL_BASE'];
        $logiciel = strtoupper($request->get('logiciel'));
        $token = $request->get('token');
        $cle = $request->get('cle');

        $urba = $this->passerelleService->getUrbanisme($token);

        if ($urba) {
            $xml = "<?xml version='1.0' encoding='UTF-8'?><reponse>";
            $xml .= $this->passerelleService->getXmlUrba($host, $token, $logiciel, $cle, $urba->getType());
            $xml .= "</reponse>";

            $xml = new \SimpleXMLElement($xml);
            $response = new Response($xml->asXML());
            $response->headers->set('Content-Type', 'application/xml');

            return $response;
        } else {
            return $this->json(["success" => false, "message" => "Demande d'urbanisme introuvable"], 404);
        }
    }

    /**
     * Point d'entrée permettant de télécharger le document PDF d'une demande d'urbanisme.
     *
     * Récupère la demande d'urbanisme associée au token fourni. Vérifie si l'état de la demande
     * est valide pour le téléchargement (état 3 ou 9). Si la demande est introuvable ou incomplète,
     * renvoie une réponse JSON avec un statut 404. Sinon, génère le fichier PDF correspondant
     * et retourne le fichier en tant que téléchargement forcé.
     *
     * @param Request $request Requête HTTP contenant les paramètres nécessaires (notamment le token).
     *
     * @return Response Renvoie un fichier PDF en téléchargement ou une réponse d'erreur JSON si la demande est invalide.
     */
    #[Route('/passerelle/{logiciel}/{action}-{type}-URBANISME-{format}-{token}-{cle}.html', name: 'passerelle_get_urbanisme_pdf', requirements: ['action' => 'TELECHARGER|READ' , 'type' => 'JUSTIF|INFOS|PIECES', 'format' => 'PDF|XML'], methods: ['GET'])]
    #[OA\Get(
        description: 'URL permettant d\'afficher ou de télécharger les différents documents constituant une demande d\'urbanisme au format PDF ou XML.',
        summary: 'Récupérer les fichiers de la demande d\'urbanisme',
        tags: ['Urbanisme'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide + téléchargement en cours',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 404,
                description: 'La demande n\'est pas terminée.',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function getUrbanisme(Request $request)
    {
        $action = $request->get('action');
        $type = $request->get('type');
        $format = $request->get('format');
        $token = $request->get('token');

        $urba = $this->passerelleService->getUrbanisme($token);
        if (!$urba || ($urba->getEtat() != 3 && $urba->getEtat() != 9)) {
            return $this->json(["success" => false, "message" => "Demande d'urbanisme introuvable ou non terminé"], 404);
        }

        if ($type == 'JUSTIF')
        {
            return $this->passerelleService->telechargerFactureUrba($urba);
        }
        $piecesEcrites = $type == 'PIECES' ? 'PE' : null;

        return match ($format) {
            'PDF' => $this->passerelleService->getPdfUrba($urba, $piecesEcrites ),
            'XML' => $this->passerelleService->getInfosUrbaXml($urba, $action),
        };
    }

    /**
     * Gère le téléchargement du justificatif d'urbanisme au format PDF.
     *
     * Vérifie si la demande d'urbanisme existe et si son état est terminé (3 ou 9).
     * Si la demande est valide, génère et renvoie le fichier PDF en téléchargement.
     * En cas d'erreur ou si la demande est introuvable ou incomplète, retourne une réponse JSON d'erreur avec le code HTTP 404.
     *
     * @param Request $request La requête HTTP contenant les paramètres nécessaires.
     *
     * @return string|\Symfony\Component\HttpFoundation\Response|\Symfony\Component\HttpFoundation\JsonResponse Retourne une réponse JSON en cas d'erreur ou force le téléchargement du fichier PDF en cas de succès.
     */
    #[Route('/passerelle/{logiciel}/TELECHARGER-URBANISME-PDF-{token}-{cle}.html', name: 'passerelle_telecharger_urbanisme_pdf', methods: ['GET'])]
    #[OA\Get(
        description: 'URL permettant de télécharger la facture d\'une demande d\'urbanisme au format PDF.',
        summary: 'Télécharger la facture d\'une demande d\'urbanisme',
        tags: ['Urbanisme'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Clé valide + téléchargement en cours',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 404,
                description: 'La demande n\'est pas terminée.',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Erreur interne du système',
                content: new OA\MediaType(
                    mediaType: 'application/xml',
                )
            ),
        ]
    )]
    public function telechargerUrbanisme(Request $request)
    {
        $token = $request->get('token');
        $urba = $this->passerelleService->getUrbanisme($token);

        if (!$urba || ($urba->getEtat() != 3 && $urba->getEtat() != 9)) {
            return $this->json(["success" => false, "message" => "Demande d'urbanisme introuvable ou non terminée"], 404);
        }

        return $this->passerelleService->getPdfUrba($urba);
    }

    #[Route('/passerelle/updateFactureSentAt', name: 'passerelle_update_facture_sent_at', methods: ['POST'])]
    public function updateFactureSentAt(Request $request)
    {
        $data = json_decode($request->getContent());
        try {
            $this->passerelleService->updateFactureSentAt($data);
            return $this->json(["success" => true]);
        } catch (\Exception $e) {
            return $this->json(["success" => false, "message" => $e->getMessage()], 500);
        }
    }
}
