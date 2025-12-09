<?php

namespace App\Controller\commercial;

use App\Entity\Etude;
use App\Entity\Urbanisme;
use App\Manager\UrbanismeManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HistoriqueUrbaController extends AbstractController
{
    public function __construct(
        private readonly UrbanismeManager $urbanismeManager
    ) {}
    #[Route('/commercial/getAllUrba/{id}', name: 'app_commercial_get_histo_urba')]
    public function editInfosClient(Etude $etude): Response
    {
        if (!$etude) {
            return $this->json('etude introuvable', 404);
        }

        return $this->json($etude->getUrbanismes(), 200, [], ['groups' => 'all_urbanisme']);
    }

    #[Route('/commercial/annuler-urbanisme/{id}', name: 'app_commercial_annuler_urbanisme', methods: ['POST'])]
    public function annuler(Urbanisme $urbanisme): Response
    {
        if (!$urbanisme) {
            return $this->json(['error' => 'Urbanisme introuvable.'], 404);
        }

        try {
            $updated = $this->urbanismeManager->annuler($urbanisme);
            return $this->json($updated, 200, [], ['groups' => 'urba']);
        } catch (\Throwable $e) {
            return $this->json(['error' => 'Une erreur est survenue.'], 500);
        }
    }

    #[Route('/commercial/rembourser-urbanisme/{id}', name: 'app_commercial_rembourser_urbanisme', methods: ['POST'])]
    public function rembourser(Urbanisme $urbanisme): Response
    {
        if (!$urbanisme) {
            return $this->json(['error' => 'Urbanisme introuvable.'], 404);
        }

        try {
            $updated = $this->urbanismeManager->rembourser($urbanisme);
            
            return $this->json($updated, 200, [], ['groups' => 'urba']);
        } catch (\Throwable $e) {
            return $this->json(['error' => 'Une erreur est survenue lors du remboursement.'.
         $e], 500);
        }
    }

    #[Route('/commercial/telecharger-urbanisme/{id}', name: 'app_commercial_telecharger_urbanisme', methods: ['POST'])]
    public function telecharger(Urbanisme $urbanisme): Response
    {
        if (!$urbanisme) {
            return $this->json(['error' => 'Urbanisme introuvable.'], 404);
        }

        try {
            $pdfContent = $this->urbanismeManager->telecharger($urbanisme);
            return new Response(
                $pdfContent,
                200,
                [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="urbanisme-'.$urbanisme->getId().'.pdf"',
                ]
            );
        } catch (\Throwable $e) {
            return $this->json(['error' => 'Une erreur est survenue.'], 500);
        }
    }
}
