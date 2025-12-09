<?php

namespace App\Controller;

use App\Entity\ContratUrbanisme;
use App\Entity\Urbanisme;
use App\Events\UrbaCreatedEvent;
use App\Repository\ContratUrbanismeRepository;
use App\Repository\PackUrbaRepository;
use App\Repository\PiecesUrbanismeRepository;
use App\Repository\PrestationRepository;
use App\Repository\UrbanismeRepository;
use App\Security\CheckRole;
use App\Service\AwsService;
use App\Service\CertifApiService;
use App\Service\Tools;
use App\Service\UrbanismeService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class UrbanismeController extends AbstractController
{


    public function __construct(
        private readonly CheckRole                $checkRole,
        private readonly EventDispatcherInterface $dispatcher,
        private readonly LoggerInterface          $logger,
        private readonly EntityManagerInterface   $em,
        private readonly UrbanismeRepository      $urbaRepo,
        private readonly AwsService               $awsService,
        private readonly CertifApiService         $certifApiService,
        private Tools                             $tools,
    )
    {
    }

    /**
     * Retourne la liste des dix dernières demandes de documents d'urbanismes
     *
     * @param UrbanismeRepository $urbanismeRepo
     * @return Response
     */
    #[Route('/api/getLastTenUrbanisme', name: 'app_get_last_ten_urbanisme')]
    public function getLastTenUrbanisme(UrbanismeRepository $urbanismeRepo): Response
    {
        if ($this->isGranted('ROLE_SUPER_ADMIN')) {
            $allUrbanisme = $urbanismeRepo->findAllUrbanisme($this->getUser()->getEtude()->getId());
            $allPackUrba = $urbanismeRepo->findAllPackUrba($this->getUser()->getEtude()->getId());
        } else {
            $allUrbanisme = $urbanismeRepo->findAllUrbanisme($this->getUser()->getEtude()->getId(), $this->getUser()->getId());
            $allPackUrba = $urbanismeRepo->findAllPackUrba($this->getUser()->getEtude()->getId(), $this->getUser()->getId());
        }
        $urba = array_merge($allUrbanisme, $allPackUrba);

        usort($urba, function ($a, $b) {
            return $b->getCreatedAt() <=> $a->getCreatedAt();
        });

        $lastTenUrba = array_slice($urba, 0, 10);

        return $this->json($lastTenUrba, 200, [], ['groups' => 'last_10_urbanisme']);
    }

    /**
     * Retourne toutes les demandes de documents d'urbanismes
     *
     * @param UrbanismeRepository $urbanismeRepo
     * @return Response
     */
    #[Route('/api/getAllUrbanisme', name: 'app_get_all_urbanisme')]
    public function getAllUrbanisme(UrbanismeRepository $urbanismeRepo): Response
    {
        if ($this->isGranted('ROLE_SUPER_ADMIN')) {
            $allUrbanisme = $urbanismeRepo->findAllUrbanisme($this->getUser()->getEtude()->getId());
            $allPackUrba = $urbanismeRepo->findAllPackUrba($this->getUser()->getEtude()->getId());
        } else {
            $allUrbanisme = $urbanismeRepo->findAllUrbanisme($this->getUser()->getEtude()->getId(), $this->getUser()->getId());
            $allPackUrba = $urbanismeRepo->findAllPackUrba($this->getUser()->getEtude()->getId(), $this->getUser()->getId());
        }
        $urba = array_merge($allUrbanisme, $allPackUrba);

        usort($urba, function ($a, $b) {
            return $b->getCreatedAt() <=> $a->getCreatedAt();
        });

        return $this->json($urba, 200, [], ['groups' => 'all_urbanisme']);
    }

    /**
     * Récupère toutes les prestations de type urbanisme
     *
     * @param PrestationRepository $prestationRepository
     * @return Response
     */
    #[Route('/api/getPrestationsUrba', name: 'app_get_all_prestations_urbanisme')]
    public function getAllPrestationsUrba(PrestationRepository $prestationRepository): Response
    {
        $prestationsUrba = $prestationRepository->findBy(['type' => 'URBANISME']);
        return $this->json($prestationsUrba, 200, [], ['groups' => 'nru_prestations']);
    }

    /**
     * Retourne tous les types de documents d'urbanismes
     *
     * @param PiecesUrbanismeRepository $piecesUrbaRepo
     * @return Response
     */
    #[Route('/api/getAllPiecesUrbanisme', name: 'app_get_all_pieces_urbanisme')]
    public function getAllPiecesUrbanisme(PiecesUrbanismeRepository $piecesUrbaRepo): Response
    {
        $listPiecesUrbanisme = $piecesUrbaRepo->findAll();
        return $this->json($listPiecesUrbanisme, 200, [], ['groups' => 'info_pieces_urbanisme']);
    }

    /**
     * Retourne une demande de document(s) d'urbanisme(s)
     *
     * @param UrbanismeRepository $urbaRepo
     * @param int $id
     * @return Response
     */
    #[Route('/api/getUrba/{id}', name: 'app_get_urba')]
    public function getUrba(UrbanismeRepository $urbaRepo, int $id): Response
    {
        $urba = $urbaRepo->findOneBy(['id' => $id]);
        if (!$urba) {
            return $this->json(['message' => 'Urba not found'], 404);
        }
        if ($this->getUser()->getEtude()->getId() != $urba->getEtude()->getId()) {
            return $this->json(['message' => 'Erreur d\'autorisation'], 404);
        }

        return $this->json($urba, 200, [], ['groups' => 'urba']);
    }

    /**
     *
     */
    #[Route('/api/getPackUrba/{id}', name: 'app_get_pack_urba')]
    public function getPackUrba(UrbanismeRepository $urbaRepo, int $id): Response
    {
        $urba = $urbaRepo->findOneBy(['id' => $id]);
        if (!$urba) {
            return $this->json(['message' => 'Urba not found'], 404);
        }
        if ($this->getUser()->getEtude()->getId() != $urba->getEtude()->getId()) {
            return $this->json(['message' => 'Erreur d\'autorisation'], 404);
        }

        $packUrba = $urba->getPackUrba();

        $listePiecesPackUrba = $urbaRepo->findBy(['packUrba' => $packUrba]);

        return $this->json($listePiecesPackUrba, 200, [], ['groups' => 'urba']);
    }

    /**
     * Met à jour l'état d'un pack d'urbanisme s'il n'est pas déjà défini à 3.
     *
     * @param Request $request Requête contenant les données du pack à mettre à jour.
     * @param PackUrbaRepository $packUrbaRepo Référentiel pour effectuer des opérations sur les entités PackUrba.
     * @return Response Réponse JSON indiquant le succès de l'opération.
     */
    #[Route('/api/updateEtatPackUrba', name: 'update_etat_pack_urba')]
    public function updateEtatPackUrba(Request $request, PackUrbaRepository $packUrbaRepo): Response
    {
        $packUrba = json_decode($request->getContent());
        $packUrbanisme = $packUrbaRepo->findOneBy(['id' => $packUrba->id]);
        if ($packUrbanisme->getEtat() != 3) {
            $packUrbanisme->setEtat(3);
            $this->em->persist($packUrbanisme);
            $this->em->flush();
        }
        return $this->json('success', 200);
    }

    /**
     *
     */
    #[Route('/api/sendUrba', name: 'app_send_urba')]
    public function sendUrba(Request $request, UrbanismeService $urbanismeService): Response
    {
        $this->checkRole->checkRole(['ROLE_SUPER_ADMIN', 'ROLE_ADMIN', 'ROLE_NOTAIRE']);

        $allCommandes = json_decode($request->getContent(), true);

        $sendUrba = $urbanismeService->sendUrba($allCommandes, $this->getUser());

        if ($sendUrba) {
            return $this->json($sendUrba, 200, [], ['groups' => 'all_urbanisme']);
        } else {
            return $this->json('error', 500);
        }

        
    }

    /**
     *
     */
    #[Route('/api/getPdf', name: 'app_get_pdf')]
    public function getPdf(Request $request, UrbanismeService $urbanismeService)
    {
        $demande = json_decode($request->getContent());
        $pdf = $urbanismeService->getPdf($demande);

        return $this->json(base64_encode($pdf));
    }

    /**
     *
     */
    #[Route('/api/getZip', name: 'app_get_zip')]
    public function getZip(Request $request, UrbanismeService $urbanismeService)
    {
        $demande = json_decode($request->getContent());
        $zip = $urbanismeService->getZip($demande);

        return $this->json(base64_encode($zip));
    }

    /**
     *
     */
    #[Route('/api/checkContratStatus', name: 'app_check_contrat_status')]
    public function checkContratStatus(ContratUrbanismeRepository $contraturbanismeRepository): JsonResponse
    {

        $contratUrba = $contraturbanismeRepository->findOneBy(['etude' => $this->getUser()->getEtude()]);

        if (!$contratUrba) {
            return $this->json(['success' => false, 'signed' => false]);
        } else if ($contratUrba->getEtat() === 2) {
            return $this->json(['success' => true, 'generatedButNoSigned' => $contratUrba->getEtat() == 2], 200);
        } else {
            return $this->json(['success' => true, 'signed' => $contratUrba->getEtat() == 3 ? true : false], 200);
        }
    }

    /**
     * Point d'entrée API pour ajouter un contrat d'urbanisme.
     *
     * Cette méthode permet de créer un nouveau contrat d'urbanisme sur base
     * des données envoyées dans la requête. Si les données sont invalides
     * ou manquantes, une réponse avec un code 404 est retournée.
     * En cas de succès, le contrat est enregistré en base de données,
     * et une réponse contenant un message de confirmation est renvoyée.
     * En cas d'erreur durant la création, une réponse avec un code 500
     * et un message d'erreur est envoyée.
     *
     * @param Request $request Requête contenant les données du contrat.
     * @return JsonResponse Réponse JSON indiquant le succès ou l'échec de l'opération.
     */
    #[Route('/api/addContratUrbanisme', name: 'app_add_contrat_urbanisme')]
    public function addContratUrbanisme(Request $request): JsonResponse
    {

        $data = json_decode($request->getContent(), true);
        if (!$data) {
            return $this->json(['success' => false], 404);
        }
        try {
            $contratUrba = (new ContratUrbanisme())
                ->setEtude($this->getUser()->getEtude())
                ->setUser($this->getUser())
                ->setEtat(0)
                ->setIban($this->tools->cleanString($data['iban']))
                ->setBic($data['bic'])
                ->setTitulaireCompte($data['titulaire'])
                ->setMoyenPaiement($data['moyenPaiement'])
                ->setCreatedAt(new \DateTimeImmutable('now'))
                ->setContratSigne(0);

            $this->em->persist($contratUrba);
            $this->em->flush();

            return $this->json(['success' => true, 'message' => 'Le contrat a bien été crée. Vous allez recevoir un mail vous invitant a le signer.'], 200);
        } catch (\Exception $e) {
            $this->logger->error('Erreur dans la création du contrat d\'urbanisme ' . $e->getMessage());
            return $this->json(['success' => false, 'message' => 'Une erreur est survenue, le contrat n\'as pas été crée.'], 500);
        }
    }

    /**
     * Récupère les attestations tacites.
     *
     * Cette méthode récupère les attestations tacites qui ont un état de 9,
     * un type de 1 ou 2, et qui n'ont pas encore été générées (generated_at est NULL).
     *
     * @param Request $request La requête HTTP.
     *
     * @return JsonResponse La réponse JSON contenant les attestations tacites.
     */
    #[Route('genere-document/getAttestationsTacites', name: 'app_get_attestations_tacites')]
    public function getAttestationsTacites(Request $request): JsonResponse
    {
        $attestations = $this->urbaRepo->findBy(['etat' => 9, 'type' => [1, 2], 'generated_at' => NULL]);
        return $this->json($attestations, 200, [], ['groups' => 'data_pour_attestation_tacite']);
    }

    /**
     * Met à jour le champ "generatedAt" de l'entité Urbanisme avec la date et l'heure actuelles.
     *
     * @param Urbanisme $attestation L'entité Urbanisme à mettre à jour.
     * @return JsonResponse Retourne une réponse JSON avec un message de succès ou d'erreur.
     *
     * @Route("genere-document/updateDateGeneration/{id}", name="app_update_date_generation")
     */
    #[Route('genere-document/updateDateGeneration/{id}', name: 'app_update_date_generation')]
    public function updateFieldGeneratedAt(Urbanisme $attestation): JsonResponse
    {
        try {
            $attestation->setGeneratedAt(new \DateTimeImmutable());
            $this->em->flush();
            return $this->json(['message' => 'Attestation modifié.'], 200, []);
        } catch (\Exception $e) {
            return new JsonResponse(['message' => $e->getMessage()], 500);
        }
    }

    /**
     * @Route("/api/getAttestationTaciteFromAWS/{id}", name="app_get_attestation_tacite_from_aws")
     *
     * Récupère une attestation tacite depuis AWS en fonction de l'ID de la demande d'urbanisme.
     *
     * @param Urbanisme|null $demandeUrba La demande d'urbanisme pour laquelle récupérer l'attestation.
     * @param UrbanismeService $urbanismeService Le service d'urbanisme utilisé pour les opérations.
     *
     * @return bool|Response La réponse JSON contenant le document ou un message d'erreur.
     *
     * @throws \Exception Si une erreur survient lors du téléchargement du document.
     */
    #[Route('/api/getAttestationTaciteFromAWS/{id}', name: 'app_get_attestation_tacite_from_aws')]
    public function getAttestationTacite(?Urbanisme $demandeUrba, UrbanismeService $urbanismeService)
    {

        if ($demandeUrba === null) {
            $this->logger->error('Les donées recués sont invalides ou manquantes.');
            return $this->json(['success' => false, 'message' => 'Données érronées.'], 400);
        }
        try {
            $etudeId = $this->getUser()->getEtude()->getId();

            $docName = "attestation_" . $demandeUrba->getId() . ".pdf";
            $path = sprintf('attestations_tacites/etude_%d/%s', $etudeId, $docName);
            $contratSigne = $this->awsService->getFileInAwsBucket($path, $docName);


            if (!$contratSigne) {
                return $this->json(['success' => false, 'message' => 'Erreur lors du téléchargement du document.'], 404);
            }
            return $contratSigne;
        } catch (\Exception $e) {
            $this->logger->error('Erreur lors du téléchargement du document: ' . $e->getMessage());
            return new JsonResponse([
                'success' => false,
                'message' => 'Erreur interne lors du traitement de la demande.',
            ], 500);
        }
    }

    #[Route('/api/downloadPdfViaCertifApi', name: 'app_download_pdf_via_certif_api', methods: ['POST'])]
    public function downloadPdfCertifApil(Request $request): Response
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (empty($data['type']) || empty($data['cle'])) {
                return $this->json(['message' => 'Données manquante'], 400);
            }
            $type = $data['type'];
            $cle = $data['cle'];


            // Télécharger le fichier depuis l'URL
            $fileContent = $this->certifApiService->getPdf($type, $cle);

            if ($fileContent === false) {
                $this->logger->error('Impossible de télécharger le fichier depuis');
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
}
