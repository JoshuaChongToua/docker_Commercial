<?php

namespace App\Controller\commercial;

use App\Manager\FactureManager;
use App\Repository\EtudeRepository;
use App\Repository\AbonnementRepository;
use App\Repository\AvoirRepository;
use App\Repository\TvaRepository;
use App\Service\EmailingService;
use App\Service\GenereRecapFacturesImpayeesService;
use App\Service\Tools;
use App\Entity\Avoir;
use App\Entity\Facture;
use App\Service\ZipService;
use Exception;
use App\Entity\Etude;
use App\Service\AwsService;
use App\Repository\FactureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;


class FactureController extends AbstractController
{

    public function __construct(
        private readonly AwsService           $awservice,
        private NormalizerInterface           $normalizer,
        private readonly FactureRepository    $factureRepository,
        private Tools                         $tools,
        private readonly EtudeRepository      $etudeRepository,
        private readonly AbonnementRepository $abonnementRepository,
        private readonly AvoirRepository      $avoirRepository,
        private readonly ZipService           $zipService,
        private FactureManager                $factureManager,
    )
    {
    }

    /**
     * Récupère les factures ERP associées à une étude spécifique.
     *
     * Cette méthode utilise l'identifiant d'une étude pour rechercher les factures ERP correspondantes.
     * Si l'étude n'est pas trouvée, une réponse avec le code 404 est retournée.
     * Si des factures sont trouvées, elles sont retournées en format JSON.
     * En cas d'erreur, un message d'erreur est retourné avec le code 500.
     *
     * @param EntityManagerInterface $em Gestionnaire d'entités pour récupérer les données.
     * @param FactureRepository $fr Dépôt pour accéder aux données des factures.
     * @param int $id Identifiant de l'étude.
     *
     * @return Response Réponse JSON contenant les factures ou un message d'erreur.
     */
    #[Route('/commercial/getFactureErp/{id}', name: 'app_commercial_get_facture_erp')]
    public function getFactureErp(Etude $etude, EntityManagerInterface $em, FactureRepository $fr): Response
    {
        if (!$etude) {
            return $this->json('etude introuvable', 404);
        }

        try {
            $factures = [];
            $factures = $fr->findFacturesErpByCriteres($etude->getId());

            if ($factures) {
                return $this->json($factures, 200, [], ['groups' => 'all_factures']);
            } else {
                return $this->json(['empty' => true, 'message' => 'Aucune facture trouvée']);
            }
        } catch (Exception $e) {
            return $this->json($e->getMessage(), 500);
        }
    }


    /**
     * Récupère les factures urbaines associées à une étude spécifique.
     *
     * @param EntityManagerInterface $em Le gestionnaire d'entités.
     * @param FactureRepository $fr Le repository des factures.
     * @param int $id L'identifiant de l'étude.
     *
     * @return Response Renvoie les factures trouvées sous forme de JSON ou un message d'erreur.
     */
    #[Route('/commercial/getFactureUrba/{id}', name: 'app_commercial_get_facture_urba')]
    public function getFactureUrba(EntityManagerInterface $em, FactureRepository $fr, int $id): Response
    {
        $etude = $em->getRepository(Etude::class)->find($id);
        if (!$etude) {
            return $this->json('etude introuvable', 404);
        }
        try {
            $factures = [];
            $factures = $fr->findFacturesUrbaByCriteres($id);

            if ($factures) {

                return $this->json($factures, 200, [], ['groups' => 'all_factures']);
            } else {
                return $this->json($factures, 200);
            }
        } catch (Exception $e) {
            return $this->json($e->getMessage(), 500);
        }
    }


    /**
     * Contrôleur pour télécharger une facture à partir de son ID.
     *
     * Cette méthode prend en entrée une requête contenant l'ID de la facture
     * et l'ID de l'étude associée, télécharge le fichier correspondant depuis AWS
     * et renvoie le fichier si l'opération réussit, ou un message d'erreur en cas d'échec.
     *
     * @param Request $request La requête HTTP contenant les données nécessaires.
     *
     * @return Response Le fichier téléchargé ou une réponse JSON contenant un message d'erreur.
     */
    #[Route('/commercial/downloadFactureById', name: 'app_commercial_download_facture_by_id')]
    public function downloadFactureById(Request $request): Response
    {
        $idFact = json_decode($request->getContent(), true)['factureId'];
        $etudeId = json_decode($request->getContent(), true)['etudeId'];
        $file = $this->awservice->downloadFactureFromAWS($etudeId, $idFact);
        if ($file) {
            return $file;
        } else {
            return $this->json([
                'success' => false,
                'message' => 'Erreur lors du téléchargement du fichier',
            ], 500);
        }
    }


    /**
     * Récupère les contrats d'urbanisme d'une étude pour les afficher ou les télécharger.
     *
     * Cette méthode génère l'URL signée permettant d'accéder au fichier PDF du contrat d'urbanisme
     * correspondant à l'identifiant de l'étude fourni. Si le fichier n'est pas trouvé dans AWS S3,
     * une réponse JSON avec un statut HTTP 404 est retournée.
     *
     * @param int $etudeId L'identifiant de l'étude.
     * @return JsonResponse La réponse JSON contenant l'URL du fichier ou un message d'erreur.
     */
    #[Route('/commercial/getContratsUrbanismeToShowOrDownload/{etudeId}', name: 'app_commercial_get_contrats_urbanisme_to_show_or_download')]
    public function getContratsUrbanismeToShowOrDownload(int $etudeId): JsonResponse
    {

        $docName = 'contrat_urbanisme_' . $etudeId . '.pdf';

        $path = sprintf('contrats/etude_%d/%s', $etudeId, $docName);
//        $url = $this->awservice->getFileInAwsBucketWithPathToRetrieveSignedUrl($path);
        $url = $this->awservice->getFileInAwsBucket($path, $docName);

        if ($url instanceof JsonResponse) {
            return $url;
        } else if (false) {
            return $this->json('Fichier introuvable dans AWS S3.', 404);
        } else {
            return $this->json('Fichier introuvable dans AWS S3.', 404);
        }
    }

    /**
     * Récupère les nouveaux achats depuis le repository des factures.
     *
     * Cette méthode utilise le `FactureRepository` pour trouver les nouveaux achats,
     * les normalise en utilisant le normalizer, puis retourne les données sous format JSON.
     *
     * @param FactureRepository $fr Référentiel des factures permettant de récupérer les nouveaux achats.
     *
     * @return Response Retourne une réponse JSON contenant les nouveaux achats normalisés et enrichis.
     */
    #[Route('/commercial/new-achats', name: 'api_clients_new_achat')]
    public function getNewAchats(FactureRepository $fr): Response
    {

        $achats = $fr->findNewAchats();

        $data = array_map(function ($achats) {
            return [
                ...$this->normalizer->normalize($achats, null, ['groups' => 'new_achats']),
                'plateforme' => 'NOT',

            ];
        }, $achats);

        return $this->json($data);
    }


    #[Route('/commercial/count/achats', name: 'api_clients_count_new_achat')]
    public function geCountNewAchats(FactureRepository $fr): Response
    {
        $countArray = $fr->findCountAchats();
        $count = count($countArray);
        return $this->json($count, 200, []);
    }


    /**
     * Récupère les factures pour l'export comptable en fonction d'un intervalle de dates et d'un type spécifié.
     *
     * Analyse les données reçues depuis le frontend et filtre les factures à exporter pour la comptabilité.
     * Les résultats incluent des informations nécessaires comme les abonnements, les infos bancaires,
     * les détails des études, le taux de TVA et l'administrateur associé.
     *
     * @param Request $request Requête HTTP contenant les données du frontend (intervalle, type, plateforme).
     * @param FactureRepository $factureRepository Référentiel pour accéder aux données des factures.
     * @param TvaRepository $tvaRepository Référentiel pour accéder aux taux de TVA.
     *
     * @return JsonResponse Réponse HTTP contenant les données des factures formatées pour l'export comptable.
     */
    #[Route('/commercial/getFacturesExportCompta', name: 'app_commercial_get_factures_pour_export_compta', methods: ['POST'])]
    public function getFacturesPourExport(Request $request, FactureRepository $factureRepository, TvaRepository $tvaRepository): JsonResponse
    {
        $dataFromFront = json_decode($request->getContent(), true);

        $debut = new \DateTimeImmutable($dataFromFront['debutInterval']);
        $fin = new \DateTimeImmutable($dataFromFront['finInterval']);
        $type = match ($dataFromFront['type']) {
            'erp' => ['ABONNEMENT', 'ABONNEMENTSP', 'PACK', 'PACKSP'],
            'urba' => ['URBANISME'],
            'pack-urba' => ['PACK-URBANISME'],
        };

        $factures = $factureRepository->getFacturesForExportCompta($type, $debut, $fin);
        $data = [];
        foreach ($factures as $facture) {

            if ($dataFromFront['type'] == 'erp') {

                $abonnement = [
                    'id' => $facture->getAbonnement()->getId(),
                    'avenant' => $facture->getAbonnement()->getLastAvenant(),
                ];
                $infosBancaires = [
                    'iban' => $facture->getStatutPaiement()->getIban(),
                    'bic' => $facture->getStatutPaiement()->getBic()
                ];
            } else {
                $abonnement = [
                    'id' => $facture->getEtude()->getContratUrbanisme()->getId(),
                ];
                $infosBancaires = [
                    'iban' => $facture->getEtude()->getContratUrbanisme()->getIban(),
                    'bic' => $facture->getEtude()->getContratUrbanisme()->getBic(),
                ];
            }
            $data[] = [

                'id' => $facture->getId(),
                'numero' => $facture->getNumero(),
                'moyen_paiement' => $facture->getMoyenPaiement(),
                'montantHT' => $facture->getMontantHT(),
                'montantTTC' => $facture->getMontantTTC(),
                'created_at' => $facture->getCreatedAt(),
                'dateEcheance' => $facture->getDateEcheance(),
                'type' => strtoupper($dataFromFront['type']),
                'abonnement' => $abonnement,
                'infosBancaires' => $infosBancaires,
                'etude' => [
                    'id' => $facture->getEtude()->getId(),
                    'societe' => $facture->getEtude()->getSociete(),
                ],
                'tauxTva' => $tvaRepository->findOneBy(['departement' => $this->tools->getCpDepartementEtude($facture->getEtude())])->getTaux(),
                'admin' => $this->tools->getSuperAdminOfEtude($facture->getEtude()),
                'plateforme' => strtoupper($dataFromFront['plateforme']),

            ];

        }

        return $this->json($data, 200, [], ['groups' => 'export_factures']);

    }

    #[Route('/commercial/updateSepaFacture', name: 'app_commercial_update_sepa_facture', methods: ['POST'])]
    public function updateSepaFacture(Request $request, FactureRepository $factureRepository, EntityManagerInterface $em): JsonResponse
    {
        $factures = json_decode($request->getContent());
        try {
            foreach ($factures as $facture) {
                $fact = $factureRepository->find(['id' => $facture->id]);
                $fact->setExportSage(1);
                $em->persist($fact);
                $em->flush();
            }
            return $this->json($fact, 200, [], ['groups' => 'export_factures']);
        } catch (Exception $e) {
            return $this->json($e->getMessage(), 500);
        }
    }

    #[Route('/commercial/getFacturesImpayees', name: 'app_commercial_get_facture_impayees', methods: ['POST'])]
    public function getFacturesImpayees(Request $request, FactureRepository $factureRepository, EtudeRepository $etudeRepo, Tools $tools): JsonResponse
    {
        $dataIdentifiant = $request->getContent();
        $etude = $etudeRepo->findOneBy(['crpcen' => $dataIdentifiant]);

        $emailSA = $tools->getSuperAdminOfEtude($etude)->getEmail();
        if (!$etude) {
            return $this->json(['empty' => true, 'message' => 'Aucun client trouvé.']);
        }

        $listFacturesImpayees = $factureRepository->findFacturesImpayeesEchues($etude);
        return $this->json(['factures' => $listFacturesImpayees, 'etude' => $etude, 'super_admin' => $emailSA], 200, [], ['groups' => 'factures_impayees']);

    }

    #[Route('/commercial/genereRecapFactureImpayees/{id}', name: 'app_commercial_genere_recap_facture_impayees', methods: ['POST'])]
    public function genereRecapFacturesImpayees(Etude $etude, Request $request, GenereRecapFacturesImpayeesService $genereRecapPDFservice, TvaRepository $tvaRepository)
    {
        $superAdmin = $this->tools->getSuperAdminOfEtude($etude);
        $data = json_decode($request->getContent(), true);
        $etude = $data['etude'];
        $etude['tva'] = $tvaRepository->findByCodePostal($etude['cp'])->getTaux();
        $listeFact = $data['listeFactures'];

        $recap = $genereRecapPDFservice->generePDFrecapitualtif($etude, $listeFact, $superAdmin);
        $fileContent = file_get_contents($recap);

        return new Response($fileContent, 200, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="recap_impaye.pdf'
        ]);

    }

    #[Route('/commercial/genereRecapFactureImpayees/sendMail/{id}', name: 'app_commercial_genere_recap_facture_impayees_send_mail', methods: ['POST'])]
    public function genereRecapFacturesImpayeesAndSendMail(Etude $etude, Request $request, GenereRecapFacturesImpayeesService $genereRecapPDFservice, EmailingService $emailService)
    {
        $superAdmin = $this->tools->getSuperAdminOfEtude($etude);
        $data = json_decode($request->getContent(), true);
        $etude = $data['etude'];
        $listeFact = $data['listeFactures'];
        $destinataire = $data['destinataire'];

        $filePath = $genereRecapPDFservice->generePDFrecapitualtif($etude, $listeFact, $superAdmin);
        $mail_sent = $emailService->sendMailRecapFacturesImpayees($filePath, $destinataire, $etude);

        if ($mail_sent) {
            return $this->json(['success' => true, 'message' => 'Mail envoyé avec succès'], 200);
        } else {
            return $this->json(['error' => true, 'message' => 'Une erreur est survenue'], 200);
        }
    }


    #[Route('/commercial/getFacturesAndAvoirsByFilter', name: 'app_commercial_get_factures_and_avoirs_by_filter', methods: ['POST'])]
    public function getFacturesAndAvoirsByFilter(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $queryParams = $this->prepareRechercheParams($data);

        if (empty($queryParams[0]) && empty($queryParams[1]) && empty($queryParams[2])) {
            $factures = $this->factureRepository->findAll();
        } else {
            $factures = $this->factureRepository->findByFilters(...$queryParams);
        }

        $avoirs = $this->avoirRepository->findAvoirsListFactures($factures);

        return !empty($factures)
            ? $this->json($factures, 200, [], ['groups' => 'recherche_factures'])
            : $this->json([], 200);
    }

    private function prepareRechercheParams(array $data): array
    {
        $numClient = $data['numCompte'] ?? null;
        $numAbonnement = $data['numAbonnement'] ?? null;
        $numFacture = $data['numFacture'] ?? null;

        return [
            $numClient,
            $numAbonnement,
            $numFacture
        ];
    }

    #[Route('/commercial/changeStatutPaiementFactures', name: 'commercial_change_status_paiement_factures', methods: ['POST'])]
    public function changeStatutPaiementFactures(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);
            if (empty($data['listeFactures'])) {
                return $this->json([
                    'message' => 'Aucune facture sélectionnée.'
                ], 400);
            }
            $factures = $this->factureRepository->findBy(['id' => $data['listeFactures']]);
            if (count($factures) === 0) {
                return $this->json([
                    'message' => 'Aucune facture correspondante trouvée.'
                ], 404);
            }

            $statut = $data['statut'] == 'payee';
            $facturesModifiees = [];

            foreach ($factures as $facture) {
                if ($statut) {
                    if ($facture->getEtat() !== 4 && (!$facture->getAvoir())) {
                        $facture->setPaye($statut);
                        $entityManager->persist($facture);
                        $facturesModifiees[] = $facture;
                    }
                } else {
                    $facture->setPaye($statut);
                    $entityManager->persist($facture);
                    $facturesModifiees[] = $facture;
                }
            }

            $entityManager->flush();
            return $this->json([
                'message' => count($facturesModifiees) . ' facture(s) mise(s) à jour.',
                'factures' => $facturesModifiees,
            ], 200, [], ['groups' => 'recherche_factures']);
        } catch (\Throwable $th) {
            return $this->json(['message' => 'Une erreur est survenue lors de la mise à jour des statuts de paiement.'], 500);
        }
    }


    #[Route('/commercial/retablirFactures', name: 'commercial_retablir_factures', methods: ['POST'])]
    public function retablirFactures(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);
            $factures = $this->factureRepository->findBy(['id' => $data['listeFactures']]);
            $listFactureRetabli = [];

            foreach ($factures as $facture) {
                $avoir = $this->avoirRepository->findOneBy(['facture' => $facture->getId()]);
                if ($avoir && $avoir->getEtat() === 0 && $facture->getEtat() === 4) {
                    $facture->setEtat(3);
                    $entityManager->persist($facture);
                    $listFactureRetabli[] = $facture;
                }
            }
            $entityManager->flush();

            return $this->json($listFactureRetabli, 200, [], ['groups' => 'recherche_factures']);
        } catch (\Throwable $e) {
            return $this->json([
                'message' => 'Une erreur est survenue lors de la mise à jour de l\'état des factures.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    #[Route('/commercial/annulerFacture/{facture}', name: 'commercial_annuler_facture', methods: ['POST'])]
    public function annulerFacture(Facture $facture, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $avoir = $this->tools->genererAvoir($facture, $entityManager);
            $entityManager->persist($avoir);

            $entityManager->flush();
            return $this->json($facture, 200, [], ['groups' => 'recherche_factures']);
        } catch (\Throwable $e) {
            return $this->json([
                'message' => 'Une erreur est survenue lors de l\'annulation de la facture.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    #[Route('/commercial/downloadFacturesZip', name: 'commercial_download_factures_zip', methods: ['POST'])]
    public function downloadFacturesZip(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        $factures = $data['listeIdFactures'];

        if (empty($factures)) {
            return $this->json(['error' => 'Aucune facture reçue.'], 400);
        }

        $downloadedFiles = [];
        $factures = $this->factureRepository->findBy(['id' => $factures]);

        foreach ($factures as $facture) {
            $factureId = $facture->getId();
            $etudeId = $facture->getEtude()->getId();;
            $numero = $facture->getNumero();

            if (!$factureId || !$etudeId || !$numero) {
                continue;
            }

            $pdfPath = $this->awservice->downloadFactureFromAWS($etudeId, $factureId, true);

            if (!file_exists($pdfPath)) {
                continue;
            }

            $filePath = sys_get_temp_dir() . "/$numero.pdf";

            if (!copy($pdfPath, $filePath)) {
                continue;
            }

            $downloadedFiles[] = ['path' => $filePath, 'name' => "$numero.pdf"];
        }

        if (empty($downloadedFiles)) {
            return $this->json(['error' => 'Aucun fichier téléchargé.'], 400);
        }

        $zipFilePath = sys_get_temp_dir() . "/factures_" . uniqid() . ".zip";
        $this->zipService->createZip($downloadedFiles, $zipFilePath);

        if (!file_exists($zipFilePath) || filesize($zipFilePath) === 0) {
            return $this->json(['error' => 'Fichier ZIP vide ou non généré.'], 500);
        }

        return new BinaryFileResponse(
            $zipFilePath,
            200,
            [],
            true,
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            false,
            'factures.zip'
        );
    }

    /**
     * Récupère la liste des factures en attente de paiement.
     * @return JsonResponse
     * @throws \Doctrine\DBAL\Exception
     */
    #[Route('/commercial/getFacturesEnAttentePaiements', name: 'get_factures_en_attente_paiements', methods: ['GET'])]
    public function getFacturesEnAttentePaiements(): JsonResponse
    {
        $data = $this->factureRepository->findFacturesEnAttenteDePaiement();
        return $this->json($data, 200, [], ['groups' => 'factures_attente_paiements']);
    }

    #[Route('/commercial/getFacturesForExport', name: 'get_factures_for_export', methods: ['GET'])]
    public function getFacturesForExport(TvaRepository $tvaRepository, EntityManagerInterface $entityManager): JsonResponse
    {
        $factures = $this->factureRepository->findBy(['export_sage' => 0]);
        $result = [];
        foreach ($factures as $facture) {
            if ($facture->getMoyenPaiement() === "PRELEVEMENT") {
                $moyenPaiement = "PRVT";
            } else if ($facture->getMoyenPaiement() === "VIREMENT") {
                $moyenPaiement = "VIR";
            } else {
                $moyenPaiement = $facture->getMoyenPaiement();
            }

            $result[] = [
                'id' => $facture->getId(),
                'date' => $facture->getCreatedAt()->format('dmy'),
                'idClient' => $facture->getEtude()->getId(),
                'montantHT' => $facture->getMontantHT(),
                'montantTTC' => $facture->getMontantTTC(),
                'montantTva' => round($facture->getMontantTTC() - $facture->getMontantHT(), 2),
                'moyenPaiement' => $moyenPaiement,
                'numero' => $facture->getNumero(),
                'nPiece' => substr($facture->getNumero(), 1)
            ];
        }

        return $this->json($result, 200, []);
    }

    #[Route('/commercial/traitementFacturesExported', name: 'traitement_factures_exported', methods: ['POST'])]
    public function traitementFacturesExported(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $factures = json_decode($request->getContent(), true);
        foreach ($factures as $facture) {
            $fact = $this->factureRepository->find($facture['id']);
            if ($fact) {
                $fact->setExportSage(1);
                $entityManager->persist($fact);
            }
        }

        $entityManager->flush();

        return $this->json("Traitement effectué", 200, []);

    }


    #[Route('/commercial/getStatistiques/achats', name: 'get_statistiques_achats', methods: ['GET'])]
    public function getStatistiquesAchats(): JsonResponse
    {
        $factures = $this->factureRepository->findStatsAchat();
        $result = [
            'today' => $factures['today'],
            'todayAmount' => $factures['today_amount'],
            'yesterday' => $factures['yesterday'],
            'yesterdayAmount' => $factures['yesterday_amount'],
            'week' => $factures['week'],
            'weekAmount' => $factures['week_amount'],
            'lastWeek' => $factures['lastWeek'],
            'lastWeekAmount' => $factures['lastWeek_amount'],
            'month' => $factures['month'],
            'monthAmount' => $factures['month_amount'],
            'lastMonth' => $factures['lastMonth'],
            'lastMonthAmount' => $factures['lastMonth_amount'],
            'year' => $factures['year'],
            'yearAmount' => $factures['year_amount'],
            'lastYear' => $factures['lastYear'],
            'lastYearAmount' => $factures['lastYear_amount'],
            'packAmount' => $factures['pack_amount'],
            'abonnementAmount' => $factures['abonnement_amount'],
        ];

        return $this->json($result, 200, []);
    }

    #[Route('/commercial/getSearch/achats', name: 'get_search_achats', methods: ['POST'])]
    public function getSearchAchats(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $factures = $this->factureRepository->findSearch($data['period']);
        $data = array_map(function ($facture) {
            return [
                ...$this->normalizer->normalize($facture, null, ['groups' => 'new_achats']),
                'plateforme' => 'NOT',
            ];
        }, $factures);

        return $this->json($data, 200);
    }


}
