<?php

namespace App\Service;

use App\Entity\Passerelle;
use App\Entity\Urbanisme;
use App\Repository\AbonnementRepository;
use App\Repository\CreditRepository;
use App\Repository\ErpRepository;
use App\Repository\FactureRepository;
use App\Repository\PackUrbaRepository;
use App\Repository\PasserelleRepository;
use App\Repository\PiecesUrbanismeRepository;
use App\Repository\TvaRepository;
use App\Repository\UrbanismeRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class PasserelleService
{
    public function __construct(
        private UserRepository $userRepository, 
        private HttpClientInterface $httpClient, 
        private UrbanismeService $urbanismeService, 
        private UrbanismeRepository $urbanismeRepository, 
        private MairieUrbaApiService $cuApi, 
        private NruApiService $nruApi, 
        private CertifApiService $certifApi,
        private PiecesUrbanismeRepository $piecesUrbanismeRepository,
        private FactureRepository $factureRepository,
        private CreditRepository $creditRepository,
        private AbonnementRepository $abonnementRepository,
        private ErpService $erpService,
        private ErpRepository $erpRepository,
        private ErpApiService $erpApi,
        private ZipService $zipService,
        private AwsService $awsService,
        private TvaRepository $tvaRepository,
        private EntityManagerInterface $em,
        private PasserelleRepository $passerelleRepository,
        private PdfGenerator $pdfGenerator,
        private PackUrbaRepository $packUrbaRepository,
        ) {}

    /**
     * Vérifie la validité et l'état du compte utilisateur basé sur une clé fournie.
     *
     * @param object $data Données contenant la clé de validation.
     *
     * @return array Résultat contenant un message de succès/échec, le statut HTTP correspondant et des détails d'erreur éventuels.
     */
    public function testerCompte($data)
    {
        if (!$data || !$data->get('cle') || $data->get('cle') == '') {
            return [
                'retour' => [
                    "success" => false, 
                    "message" => "Clé non fournie"
                ], 
                'code_http' => 402
            ];
        }

        $user = $this->userRepository->findOneBy(['password_passerelle' => $data->get('cle')]);

        if (!$user) {
            return [
                'retour' => [
                    "success" => false, 
                    "message" => "Clé invalide"
                ], 
                'code_http' => 403
            ];
        }

        if (!$user->getParametresCompte()->isCompteValide()) {
            return [
                'retour' => [
                    "success" => false, 
                    "message" => "Compte invalide"
                ], 
                'code_http' => 401
            ];
        }

        if ($user->getParametresCompte()->isCompteBloque()) {
            return [
                'retour' => [
                    "success" => false, 
                    "message" => "Compte  bloqué"
                ], 
                'code_http' => 423
            ];
        }        

        return [
            'retour' => [
                "success" => true, 
                "message" => "Clé valide"
            ], 
            'code_http' => 200
        ];
    }

    /**
     * Fournit des informations sur le client, y compris l'état de l'abonnement et le solde des crédits restants.
     *
     * @param object $data Données contenant la clé pour identifier l'utilisateur.
     * @return string Chaîne XML contenant les informations sur l'abonnement et les crédits restants.
     */
    public function aboutClient($data)
    {
        $user = $this->userRepository->findOneBy(['password_passerelle' => $data->get('cle')]);

        $abonnement = $this->abonnementRepository->findOneBy(['etude' => $user->getEtude(), 'etat' => 1]);

        if ($abonnement && $abonnement->getEtat() <= 1)
        {
            $aboEnCours = 1;
            $solde = -1;
        } else
        {
            $aboEnCours = 0;
            $creditsDispo = $this->creditRepository->findOneBy(['etude' => $user->getEtude()]);
            $solde = $creditsDispo->getSolde();
        }


        return "<ABOUT><ABONNE>$aboEnCours</ABONNE><CREDITS_RESTANTS>$solde</CREDITS_RESTANTS></ABOUT>";
    }

    /**
     * Fonction permettant de créer un ERP en ligne.
     *
     * @param object $data Contient les informations nécessaires à la création, notamment la clé, l'adresse, le code postal et la ville.
     * @param string $logiciel Nom du logiciel utilisé pour l'opération.
     *
     * @return array|mixed Retourne un tableau avec un message d'erreur et un code HTTP en cas d'échec,
     *                     ou l'XML de l'ERP créé en cas de succès.
     */
    public function creerErpEnLigne($data, $logiciel, $host)
    {
        if (!$data->get('cle') || !$data->get('adresse') || !$data->get('cp') || !$data->get('ville'))
        {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Un ou plusieurs champs obligatoires manquant"
                ],
                "code_http" => 406
            ];
        }

        $url = "https://geo.api.gouv.fr/communes?nom=".$data->get('ville');
        $apiVille = $this->httpClient->request('GET', $url);
        $apiVille = json_decode($apiVille->getContent());

        if (empty($apiVille)) {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Ville introuvable"
                ],
                "code_http" => 205
            ];
        }

        $user = $this->userRepository->findOneBy(['password_passerelle' => $data->get('cle')]);

        $erpEnLigne = (object)[
            'informations_erp' => (object)[
                'adresse_bien' => $data->get('adresse'),
                'code_postal' => $data->get('cp'),
                'ville' => $data->get('ville'),
                'insee' => $apiVille[0]->code,
            ],
            'parametres_erp' => [
                'joindre_georisques' => $data->get('georisques') ?? $user->getParametresCompte()->isJoindreGeorisques()
            ],
        ];

        $passerelle = new Passerelle();

        $erp = $this->erpService->sendErpEnLigne($erpEnLigne, $user, $passerelle);

        if (!$erp) {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Erreur interne"
                ],
                "code_http" => 500
            ];
        }

        $token = sha1($user->getId().'#'.$erp->getId());

        $passerelle
            ->setLogiciel($logiciel)
            ->setToken($token)
            ->setCle($data->get('cle'))
            ->setSignatureId($data->get('idSignature') ?? null)
            ->setSignatureAlias($data->get('aliasSignature') ?? null)
            ->setErp($erp)
            ->setCreatedAt(new \DateTimeImmutable())
        ;
        $this->em->persist($passerelle);
        $this->em->flush();

        return $this->xmlErp($host, $token, $logiciel, $data->get('cle'), 1);
    }

    public function creerCommandeErp($data, $host)
    {
        if (!$data->get('cle') || !$data->get('transac') || !$data->get('transac1') || !$data->get('adresse') || !$data->get('cp') || !$data->get('ville') || !$data->get('cadastre') || !$data->get('numDossier'))
        {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Un ou plusieurs champs obligatoires manquant"
                ],
                "code_http" => 406
            ];
        }

        $cadastres = $data->get('cadastre');
        if (!is_array($cadastres))
        {
            $cadastres = json_decode($cadastres, true);
        }

        if (count($cadastres) > 50)
        {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Nombre maximum de parcelles dépassé"
                ],
                "code_http" => 413
            ];
        }

        $url = "https://geo.api.gouv.fr/communes?nom=".$data->get('ville');
        $apiVille = $this->httpClient->request('GET', $url);
        $apiVille = json_decode($apiVille->getContent());

        if (empty($apiVille)) {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Ville introuvable"
                ],
                "code_http" => 205
            ];
        }

        $user = $this->userRepository->findOneBy(['password_passerelle' => $data->get('cle')]);

        $commande = [
            [
                'informations_erp' => [
                    'reference_dossier' => $data->get('numDossier'),
                    'nom_prenom_vendeur' =>  $data->get('transac1'),
                    'nom_prenom_acquereur' => $data->get('transac2') ?? null,
                    'adresse_bien' => $data->get('adresse'),
                    'code_postal' => $data->get('cp'),
                    'ville' => $data->get('ville'),
                    'insee' => $apiVille[0]->code,
                    'commentaire' => $data->get('commentaire') ?? null,
                    'type_bien' => $data->get('transac'),
                ],
                'parametres_erp' => [
                    'joindre_georisques' => $data->get('georisques') ?? $user->getParametresCompte()->isJoindreGeorisques()
                ],
                'document_arpentage' => $data->get('fichierArpentage') ?? null,
            ]
        ];

        foreach ($cadastres as $cadastre) {
            $commande[0]['parcelles'][] = [
                'prefixe' => $cadastre['prefixe'],
                'section' => $cadastre['section'],
                'numero_parcelle' => $cadastre['numero'],
            ];
        }

        $erp = $this->erpService->sendErp($commande, $user);
        $token = sha1($user->getId().'#'.$erp->getId());

        $this->insertPasserelle($data, $token, $erp);

        if (!$token) {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Erreur interne"
                ],
                "code_http" => 500
            ];
        }

        return $this->xmlErp($host, $token, strtoupper($data->get('logiciel')), $data->get('cle'), 2);
    }

    /**
     * Génère et retourne un XML contenant différentes URLs et informations liées à la gestion de documents.
     *
     * @param string $token Clé d'identification unique.
     * @param string $logiciel Nom ou URL de base du logiciel.
     * @param string $cle Clé spécifique pour la génération des liens.
     * @param string $type Type d'opération à effectuer (1 ou 2).
     * @param bool $maj Indique si une mise à jour (maj) est nécessaire. Par défaut false.
     *
     * @return string XML prêt à être retourné avec les informations et liens nécessaires.
     */
    public function xmlErp($host, $token, $logiciel, $cle, $type, $maj = false)
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?><reponse>';

        if($type == '1')
        {
            $xml .= '<urlCreation>' . $host . $logiciel . '/LANCER-ESRIS-' . $token . '-' . $cle . '.html</urlCreation>';
        } elseif($type == '2' && $maj == '1')
        {
            $xml .= '<urlMaj>' . $host . $logiciel . '/MAJ-COMMANDE-ESRIS-' . $token . '-' . $cle . '.html</urlMaj>';
        }

        $xml .= '<urlReady>' . $host . $logiciel . '/READY-ESRIS-' . $token . '-' . $cle . '.html</urlReady>' .
        '<urlDownloadEsrisPDF>' . $host . $logiciel . '/TELECHARGER-ESRIS-PDF-' . $token . '-' . $cle . '.html</urlDownloadEsrisPDF>' .
        '<urlDownloadEsrisZIP>' . $host . $logiciel . '/TELECHARGER-ESRIS-ZIP-' . $token . '-' . $cle . '.html</urlDownloadEsrisZIP>' .
        '<urlDownloadErpsPDF>' . $host . $logiciel . '/TELECHARGER-ERPS-PDF-' . $token . '-' . $cle . '.html</urlDownloadErpsPDF>' .
        '<urlDownloadErpsZIP>' . $host . $logiciel . '/TELECHARGER-ERPS-ZIP-' . $token . '-' . $cle . '.html</urlDownloadErpsZIP>' .
        '<urlDownloadIcpePDF>' . $host . $logiciel . '/TELECHARGER-ICPE-PDF-' . $token . '-' . $cle . '.html</urlDownloadIcpePDF>' .
        '<urlDownloadIcpeZIP>' . $host . $logiciel . '/TELECHARGER-ICPE-ZIP-' . $token . '-' . $cle . '.html</urlDownloadIcpeZIP>' .
        '<urlDownloadGeorisquesPDF>' . $host . $logiciel . '/TELECHARGER-GEORISQUES-PDF-' . $token . '-' . $cle . '.html</urlDownloadGeorisquesPDF>' .
        '<urlDownloadGeorisquesZIP>' . $host . $logiciel . '/TELECHARGER-GEORISQUES-ZIP-' . $token . '-' . $cle . '.html</urlDownloadGeorisquesZIP>' .
        '<urlDownloadCompletPDF>' . $host . $logiciel . '/TELECHARGER-ESRIS-COMPLET-PDF-' . $token . '-' . $cle . '.html</urlDownloadCompletPDF>' .
        '<urlDownloadJustifTransac1PDF>' . $host . $logiciel . '/TELECHARGER-JUSTIF-TRANSAC1-PDF-' . $token . '-' . $cle . '.html</urlDownloadJustifTransac1PDF>' .
        '<urlDownloadJustifTransac2PDF>' . $host . $logiciel . '/TELECHARGER-JUSTIF-TRANSAC2-PDF-' . $token . '-' . $cle . '.html</urlDownloadJustifTransac2PDF>' .
        '<urlReadJustifXML>' . $host . $logiciel . '/READ-JUSTIF-XML-' . $token . '-' . $cle . '.html</urlReadJustifXML>' .
        '<urlDownloadInfosXML>' . $host . $logiciel . '/TELECHARGER-INFOS-XML-' . $token . '-' . $cle . '.html</urlDownloadInfosXML>' .
        '<urlReadInfosXML>' . $host . $logiciel . '/READ-INFOS-XML-' . $token . '-' . $cle . '.html</urlReadInfosXML>' .
        '<urlReadInfosENSAXML>' . $host . $logiciel . '/READ-INFOS-ENSA-XML-' . $token . '-' . $cle . '.html</urlReadInfosENSAXML>' .
        '<urlReadInfosICPEXML>' . $host . $logiciel . '/READ-INFOS-ICPE-XML-' . $token . '-' . $cle . '.html</urlReadInfosICPEXML>' .
        '<urlReadInfosERPSXML>' . $host . $logiciel . '/READ-INFOS-ERPS-XML-' . $token . '-' . $cle . '.html</urlReadInfosERPSXML>' .
        '<urlReadReglementXML>' . $host . $logiciel . '/READ-REGLEMENTS-XML-' . $token . '-' . $cle . '.html</urlReadReglementXML>' .
        '<key>' . $token . '</key>' .
        '</reponse>';

        return $xml;
    }

    /**
     * Lance l'ERP en ligne avec le jeton fourni.
     *
     * @param string $token Le jeton utilisé pour lancer l'ERP.
     *
     */
    public function lancerErpEnLigne($token)
    {
        $passerelle = $this->passerelleRepository->findOneBy(['token' => $token]);
        $erp = $passerelle->getErp();

        $erpEnLigne = (object)[
            'informations_erp' => (object)[
                'adresse_bien' => $erp->getAdresse(),
                'code_postal' => $erp->getCp(),
                'ville' => $erp->getVille(),
                'insee' => $erp->getCodeInsee(),
            ],
            'parametres_erp' => (object)[
                'joindre_georisques' => $erp->getUser()->getParametresCompte()->isJoindreGeorisques(),
            ],
            'cle' => $token
        ];

        return $this->erpService->sendErpEnLigne($erpEnLigne, $erp->getUser(), $erp);
    }

    public function getErp($token)
    {
        $passerelle = $this->passerelleRepository->findOneBy(['token' => $token]);
        return $passerelle->getErp();
    }

    public function getPdfErp($erp, $doc, $action)
    {

//        // ANCIEN CODE POUR JUSTIFICATIF ERP AVEC AWS
//        if ($doc == "JUSTIF-TRANSAC1" || $doc == "JUSTIF-TRANSAC2") {
//            if ($doc == "JUSTIF-TRANSAC2" && !$erp->getBeneficiaire()) {
//                return new JsonResponse([
//                    "retour" =>[
//                        "success" => false,
//                        "error" => "Acquéreur non défini pour cette demande"
//                    ],
//                    "code_http" => 404
//                ]);
//            }
//            return $this->awsService->downloadJustificatifErpFromAWS($erp, $doc == "JUSTIF-TRANSAC2");
//        }

        if ($doc == "JUSTIF-TRANSAC1" || $doc == "JUSTIF-TRANSAC2") {
            if ($doc == "JUSTIF-TRANSAC2" && !$erp->getBeneficiaire()) {
                return new JsonResponse([
                    "retour" =>[
                        "success" => false,
                        "error" => "Acquéreur non défini pour cette demande"
                    ],
                    "code_http" => 404
                ]);
            }
            $destinataire = $doc == "JUSTIF-TRANSAC2" ? 'acquereur' : 'vendeur';

            $filePath = $this->pdfGenerator->generateJustificatifErp($erp, $destinataire);

            if (!$filePath || !file_exists($filePath)) {
                throw new \Exception('Erreur lors de la génération du justificatif ERP');
            }

            // Retourner une réponse BinaryFileResponse pour le téléchargement
            $response = new BinaryFileResponse($filePath);
            $response->headers->set('Content-Type', 'application/pdf');
            $response->setContentDisposition(
                ResponseHeaderBag::DISPOSITION_ATTACHMENT,
                "justificatif_{$destinataire}.pdf"
            );
            $response->deleteFileAfterSend(true);

            return $response;
        }

        $erpFiles = $this->erpApi->getErpFile($erp->getCle());

        foreach ($erpFiles as $file) {
            if ($file->FILE == $doc && $file->FORMAT == 'PDF') {
                $fileContent = file_get_contents($file->URL);
                $pdfFilePath = sys_get_temp_dir() . "/$doc.pdf";
                file_put_contents($pdfFilePath, $fileContent);
                $contentDisposition = $action == 'READ' ? ResponseHeaderBag::DISPOSITION_INLINE : ResponseHeaderBag::DISPOSITION_ATTACHMENT;

                return new BinaryFileResponse($pdfFilePath, 200, [], true, $contentDisposition);
            }
        }
    }

    public function getZipErp($erp, $doc)
    {
        $erpFiles = $this->erpApi->getErpFile($erp->getCle());

        if ($erpFiles != null) {
            // Filtrer les fichiers PDF des types ESRIS, ERPS et ICPE
            $filteredFiles = array_filter($erpFiles, function ($file) use ($doc) {
                if ($doc == 'COMPLET')
                {
                    return in_array($file->FILE, ['ESRIS', 'ERPS', 'ICPE', 'GEORISQUES', 'ENSA']) && $file->FORMAT === 'PDF';
                }
                return $file;
            });

            // Télécharger les fichiers PDF
            $downloadedFiles = [];
            foreach ($filteredFiles as $file) {
                $fileContent = file_get_contents($file->URL);
                $filePath = sys_get_temp_dir() . "/$file->FILE.pdf";
                file_put_contents($filePath, $fileContent);
                $downloadedFiles[] = ['path' => $filePath, 'name' => $file->FILE . '.pdf'];
            }

            // Créer le fichier ZIP
            $zipFilePath = sys_get_temp_dir() . "/$doc.zip";
            $this->zipService->createZip($downloadedFiles, $zipFilePath);

            // Retourner le fichier ZIP en réponse
            return new BinaryFileResponse($zipFilePath, 200, [], true, ResponseHeaderBag::DISPOSITION_ATTACHMENT);
        }
        return $erpFiles;
    }

    public function getXmlErp($erp, $doc) {
        $fileContent = file_get_contents('https://ernmtapi.media-immo.fr/tools/downloadXml-' . $erp->getCle() . '.json');

        if (in_array($doc,['ENSA', 'ERPS', 'ICPE'])) {
            $fileContent = file_get_contents("https://ernmtapi.media-immo.fr/{$doc}XML-" . $erp->getCle() . '.xml');

        }
        return $fileContent;
    }

    public function getXmlJustifErp($erp) {
        $etude = $erp->getUser()->getEtude();
        $lastFacture = $etude->getLastFacture();
        $tva = $this->tvaRepository->findByCodePostal($etude->getCp());

        if ($offre = $lastFacture->getOffre()) {
            $prixHT = $offre->getPrixHT();
            $nbCredits = $offre->getNbCredit();
        } else {
            $prestation = $lastFacture->getPrestation();
            $prixHT = $prestation->getPrixHT();
            $nbCredits = $prestation->getNbCredits();
        }

        $montantUnitaireHT = round($prixHT / $nbCredits, 2) * $erp->getType();
        $montantTva = $montantUnitaireHT * $tva->getTaux() / 100;
        $montantUnitaireTTC = $montantUnitaireHT + $montantTva;
        $type = $erp->getType() == 1 ? 'En ligne' : 'Sur commande';

        return "<?xml version='1.0' encoding='UTF-8'?>".
        "<dossier>" .
        "<emetteur>" .
        "<nom>MEDIA-IMMO</nom>" .
        "<adresse>124 Rue Louis Baudoin, 91100 CORBEIL ESSONNES</adresse>" .
        "</emetteur>" .
        "<reference>" .
        "<client>" . $erp->getUser()->getId() . "</client>" .
        "<transac1>" . $erp->getNom() . "</transac1>" .
        "<adresse>" . $erp->getAdresse() . ' ' . $erp->getCp() . ' ' . $erp->getVille() . "</adresse>" .
        "<mode>" .$type. "</mode>" .
        "</reference>" .
        "<montant>" .
        "<ht>" . $montantUnitaireHT . "</ht>" .
        "<tva>" . $montantTva . "</tva>" .
        "<ttc>" . $montantUnitaireTTC . "</ttc>" .
        "</montant>" .
        "</dossier>";
    }

    public function getXmlReglementErp($cle, $erp, $host, $logiciel) {
        $erpFiles = $this->erpApi->getErpFile($erp->getCle());

        $reglements = array_filter($erpFiles, function ($file) {
            return $file->TYPE == 'REGLEMENT';
        });

        $xml = "<?xml version='1.0' encoding='UTF-8'?><reglements>";
        $nbReglement = count($reglements);
        $xml .= "<nbReglement>$nbReglement</nbReglement>";
        foreach ($reglements as $reglement) {
            $xml .= "<reglement>";
            $xml .= "<typeReglement>" . implode(" | ", $reglement->RISQUES) . "</typeReglement>";
            $xml .= "<urlDownloadReglement>" . $host . $logiciel . "/TELECHARGER-REGLEMENT-" . $cle . "-" . $reglement->CLE . "-" . $reglement->ID . ".html</urlDownloadReglement>";
            $xml .= "<sizeReglement>" . $reglement->TAILLE . "</sizeReglement>";
            $xml .= "</reglement>";
        }
        $xml .= "</reglements>";

        return $xml;
    }

    public function getReglementErp($token)
    {
        $reglement = file_get_contents("http://ernmtapi.media-immo.fr/Reglement-$token.pdf");
        $pdfFilePath = sys_get_temp_dir() . "/reglement.pdf";
        file_put_contents($pdfFilePath, $reglement);

        return new BinaryFileResponse($pdfFilePath, 200, [], true, ResponseHeaderBag::DISPOSITION_ATTACHMENT);
    }

    public function majCommandeErp($token)
    {
        $erp = $this->getErp($token);

        if (!$erp || ($erp->getEtat() != 3)) {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Demande d'erp introuvable ou non terminé"
                ],
                "code_http" => 404
            ];
        }

        if (!($erp->getEtat() == 3 && $erp->getGeneratedAt() && $erp->getDateMajPrefectorale() && $erp->getType() == 2 && $erp->getDateMajPrefectorale() > $erp->getGeneratedAt()))
        {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Aucune mise à jour disponible pour cette commande"
                ],
                "code_http" => 401
            ];
        }
        $this->erpService->renouveler($erp, $erp->getUser());

        return $this->getXmlErp($erp, 'INFOS');
    }

    public function checkMajErp($type, $data)
    {
        if ($type == 'DOSSIER')
        {
            if (!empty($data->get('token')))
            {
                $passerelle = $this->passerelleRepository->findOneBy(['token' => $data->get('token')]);
                $erp = $passerelle->getErp();
            }
        } elseif ($type == 'CLIENT') {
            $user = $this->userRepository->findOneBy(['password_passerelle' => $data->get('cle')]);
            $erp = $this->erpRepository->findBy(['user' => $user->getId()]);
        }

        $xml = "<?xml version='1.0' encoding='UTF-8'?><reponse>";
        if (!empty($erp)) {
            foreach ($erp as $e) {
                if ($e->getEtat() == 3 && $e->getGeneratedAt() && $e->getDateMajPrefectorale() && $e->getDateMajPrefectorale() > $e->getGeneratedAt())
                {
                    $typeErp = $e->getType() == 1 ? 'En ligne' : 'Sur commande';
                    $xml .= "<dossier>" .
                        "<nom>{$e->getNom()}</nom>" .
                        "<adresse>{$e->getAdresse()}</adresse>" .
                        "<cp>{$e->getCp()}</cp>" .
                        "<ville>{$e->getVille()}</ville>" .
                        "<num_dossier_client>{$e->getReferenceDossier()}</num_dossier_client>" .
                        "<mode>$typeErp</mode>" .
                        "<token>{$e->getTokenPasserelle()}</token>" .
                        "</dossier>";
                }
            }
        }
        $xml .= "</reponse>";
        return $xml;
    }

    public function majErpEnLigne($data, $host, $logiciel)
    {
        $erp = $this->getErp($data->get('token'));
        if (!$erp || ($erp->getEtat() != 3)) {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Demande d'erp introuvable ou non terminé"
                ],
                "code_http" => 404
            ];
        }

        if (!($erp->getEtat() == 3 && $erp->getGeneratedAt() && $erp->getType() == 1 && $erp->getCreatedAt() > date('Y-m-d H:i:s', strtotime('-1 year'))))
        {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Aucune mise à jour disponible pour cet erp"
                ],
                "code_http" => 401
            ];
        }
        $renouvellement = $this->erpService->renouveler($erp, $erp->getUser());
        if (!$renouvellement) {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Erreur interne"
                ],
                "code_http" => 500
            ];
        }

        return $this->xmlErp($host, $data->get('token'), $logiciel, $data->get('cle'), 1);
    }

    public function renouvelerGratuitementCommandeErp($data, $host, $logiciel)
    {
        $erp = $this->getErp($data->get('token'));
        if (!$erp || ($erp->getEtat() != 3)) {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Demande d'erp introuvable ou non terminé"
                ],
                "code_http" => 404
            ];
        }
        if (!$erp->getType() == 2 || !$erp->getGeneratedAt() || $erp->getDateRenouvellementGratuit())
        {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Aucune mise à jour disponible pour cette commande"
                ],
                "code_http" => 401
            ];
        }

        $renouvellement = $this->erpService->renouveler($erp, $erp->getUser());
        if (!$renouvellement) {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Erreur interne"
                ],
                "code_http" => 500
            ];
        }
        return $this->xmlErp($host, $data->get('token'), $logiciel, $data->get('cle'), 2);
    }

    public function rechargementErp($token, $cle, $host, $logiciel)
    {
        $passerelle = $this->passerelleRepository->findOneBy(['token' => $token]);
        $erp = $passerelle->getErp();

        if (!$erp) {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Demande d'erp introuvable ou non terminé"
                ],
                "code_http" => 404
            ];
        }
        $maj = $erp->getType() == 2 && $erp->getEtat() == 3 && $erp->getGeneratedAt() && $erp->getDateMajPrefectorale() && $erp->getDateMajPrefectorale() > $erp->getGeneratedAt() ?? false;

        return $this->xmlErp($host, $token, $logiciel, $cle, 2, $maj);
    }

    /**
     * Crée un urbanisme à partir des données fournies.
     *
     * Cette méthode valide les données d'entrée, effectue des vérifications sur le format et le contenu des champs,
     * interroge une API pour récupérer le code INSEE de la ville associée, et construit une commande d'urbanisme
     * en fonction du type spécifié. Après envoi de la commande au service urbanisme, elle génère une réponse XML
     * permettant de traiter le retour des services concernés.
     *
     * @param object $data Données nécessaires à la création d'urbanisme.
     * @param string $type Type d'urbanisme (ex. "CUB", "pack-urba").
     * @param string $logiciel Logiciel impliqué dans le traitement.
     *
     * @return mixed Retourne un tableau contenant les erreurs avec le code HTTP correspondant en cas de problème,
     *               ou une réponse XML formatée pour les services concernés si tout est correct.
     */
    public function creerUrbanisme($data, $type, $host): mixed
    {
        if (!$data->get('cle') || !$data->get('adresse') || !$data->get('cp') || !$data->get('ville') || !$data->get('cadastre') || ($type == "CUB" && (!$data->get('noteDescription') || !$data->get('cu3')))) {
            return [
                "retour" =>[
                    "success" => false, 
                    "error" => "Un ou plusieurs champs obligatoires manquant"
                ], 
                "code_http" => 406
            ];
        }

        $cadastres = $data->get('cadastre');
        if (!is_array($cadastres))
        {
            $cadastres = json_decode($cadastres, true);
        }

        if (count($cadastres) > 15)
        {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Nombre maximum de parcelles dépassé"
                ],
                "code_http" => 413
            ];
        }

        $url = "https://geo.api.gouv.fr/communes?nom=".$data->get('ville');
        $apiVille = $this->httpClient->request('GET', $url);
        $apiVille = json_decode($apiVille->getContent());

        if (empty($apiVille)) {            
            return [
                "retour" =>[
                    "success" => false, 
                    "error" => "Ville introuvable"
                ], 
                "code_http" => 205
            ];
        }

        $commande = [
            [
                'informations_urbanisme' => [
                    'code_postal' => $data->get('cp'),
                    'ville' => $data->get('ville'),
                    'insee' => $apiVille[0]->code,
                    'adresse_bien' =>$data->get('adresse'),
                    'nom_prenom_acquereur' => $data->get('acquereur'),
                    'nom_prenom_vendeur' => $data->get('vendeur') ?? 'Non renseigné',
                    'reference_dossier' => $data->get('numDossier'),
                    'commentaire' => $data->get('commentaire')
                ],
                'fichier_arpentage' => $data->get('fichierArpentage')
            ]
        ];

        if ($type == 'pack-urba') {
            if (!$data->get('typeCertificat')) {
                return [
                    "retour" =>[
                        "success" => false, 
                        "error" => "Un ou plusieurs champs obligatoires manquant"
                    ], 
                    "code_http" => 406
                ];
            }
    
            $commande[0]['pieces_ou_pack'] = 'pack-urba';
            $commande[0]['pieces_urbanismes'] = [
                'cu' => $data->get('typeCertificat'),
                'nru' => true,
                'ca' => true,
                'cc' => true,
                'cn' => true,
                'chnps' => true
            ];
        } else {
            $commande[0]['pieces_ou_pack'] = 'pieces_urbanismes-urba';
            $commande[0]['pieces_urbanismes'] = [
                strtolower($type) => true
            ];
        }

        foreach ($cadastres as $cadastre) {
            $commande[0]['parcelles'][] = [
                'prefixe' => $cadastre['prefixe'],
                'section' => $cadastre['section'],
                'numero_parcelle' => $cadastre['numero'],
            ];
        }

        $user = $this->userRepository->findOneBy(['password_passerelle' => $data->get('cle')]);

        $urbanisme = $this->urbanismeService->sendUrba($commande, $user);

        if (!$urbanisme) {
            return [
                "retour" =>[
                    "success" => false,
                    "error" => "Erreur interne"
                ],
                "code_http" => 500
            ];
        }

        $xml = "<?xml version='1.0' encoding='UTF-8'?><reponse>";

        if ($type == 'pack-urba') {
            $packUrba = $this->urbanismeRepository->findBy(['packUrba' => $urbanisme->getPackUrba()]);
            foreach ($packUrba as $urba) {
                $token = sha1($urba->getUser()->getId().'#'.$urba->getId());

                $this->insertPasserelle($data, $token, $urba);

                $pieceUrba = $this->piecesUrbanismeRepository->findOneBy(['id' => $urba->getType()]);
                $xml .= $this->getXmlPackUrba($host, $token, strtoupper($data->get('logiciel')), $data->get('cle'), $pieceUrba->getAcronyme());
            }
        } else {
            $token = sha1($user->getId().'#'.$urbanisme->getId());

            $this->insertPasserelle($data, $token, $urbanisme);

            $xml .= $this->getXmlUrba($host, $token, strtoupper($data->get('logiciel')), $data->get('cle'), $urbanisme->getType());
        }

        $xml .= "</reponse>";
        return $xml;
    }

    /**
     * Génère un XML contenant plusieurs URLs basées sur les paramètres fournis.
     *
     * @param string $token Identifiant unique utilisé dans les URLs.
     * @param string $logiciel Nom du logiciel utilisé pour générer les URLs.
     * @param string $cle Clé spécifique utilisée dans les URLs.
     * @param string $type Type de document ou de service affectant les URLs générées (ex. "NRU", "DPC").
     *
     * @return string XML contenant les différentes URLs et la clé associée.
     */
    public function getXmlUrba($host, $token, $logiciel, $cle, $type) {
        $xml = "<urlReadyUrba>/".$host.$logiciel."/READY-URBANISME-".$token."-".$cle.".html</urlReadyUrba>".
        "<urlReloadUrba>/".$host.$logiciel."/RELOAD-URBANISME-".$token."-".$cle.".html</urlReloadUrba>".
        "<urlDownloadUrbaPDF>/".$host.$logiciel."/TELECHARGER-URBANISME-PDF-".$token."-".$cle.".html</urlDownloadUrbaPDF>".
        "<urlDownloadJustifUrbaPDF>/".$host.$logiciel."/TELECHARGER-JUSTIF-URBANISME-PDF-".$token."-".$cle.".html</urlDownloadJustifUrbaPDF>";
        if ($type == 3) {
            $xml .= "<urlDownloadInfoUrba>/".$host.$logiciel."/TELECHARGER-INFOS-URBANISME-XML-".$token."-".$cle.".html</urlDownloadInfoUrba>".
            "<urlReadInfoUrba>/".$host.$logiciel."/READ-INFOS-URBANISME-XML-".$token."-".$cle.".html</urlReadInfoUrba>";
        }
        if ($type == 3 || $type == 4) {
            $xml .= "<urlDownloadUrbaPEPDF>/".$host.$logiciel."/TELECHARGER-PIECES-URBANISME-PDF-".$token."-".$cle.".html</urlDownloadUrbaPEPDF>";
        }
        
        $xml .= "<key>" . $token . "</key>";

        return $xml;
    }

    /**
     * Génère un paquet XML contenant plusieurs URLs basées sur les paramètres fournis.
     *
     * @param string $token Clé unique utilisée pour générer les URLs.
     * @param string $logiciel Nom du logiciel utilisé dans les URLs.
     * @param string $cle Clé additionnelle pour la génération des URLs.
     * @param string $type Type de paquet XML (ex : NRU, DPC), converti en majuscules.
     *
     * @return string Le paquet XML généré sous forme de chaîne de caractères.
     */
    public function getXmlPackUrba($host, $token, $logiciel, $cle, $type) {
        $type = strtoupper($type);
        $xml = "<".$type."><urlReadyUrba>/".$host.$logiciel."/READY-URBANISME-".$token."-".$cle.".html</urlReadyUrba>".
        "<urlReloadUrba>/".$host.$logiciel."/RELOAD-URBANISME-".$token."-".$cle.".html</urlReloadUrba>".
        "<urlDownloadUrbaPDF>/".$host.$logiciel."/TELECHARGER-URBANISME-PDF-".$token."-".$cle.".html</urlDownloadUrbaPDF>".
        "<urlDownloadJustifUrbaPDF>/".$host.$logiciel."/TELECHARGER-JUSTIF-URBANISME-PDF-".$token."-".$cle.".html</urlDownloadJustifUrbaPDF>";
        if ($type == "NRU") {
            $xml .= "<urlDownloadInfoUrba>/".$host.$logiciel."/TELECHARGER-INFOS-URBANISME-XML-".$token."-".$cle.".html</urlDownloadInfoUrba>".
            "<urlReadInfoUrba>/".$host.$logiciel."/READ-INFOS-URBANISME-XML-".$token."-".$cle.".html</urlReadInfoUrba>";
        }
        if ($type == "NRU" || $type == "DPC") {
            $xml .= "<urlDownloadUrbaPEPDF>/".$host.$logiciel."/TELECHARGER-PIECES-URBANISME-PDF-".$token."-".$cle.".html</urlDownloadUrbaPEPDF>";
        }
        
        $xml .= "<key>" . $token . "</key></".$type.">";

        return $xml;
    }

    /**
     * Récupère une demande d'urbanisme
     */
    public function getUrbanisme($token)
    {
        $passerelle = $this->passerelleRepository->findOneBy(['token' => $token]);
        return $passerelle->getUrbanisme();
    }

    /**
     * Génère un PDF en fonction du type et de la clé de l'objet urbanistique fourni.
     *
     * @param Urbanisme $urba Contient les informations nécessaires pour extraire le PDF, incluant le type et la clé.
     * @return mixed Retourne le PDF généré selon la logique définie pour chaque type.
     */
    public function getPdfUrba($urba, $piecesEcrites = null)
    {
        switch ($urba->getType()) {
            case 1:
            case 2:
                $pdf = $this->cuApi->getPdf($urba->getCle());
                break;
            case 3:
                $pdf = $this->nruApi->getPdf('NRU'.$piecesEcrites ?? 'NRU', $urba->getCle());
                break;
            case 4:
                $pdf = $this->nruApi->getPdf('DPC'.$piecesEcrites, $urba->getCle());
                break;
            case 6:
                $pdf = $this->certifApi->getPdf('CA', $urba->getCle());
                break;
            case 7:
                $pdf = $this->certifApi->getPdf('CC', $urba->getCle());
                break;
            case 8:
                $pdf = $this->certifApi->getPdf('CN', $urba->getCle());
                break;
            case 9:
                $pdf = $this->certifApi->getPdf('CHNPS', $urba->getCle());
                break;
        }

        $piecesUrbansime = $this->piecesUrbanismeRepository->findOneBy(['id' => $urba->getType()]);
        $pdfFilePath = sys_get_temp_dir() . "/{$piecesUrbansime->getLibelle()}.pdf";
        file_put_contents($pdfFilePath, $pdf);

        return new BinaryFileResponse($pdfFilePath, 200, [], true, ResponseHeaderBag::DISPOSITION_ATTACHMENT);
    }

    /**
     * Récupère les informations d'une demande d'urbanisme dans un fichier xml
     */
    public function getInfosUrbaXml($urba, $action) {
        $xml = $this->nruApi->getInfosXml($urba);
        $pdfFilePath = sys_get_temp_dir() . "/infos-urba.xml";
        file_put_contents($pdfFilePath, $xml);
        $contentDisposition = $action == 'READ' ? 'inline' : 'attachment';

        return new BinaryFileResponse($pdfFilePath, 200, [], true, $contentDisposition);
    }

    /**
     * Récupère le justificatif d'urbanisme basé sur les informations de l'urbanisme donné.
     *
     * @param Urbanisme $urba Données de l'urbanisme incluant l'ID de facture.
     *
     * @return array|\Symfony\Component\HttpFoundation\Response Retourne le justificatif décodé en base64.
     *
     * @throws \Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface En cas d'erreur de transport lors de la requête HTTP.
     * @throws \Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface En cas d'erreur client (4xx) lors de la requête HTTP.
     * @throws \Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface En cas d'erreur de redirection (3xx) lors de la requête HTTP.
     * @throws \Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface En cas d'erreur serveur (5xx) lors de la requête HTTP.
     */
    public function telechargerFactureUrba($urba)
    {
        $facture = $this->factureRepository->findOneBy(['id' => $urba->getFacture()->getId()]);

        return $this->awsService->downloadFactureFromAWS($facture->getEtude()->getId(), $facture->getId());
    }

    /**
     * @param object $data
     * @param string $token
     * @param $demande
     * @return void
     */
    private function insertPasserelle(object $data, string $token, $demande): void
    {
        $passerelle = new Passerelle();
        $passerelle
            ->setLogiciel(strtoupper($data->get('logiciel')))
            ->setSignatureAlias($data->get('aliasSignature') ?? null)
            ->setSignatureId($data->get('idSignature') ?? null)
            ->setCle($data->get('cle'))
            ->setCreatedAt(new \DateTimeImmutable())
            ->setToken($token)
            ->setUrbanisme($demande)
            ->setReferenceDossier($data->get('numDossier') ?? null)
            ->setVendeur($data->get('vendeur') ?? null)
            ->setAcquereur($data->get('acquereur') ?? null);
        $this->em->persist($passerelle);
        $this->em->flush();
    }

    public function updateFactureSentAt($data)
    {
        if ($data->packUrba) {
            $packUrba = $this->packUrbaRepository->find($data->packUrba->id);
            $urbas = $this->urbanismeRepository->findBy(['packUrba' => $packUrba]);
            foreach ($urbas as $urba) {
                $passerelleRepository = $this->passerelleRepository->findOneBy(['urbanisme' => $urba]);
                $passerelleRepository->setFactureSentAt(new \DateTimeImmutable());
                $this->em->persist($passerelleRepository);
            }
        } else
        {
            $passerelleRepository = $this->passerelleRepository->findOneBy(['urbanisme' => $data->id]);
            $passerelleRepository->setFactureSentAt(new \DateTimeImmutable());
            $this->em->persist($passerelleRepository);
        }
        $this->em->flush();
        return $passerelleRepository;
    }
}