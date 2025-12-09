<?php

namespace App\Controller;

use App\Repository\FactureRepository;
use App\Repository\ServiceRepository;
use App\Repository\TvaRepository;
use App\Repository\UserRepository;
use App\Service\EmailingService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

class ServicesController extends AbstractController
{
    /**
     * Retourne la liste des services
     *
     * @param ServiceRepository $serviceRepo
     * @return Response
     */
    #[Route('/api/getListeServices', name: 'app_get_liste_services')]
    public function getListeServices(ServiceRepository $serviceRepo): Response
    {
        return $this->json($serviceRepo->findAll(), 200, [], ['groups' => 'services_list']);
    }


    //    route test emailing

    /**
     * Envoie un email pour activer un compte utilisateur ou pour une facture spécifique.
     *
     * @param EmailingService $emailingService
     * @param FactureRepository $factureRepository
     * @param UserRepository $userRepository
     * @return Response
     */
    #[Route('/sendMail', name: 'app_send_mail_commande')]
    public function sendMail(EmailingService $emailingService, FactureRepository $factureRepository, UserRepository $userRepository): Response
    {

        $facture = $factureRepository->find(23);

        //        dd($notificationsService->userRefusedNotifications($user,'demande_urbanisme_mail'));
        //        return $emailingService->sendMailFacture($facture);

        return $emailingService->sendMailActivateAccount($userRepository->find(177));
    }

    /**
     * Récupère le taux de TVA en fonction du code postal fourni.
     *
     * @Route("genere-document/getTauxTva", name="app_get_taux_tva")
     * 
     * @param TvaRepository $tvaRepository Le dépôt pour accéder aux données de TVA.
     * @param Request $request La requête HTTP contenant le code postal au format JSON.
     * 
     * @return Response Retourne une réponse JSON contenant les informations du taux de TVA,
     *                  avec un groupe de sérialisation 'taux_tva'.
     */
    #[Route('genere-document/getTauxTva', name: 'app_get_taux_tva')]
    public function getTauxTvaByEtudeCp(TvaRepository $tvaRepository, Request $request): Response
    {
        $cp =  json_decode($request->getContent(), true)['cp'];
        $tva = $tvaRepository->findByCodePostal($cp);
        return $this->json($tva, 200, [], ['groups' => 'taux_tva']);
    }
}
