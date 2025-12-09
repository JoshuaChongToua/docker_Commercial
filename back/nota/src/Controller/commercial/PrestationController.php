<?php

namespace App\Controller\commercial;

use App\Repository\PrestationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PrestationController extends AbstractController
{
    #[Route('/commercial/getAllPackCredits', name: 'app_commercial_prestation')]
    public function getAllPackCredits(PrestationRepository $prestationRepository): Response
    {
        $listePackCredits = $prestationRepository->findBy(["type" => "PACK"]);
        return $this->json($listePackCredits, Response::HTTP_OK, [], ['groups' => 'liste_pack_credits']);
    }
}
