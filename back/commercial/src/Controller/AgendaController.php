<?php

namespace App\Controller;

use App\Repository\RendezVousRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AgendaController extends AbstractController
{
    public function __construct(private RendezVousRepository $rdvRepo, private UserRepository $userRepository) {

    }

    #[Route('/api/agenda/getEvents', name: 'app_get_events_agenda_connected_user')]
    public function getEventsForCommercialConnectedOrCommercialSelected(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        if ($data) {
            $commercial = $this->userRepository->find($data);
        } else {
            $commercial = $this->getUser();
        }

//        $liste_alertes = $this->alerteRepo->findBy(['attribue_a' => $commercial, "masquer" => false]);
        $liste_rdv = $this->rdvRepo->findBy(['attribue_a' => $commercial, "masquer" => false]);

        return $this->json([
//            "alertes" => $liste_alertes,
            "rdv" => $liste_rdv,
            "type" => "rdv"
        ],
        200, [], ["groups" => "agenda_events"]);
    }

}
