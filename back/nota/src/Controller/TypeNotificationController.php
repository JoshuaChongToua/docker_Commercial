<?php

namespace App\Controller;

use App\Repository\TypeNotificationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TypeNotificationController extends AbstractController
{
    #[Route('/type/notification', name: 'app_type_notification')]
  public function index(): Response
  {
    return $this->render('type_notification/index.html.twig', [
      'controller_name' => 'TypeNotificationController',
    ]);
  }

    /**
     * Récupère tous les types de notification depuis le dépôt et retourne les données au format JSON.
     */
  #[Route('api/getTypeNotification', name: 'app_get_type_notification')]
  public function getTypeNotification(TypeNotificationRepository $tnRepo): Response
  {
      return $this->json($tnRepo->findAll(), 200, [], ['groups' => 'type_notif']);
  }
}
