<?php

namespace App\Controller\commercial;

use App\Entity\Contrat;
use App\Manager\ContratUrbanismeManager;
use App\Repository\ContratUrbanismeRepository;
use App\Service\AwsService;
use Exception;
use App\Entity\Etude;
use App\Manager\ContratManager;
use App\Manager\AvenantManager;
use App\Manager\CreditManager;
use App\Manager\FactureManager;
use App\Manager\OffreManager;
use App\Manager\StatutPaiementManager;
use App\Manager\SuiviCreditManager;
use App\Repository\ContratRepository;
use App\Repository\TvaRepository;
use App\Service\Tools;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class ContratUrbanismeController extends AbstractController
{

    public function __construct(
        private readonly ContratUrbanismeRepository $contratUrbanismeRepository,
        private readonly ContratUrbanismeManager $contratUrbanismeManager,
    )
    {
    }

    #[Route('/commercial/getContratUrbanismeActif/{id}', name: 'app_commercial_get_contrat_urbanisme_actif_etude', methods: ['GET'])]
    public function getContratUrbanismeActif(Etude $etude, Request $request): JsonResponse
    {
        $contrat = $this->contratUrbanismeRepository->findOneBy(['etude' => $etude->getId()]);
        return $this->json($contrat, 200, [], ['groups' => 'contrat_urbanisme_info']);
    }

    #[Route('/commercial/updateContratUrbanisme/{id}', name: 'app_commercial_creation_contrat_urbanisme', methods: ['POST'])]
    public function updateContratUrbanisme(Etude $etude, Request $request): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);
            $contratUrbanisme = $this->contratUrbanismeRepository->findOneBy(['etude' => $etude->getId()]);
            if (!$contratUrbanisme) {
                return $this->json(["success" => false, "message" => 'Aucun contrat d\'urbanisme trouvé pour cette étude.'], 404);
            }
            $response = $this->contratUrbanismeManager->updateContratUrbanisme($contratUrbanisme, $data);

            return $this->json(["success" => $response['success'], "message" => $response['message']], $response['success'] ? 200 : 500);
        } catch (Exception $e) {
            return $this->json(["success" => false, "message" => $e->getMessage()], 500);
        }
    }
}
