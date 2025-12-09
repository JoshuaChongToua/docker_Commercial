<?php

namespace App\Controller;

use App\Repository\FactureRepository;
use App\Service\EmailingService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TestFacturationController extends AbstractController
{
    #[Route('/test/facturation', name: 'app_test_facturation')]
    public function index(): Response
    {
        return $this->render('test_facturation/index.html.twig', [
            'controller_name' => 'TestFacturationController',
        ]);
    }
    // #[Route('/test/mail', name: 'app_test_facturation')]
    // public function testmail(EmailingService $emailingService, FactureRepository $factureRepo)
    // {
    //     $test = $emailingService->sendMailFacture($factureRepo->find(321));
    //     return $this->json('ok');
    // }
}
