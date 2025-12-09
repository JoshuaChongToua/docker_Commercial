<?php

namespace App\Controller\commercial;

use App\Entity\Etude;
use App\Service\GenereAchatPackCreditsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AchatPackCreditController extends AbstractController
{
    public function __construct(private GenereAchatPackCreditsService $genereAchatPackCreditsService){

    }
    #[Route('/commercial/generationAchatPack/{id}', name: 'app_commercial_generation_achat_pack', methods: ['POST'])]
    public function generationAchatPackCredits(Etude $etude, Request $request): Response
    {
        $packId = $request->getContent();
        $initProcess = $this->genereAchatPackCreditsService->initProcess($etude, $packId);
        if($initProcess){
            return $this->json([
                'success'=> true,
                'solde' => $etude->getCredit()->getSolde(),
                'solde_dernier_achat' => $etude->getCredit()->getSoldeDernierAchat()
            ], Response::HTTP_OK);
        }else{
            return $this->json(['success' => false , 'message' => 'une erreur est survenue'], Response::HTTP_BAD_REQUEST);
        }
    }
}
