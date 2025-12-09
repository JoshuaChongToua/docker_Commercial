<?php

namespace App\Controller\commercial;

use App\Entity\Logiciel;
use App\Repository\LogicielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LogicielController extends AbstractController
{

    public function __construct(private LogicielRepository $logicielRepository)
    {
    }

    #[Route('/commercial/getAllLogiciels', name: 'app_commercial_get_all_logiciels', methods: ['GET'])]
    public function getAllLogiciels(): Response
    {
        $logiciels = $this->logicielRepository->findAll();

        return $this->json($logiciels, 200, [], ['groups' => 'commercial_all_logiciels']);

    }

    #[Route('/commercial/getLogiciel/{id}', name: 'app_commercial_get_logiciel', methods: ['GET'])]
    public function getLogiciel(Logiciel $logiciel): Response
    {
        return $this->json($logiciel, 200, [], ['groups' => 'commercial_all_logiciels']);
    }
}
