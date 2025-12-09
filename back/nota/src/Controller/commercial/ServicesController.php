<?php

namespace App\Controller\commercial;

use App\Repository\ServiceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ServicesController extends AbstractController
{
    /**
     * Retourne la liste des services
     *
     * @param ServiceRepository $serviceRepo
     * @return Response
     */
    #[Route('/commercial/getListeServices', name: 'app_commercial_get_liste_services')]
    public function getListeServices(ServiceRepository $serviceRepo): Response
    {
        return $this->json($serviceRepo->findAll(), 200, [], ['groups' => 'services_list']);
    }
}
