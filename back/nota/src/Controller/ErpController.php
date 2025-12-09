<?php

namespace App\Controller;

use App\Events\ErpCreatedEvent;
use App\Repository\ErpRepository;
use App\Repository\TvaRepository;
use App\Security\CheckRole;
use App\Service\ErpApiService;
use App\Service\ErpService;
use App\Service\PdfGenerator;
use App\Service\Tools;
use App\Service\ZipService;
use DateTimeImmutable;
use DateTimeZone;
use Doctrine\ORM\EntityManagerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class ErpController extends AbstractController
{
    public function __construct(
        private readonly CheckRole                $checkRole,
        private readonly EventDispatcherInterface $dispatcher,
        private readonly ErpRepository            $erpRepo,
        private readonly TvaRepository            $tvaRepository,
        private readonly ErpService               $erpService,
        private readonly ErpApiService            $erpApi,
        private readonly ZipService               $zipService,
        private readonly LoggerInterface          $logger,
        private EntityManagerInterface            $em,
        private readonly PdfGenerator             $pdfGenerator,
        private readonly Tools                    $tools,
    ) {}

    /**
     * Récupère les dix derniers ERPs en fonction des critères définis
     * selon le rôle de l'utilisateur connecté.
     */
    #[Route('/api/getLastTenErp', name: 'app_get_last_ten_erp')]
    public function getLastTenErp(): Response
    {
        if ($this->isGranted('ROLE_SUPER_ADMIN'))
        {
            $listErp = $this->erpRepo->findByCriteres($this->getUser()->getEtude()->getId(), 10);
        } else {
            $listErp = $this->erpRepo->findByCriteres($this->getUser()->getEtude()->getId(), 10, $this->getUser()->getId());
        }

        return $this->json($listErp, 200, [], ['groups' => 'last_10_erp']);
    }

    /**
     * Récupère la liste de tous les ERP en fonction des rôles de l'utilisateur connecté.
     * Si l'utilisateur a le rôle SUPER_ADMIN, les ERP associés à son étude sont retournés.
     * Sinon, seuls les ERP liés à l'utilisateur sont récupérés.
     *
     * @return Response Une réponse JSON contenant la liste des ERP, filtrée par critères.
     */
    #[Route('/api/getAllErp', name: 'app_get_all_erp')]
    public function getAllErp(): Response
    {
        if ($this->isGranted('ROLE_SUPER_ADMIN'))
        {
            $listErp = $this->erpRepo->findByCriteres($this->getUser()->getEtude()->getId());
        } else {
            $listErp = $this->erpRepo->findByCriteres($this->getUser()->getEtude()->getId(), null, $this->getUser()->getId());
        }

        return $this->json($listErp, 200, [], ['groups' => 'all_erp']);
    }

    /**
     * Récupère un ERP par son identifiant.
     *
     * @param int $id L'identifiant de l'ERP.
     * @return Response Retourne une réponse JSON contenant les données de l'ERP si trouvé, ou un message d'erreur si non trouvé.
     */
    #[Route('/api/getErp/{id}', name: 'app_get_erp')]
    public function getErp(int $id): Response
    {
        $Erp = $this->erpRepo->findOneBy(['id' => $id]);

        if ($this->getUser()->getEtude()->getId() != $Erp->getEtude()->getId()) {
            return $this->json(['message' => 'Erreur d\'autorisation'], 404);
        }
        if (!$Erp) {
            return $this->json(['message' => 'ERP not found'], 404);
        }
        return $this->json($Erp, 200, [], ['groups' => 'erp']);
    }

    /**
     * Point d'accès API pour récupérer les consommations d'étude.
     *
     * Cette méthode récupère les consommations d'étude de l'utilisateur connecté
     * en fonction des rôles attribués, puis formate les données avant de les renvoyer au format JSON.
     *
     * Contrôle l'accès aux utilisateurs ayant les rôles suivants :
     * - ROLE_SUPER_ADMIN
     * - ROLE_ADMIN
     *
     * @throws AccessDeniedException Si l'utilisateur ne dispose pas des rôles requis.
     *
     * @return JsonResponse Résultats formatés des consommations d'étude.
     */
    #[Route('/api/getConsoEtude', name: 'app_get_conso_etude')]
    public function getConsoEtude()
    {
        $this->checkRole->checkRole(['ROLE_SUPER_ADMIN', 'ROLE_ADMIN']);
        if (in_array(('ROLE_SUPER_ADMIN' || 'ROLE_ADMIN'), $this->getUser()->getRoles())) {
            $etude = ["etude" => $this->getUser()->getEtude()];
        } else {
            return;
        }

        $results = $this->erpRepo->findConsoByEtudeMois($this->getUser());
        $retourJson = [];
        foreach ($results as &$result) {
            $createdAt = $result['created_at'];
            $result['ladate'] = $createdAt->format('Y/m'); // Formate en 'YYYY/MM'
            $result['lanais'] = $createdAt->format('Y');   // Année
            $result['leMois'] = $createdAt->format('m');   // Mois

            $retourJson[] = $result;
        }

        return $this->json($retourJson, 200, [], ['groups' => 'all_erp']);
    }

    /**
     * Récupère la consommation d'étude pour une période spécifique.
     *
     * Cette méthode vérifie le rôle de l'utilisateur afin de garantir les autorisations nécessaires.
     * Elle extrait les dates de début et de fin de la période à partir des données fournies dans la requête HTTP.
     * Elle récupère ensuite les informations de consommation liées à l'étude en fonction de ces dates et les formate
     * pour inclure les données structurées sur les mois et années correspondants.
     *
     * @param Request $request La requête HTTP contenant les données au format JSON (dates de la période choisie).
     *
     * @return JsonResponse La réponse JSON contenant les données de consommation formatées ou aucune réponse en cas d'absence de rôle valide.
     */
    #[Route('/api/getConsoEtudePeriodeChoisie', name: 'app_get_conso_etude_periode_choisie')]
    public function getConsoEtudePeriodeChoisie(Request $request)
    {
        $this->checkRole->checkRole(['ROLE_SUPER_ADMIN', 'ROLE_ADMIN', 'ROLE_COMPTABLE']);
        $dates = json_decode($request->getContent(), true);

        $dateDebut = DateTimeImmutable::createFromFormat('Y-m-d\TH:i:s.vT', $dates[0], new DateTimeZone('Europe/Paris'));
        $dateFin = DateTimeImmutable::createFromFormat('Y-m-d\TH:i:s.vT', $dates[1], new DateTimeZone('Europe/Paris'));

        $results = $this->erpRepo->findConsoByEtudeMoisDateDebutDateFin($this->getUser()->getEtude(), $dateDebut, $dateFin);
        $retourJson = [];
        foreach ($results as &$result) {
            $createdAt = $result['created_at'];
            $result['ladate'] = $createdAt->format('Y/m'); // Formate en 'YYYY/MM'
            $result['lanais'] = $createdAt->format('Y');   // Année
            $result['leMois'] = $createdAt->format('m');   // Mois
            
            array_push($retourJson, $result);
        }
        return $this->json($results, 200, [], ['groups' => 'all_erp']);

    }

    /**
     * Endpoint pour envoyer des données vers l'ERP.
     *
     * Vérifie les rôles de l'utilisateur pour s'assurer qu'il dispose des autorisations requises.
     * Parse les données JSON reçues dans la requête et les envoie au service ERP.
     * Retourne une réponse JSON contenant les données envoyées ou un message d'erreur en cas d'échec.
     *
     * Rôles requis : ROLE_SUPER_ADMIN, ROLE_ADMIN, ROLE_NOTAIRE.
     */
    #[Route('/api/sendErp', name: 'app_send_erp')]
    public function sendErp(Request $request): Response
    {
        try {
            $this->checkRole->checkRole(['ROLE_SUPER_ADMIN', 'ROLE_ADMIN', 'ROLE_NOTAIRE']);
            $commandes = json_decode($request->getContent(), true);

            $sendErp = $this->erpService->sendErp($commandes, $this->getUser());

            if ($sendErp) {
                return $this->json($sendErp, 200, [], ['groups' => 'all_erp']);
            } else {
                return $this->json(['error' => 'Erreur lors de l’envoi ERP'], 500);
            }
        } catch (\RuntimeException $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        } catch (\Exception $e) {
            return $this->json(['error' => 'Erreur interne : ' . $e->getMessage()], 500);
        }
    }

    /**
     * Gère la réception des données ERP en ligne, les envoie au service ERP et
     * retourne une réponse JSON contenant l'URL du template, des données JavaScript
     * et une clé générée.
     *
     * @param Request $request La requête HTTP contenant les données ERP.
     * @param SessionInterface $session L'interface de session pour stocker la clé ERP.
     *
     * @return Response La réponse JSON avec les informations nécessaires.
     */
    #[Route('/api/erpEnLigne', name: 'app_erp_en_ligne', stateless: false)]
    public function erpEnLigne(Request $request, SessionInterface $session): Response
    {
        $erpEnLigne = json_decode($request->getContent());
        $retourApi = $this->erpService->sendErpEnLigne($erpEnLigne, $this->getUser());

        $session->set('cle-erp', $retourApi->CLE);

        $templateUrl = $this->generateUrl('app_show_erp_en_ligne', [], UrlGeneratorInterface::ABSOLUTE_URL);

        return $this->json([$templateUrl, $retourApi->JS, $retourApi->CLE]);
    }

    /**
     * Affiche le rendu d'un ERP en ligne à partir des données passées en paramètre.
     *
     * @param Request $request La requête contenant les données encodées en base64 dans les paramètres de requête.
     * @return JsonResponse|Response Retourne une réponse JSON en cas d'erreur (données manquantes ou non initialisées)
     * ou rend une vue Twig avec les variables décodées.
     */
    #[Route('/showErpEnLigne', name: 'app_show_erp_en_ligne', stateless: false)]
    public function showErpEnLigne(Request $request): JsonResponse|Response
    {
        $donnees = $request->query->get('donnees');
        $donnees = base64_decode($donnees);
        $tableauDonnees = explode(',', $donnees);

        $jquery = $tableauDonnees[0];
        $erp = $tableauDonnees[1];
        $google = $tableauDonnees[2];

        // Vérification que les variables sont bien initialisées
        if (!$jquery || !$erp || !$google) {
            return new JsonResponse(['error' => 'Variables non initialisées'], Response::HTTP_BAD_REQUEST);
        }

        // Rendu du template avec les variables
        return $this->render('erp_en_ligne/index.html.twig', [
            'jquery' => $jquery,
            'erp' => $erp,
            'google' => $google,
        ]);
    }

    /**
     * Change l'état d'un ERP en ligne.
     *
     * @param Request $request La requête contenant les informations pour modifier l'état de l'ERP.
     * @return Response Retourne une réponse JSON indiquant "success" en cas de succès ou "error" en cas d'échec.
     */
    #[Route('/api/changeEtatErpEnLigne', name: 'app_change_etat_erp_en_ligne')]
    public function changeEtatErpEnLigne(Request $request): Response
    {
        $erpEnLigne = json_decode($request->getContent());
        if($this->erpService->updateErpEnLigne($erpEnLigne->cle)) {
            return $this->json('success');
        } else {
            return $this->json('error', 500);
        }
    }

    /**
     * Récupère les fichiers ERP en fonction d'une clé fournie.
     *
     * @param Request $request La requête contenant les données nécessaires, notamment la clé 'cle'.
     * @return Response Retourne une réponse JSON contenant les fichiers ERP si trouvés, ou un message d'erreur si non trouvés.
     */
    #[Route('/api/getErpFile', name: 'app_get_erp_file', methods: ['POST'])]
    public function getErpFile(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        $filesErp = $this->erpApi->getErpFile($data['cle']);

        if ($filesErp == null) {
            return $this->json(['message' => 'Files not found'], 404);
        } else {
            return $this->json($filesErp, 200);
        }
    }

    /**
     * Récupère la synthèse d'un ERP à partir de sa clé.
     *
     * @param Request $request La requête contenant les données JSON avec la clé de l'ERP.
     * @return Response Retourne une réponse JSON contenant la synthèse de l'ERP si trouvée, ou un message d'erreur si non trouvée.
     */
    #[Route('/api/getErpSynthesis', name: 'app_get_erp_synthesis', methods: ['POST'])]
    public function getErpSynthesis(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        $synthesisErp = $this->erpApi->getErpQrCode($data['cle']);

        if ($synthesisErp == null) {
            return $this->json(['message' => 'Synthesis not found'], 404);
        } else {
            return $this->json($synthesisErp, 200);
        }
    }

    /**
     * Génère un fichier ZIP contenant des documents PDF spécifiques basés sur une clé fournie et le retourne en tant que réponse.
     *
     * @param Request $request La requête contenant les données JSON, notamment la clé utilisée pour récupérer les fichiers ERP.
     * @return Response Retourne un fichier ZIP contenant les fichiers PDF si des fichiers correspondants sont trouvés, ou un message d'erreur si aucun fichier n'est disponible.
     */
    #[Route('/api/getErpZip', name: 'app_get_erp_zip', methods: ['POST'])]
    public function getErpZip(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        $filesErp = $this->erpApi->getErpFile($data['cle']);

        if ($filesErp == null) {
            return $this->json(['message' => 'Files not found'], 404);
        } else {
            // Filtrer les fichiers PDF des types ESRIS, ERPS et ICPE
            $filteredFiles = array_filter($filesErp, function ($file) {
                return in_array($file->FILE, ['ESRIS', 'ERPS', 'ICPE', 'GEORISQUES', 'ENSA']) && $file->FORMAT === 'PDF';
            });

            // Télécharger les fichiers PDF
            $downloadedFiles = [];
            foreach ($filteredFiles as $file) {
                $fileContent = file_get_contents($file->URL);
                $filePath = sys_get_temp_dir() . '/' . $file->FILE . '.pdf';
                file_put_contents($filePath, $fileContent);
                $downloadedFiles[] = ['path' => $filePath, 'name' => $file->FILE . '.pdf'];
            }

            // Créer le fichier ZIP
            $zipFilePath = sys_get_temp_dir() . '/files.zip';
            $this->zipService->createZip($downloadedFiles, $zipFilePath);

            // Retourner le fichier ZIP en réponse
            return new BinaryFileResponse($zipFilePath, 200, [], true, ResponseHeaderBag::DISPOSITION_ATTACHMENT);
        }
    }

    #[Route('/api/downloadPdfJustificatifErp', name: 'app_download_pdf_justificatif', methods: ['POST'])]
    public function downloadPdfJustificatifErp(Request $request): Response
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (empty($data['cle']) || empty($data['beneficiaire'])) {
                return $this->json(['message' => 'cle or beneficiaire not found'], 400);
            }

            $erp = $this->erpRepo->findOneBy(['cle' => $data['cle']]);
            if (!$erp) {
                return $this->json(['message' => 'ERP not found'], 404);
            }

            $destinataire = $data['beneficiaire'];
            $filePath = $this->pdfGenerator->generateJustificatifErp($erp,$destinataire);

            if (!$filePath || !file_exists($filePath)) {
                $this->logger->error('PDF generation failed for ERP: ' . $data['cle']);
                return $this->json(['message' => 'PDF generation failed'], 500);
            }

            $response = new BinaryFileResponse($filePath);
            $response->headers->set('Content-Type', 'application/pdf');
            $response->setContentDisposition(
                ResponseHeaderBag::DISPOSITION_ATTACHMENT,
                'justificatif_' . $data['beneficiaire'] . '.pdf'
            );
            $response->deleteFileAfterSend(true);

            return $response;

        } catch (\Exception $e) {
            $this->logger->error('Error in downloadPdfJustificatifErp: ' . $e->getMessage());
            return $this->json(['message' => 'Internal server error'], 500);
        }
    }

    /**
     * Renouvelle les informations d'un ERP.
     *
     * @param Request $request La requête contenant les données nécessaires au renouvellement de l'ERP.
     * @return Response Retourne une réponse JSON contenant les informations de renouvellement si réussi, ou un message d'erreur en cas d'échec.
     */
    #[Route('/api/renouveler', name: 'app_renouveler')]
    public function renouveler(Request $request)
    {
        $erp = json_decode($request->getContent());
        $erp = $this->erpRepo->findOneBy(['id' => $erp->id]);
        $renouvellement = $this->erpService->renouveler($erp, $this->getUser());

        if ($renouvellement) {
            return $this->json($renouvellement, 200);
        } else {
            return $this->json('error', 500);
        }
    }

    /**
     * Récupère les données nécessaires pour les justificatifs ERP.
     *
     * Cette méthode retourne une liste des enregistrements ERP ayant un état de 3
     * et dont le justificatif n'a pas encore été généré (generation_justificatif = 0).
     * Les données retournées sont filtrées selon les groupes de sérialisation
     * 'data_for_justificatifs_erp' et 'last_facture_only'.
     *
     * @Route("genere-document/dataForJustificatifsERP", name="app_data_for_justificatifs_erp", methods={"GET"})
     *
     * @return JsonResponse Les données des justificatifs ERP au format JSON.
     */
    #[Route('genere-document/dataForJustificatifsERP', name: 'app_data_for_justificatifs_erp', methods: ['GET'])]
    public function getDataForJustificatifsERP()
    {
        $dataJustificatifs = $this->erpRepo->findBy(['etat' => 3, 'generation_justificatif' => 0]);
        return $this->json($dataJustificatifs, 200, [], ['groups' => ['data_for_justificatifs_erp', 'last_facture_only']]);
    }

    /**
     * Met à jour l'état d'un justificatif ERP.
     *
     * Cette méthode met à jour l'état de génération d'un justificatif ERP en fonction de son identifiant.
     * Elle prend en entrée un JSON contenant l'identifiant de l'ERP, le nouvel état et l'ancien état.
     *
     * @param Request $request La requête contenant les données nécessaires à la mise à jour.
     * @return JsonResponse La réponse JSON indiquant le succès ou l'échec de la mise à jour.
     */
    #[Route('genere-document/updateEtatJustificatif', name: 'app_update_etat_justificatifs', methods: ['POST'])]
    public function updateEtatJustificatifERP(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        if (!$data || !isset($data['idErp']) || !$data['idErp']) {
            return $this->json(['message' => 'Erp not found'], 404);
        }

        try {

            $query = $this->em->createQuery(
                'UPDATE App\Entity\Erp e SET e.generation_justificatif = :newEtat 
     WHERE e.id = :id AND e.generation_justificatif = :oldEtat'
            )->setParameter('newEtat', $data['newEtat'])
                ->setParameter('id', $data['idErp'])
                ->setParameter('oldEtat', $data['oldEtat']);


            $affectedRows = $query->execute();
            return $this->json([
                'success' => true,
                'message' => ' Etat de facture mis à jour avec succès ',
                'affectedRows' => $affectedRows
            ], 200);
        } catch (\Exception $e) {
            $this->logger->error('Unexpected error: ' . $e->getMessage());
            return $this->json([
                'success' => false,
                'message' => 'Erreur inattendue'
            ], 500);
        }
    }

    /**
     * @Route("genere-document/suppressionJustificatifsERP", name="app_suppression_justificatifs_erp", methods={"GET"})
     *
     * Cette méthode permet de récupérer une liste de justificatifs ERP générés .
     *
     * @return JsonResponse Retourne une réponse JSON contenant la liste des justificatifs ERP
     *                      avec le groupe de sérialisation 'data_for_justificatifs_erp'.
     *
     * @throws \Exception Si une erreur survient lors de la récupération de la date actuelle.
     */
    #[Route('genere-document/suppressionJustificatifsERP', name: 'app_suppression_justificatifs_erp', methods: ['GET'])]
    public function SuppressionJustificatifsErp()
    {
        $dateNow = new DateTimeImmutable();
        $listeJustifs = $this->erpRepo->findByDateGeneration($dateNow);
        return $this->json($listeJustifs, 200, [], ['groups' => ['data_for_justificatifs_erp']]);
    }

    /**
     * Télécharge un fichier PDF à partir d'une URL externe via le backend.
     *
     * @param Request $request La requête contenant l'URL du fichier à télécharger
     * @return Response Retourne le fichier PDF en réponse ou un message d'erreur
     */
    #[Route('/api/downloadPdfViaUrl', name: 'app_download_pdf_via_url', methods: ['POST'])]
    public function downloadPdfViaUrl(Request $request): Response
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (empty($data['url'])) {
                return $this->json(['message' => 'URL manquante'], 400);
            }

            $url = $data['url'];

            // Valider que l'URL est sécurisée
            if (!filter_var($url, FILTER_VALIDATE_URL) || (!str_starts_with($url, 'https://') && !str_starts_with($url, 'http://'))) {
                return $this->json(['message' => 'URL invalide'], 400);
            }

            // Télécharger le fichier depuis l'URL
            $fileContent = file_get_contents($url);

            if ($fileContent === false) {
                $this->logger->error('Impossible de télécharger le fichier depuis: ' . $url);
                return $this->json(['message' => 'Impossible de télécharger le fichier'], 500);
            }

            // Créer une réponse avec le contenu du fichier
            $response = new Response($fileContent);
            $response->headers->set('Content-Type', 'application/pdf');
            $response->headers->set('Content-Disposition', 'attachment');

            return $response;

        } catch (\Exception $e) {
            $this->logger->error('Erreur lors du téléchargement du PDF: ' . $e->getMessage());
            return $this->json(['message' => 'Erreur interne du serveur'], 500);
        }
    }

    /**
     * Télécharge un fichier ZIP à partir d'une URL externe via le backend.
     *
     * @param Request $request La requête contenant l'URL du fichier à télécharger
     * @return Response Retourne le fichier ZIP en réponse ou un message d'erreur
     */
    #[Route('/api/downloadZipViaUrl', name: 'app_download_zip_via_url', methods: ['POST'])]
    public function downloadZipViaUrl(Request $request): Response
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (empty($data['url'])) {
                return $this->json(['message' => 'URL manquante'], 400);
            }

            $url = $data['url'];

            // Valider que l'URL est sécurisée
            if (!filter_var($url, FILTER_VALIDATE_URL) || (!str_starts_with($url, 'https://') && !str_starts_with($url, 'http://'))) {
                return $this->json(['message' => 'URL invalide'], 400);
            }

            // Télécharger le fichier depuis l'URL
            $fileContent = file_get_contents($url);

            if ($fileContent === false) {
                $this->logger->error('Impossible de télécharger le fichier ZIP depuis: ' . $url);
                return $this->json(['message' => 'Impossible de télécharger le fichier'], 500);
            }

            // Créer une réponse avec le contenu du fichier
            $response = new Response($fileContent);
            $response->headers->set('Content-Type', 'application/zip');
            $response->headers->set('Content-Disposition', 'attachment');

            return $response;

        } catch (\Exception $e) {
            $this->logger->error('Erreur lors du téléchargement du ZIP: ' . $e->getMessage());
            return $this->json(['message' => 'Erreur interne du serveur'], 500);
        }
    }
     #[Route('/api/clearErp', name: 'app_clear_erp', methods: ['POST'])]
    public function clearErp(Request $request, ErpRepository $er,EntityManagerInterface $em): Response
    {
         $id = json_decode($request->getContent(), true);
         try {
             $erpAMasquer = $er->find($id);
             if (!$erpAMasquer) {
                 return $this->json(['success' => 0, 'message' => 'ERP introuvable'], 404);
             }
             $erpAMasquer->setMasque(1);
             $em->flush();
             return $this->json(['success' => 1], 200);
         } catch (\Exception $exception) {
            return $this->json(['success' => 0, 'message' => $exception->getMessage()], 500, );
         }
    }

    #[Route('/api/getErpByCle/{cle}', name: 'app_get_erp_by_cle', methods: ['GET'])]
    public function getErpByCle($cle): Response
    {
        $erp = $this->erpRepo->findOneBy(['cle' => $cle]);
        if ($this->getUser()->getEtude()->getId() != $erp->getEtude()->getId()) {
            return $this->json(['message' => 'Erreur d\'autorisation'], 404);
        }
        if (!$erp) {
            return $this->json(['message' => 'ERP not found'], 404);
        }
        return $this->json($erp, 200, [], ['groups' => ['erp']]);
    }
}
