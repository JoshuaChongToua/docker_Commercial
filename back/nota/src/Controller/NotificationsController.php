<?php

namespace App\Controller;

use App\Entity\Notification;
use App\Repository\NotificationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Exception;

class NotificationsController extends AbstractController
{
    #[Route('/notifications', name: 'app_notifications')]
    public function index(): Response
    {
        return $this->render('notifications/index.html.twig', [
            'controller_name' => 'NotificationsController',
        ]);
    }

    /**
     * Retourne le nombre de notifications non lues
     *
     * @param NotificationRepository $notificationRepo
     * @return Response
     */
    #[Route('/api/getNombreNotificationsNonLues', name: 'app_get_nombre_notifications_non_lues')]
    public function getNombreNotificationsNonLus(NotificationRepository $notificationRepo): Response
    {
        $result = count($notificationRepo->findBy(['user' => $this->getUser(), 'lu' => false]));
        return $this->json($result);
    }

    /**
     * Retourne toutes les notifications
     *
     * @param NotificationRepository $notificationRepo
     * @return Response
     */
    #[Route('/api/getAllNotifications', name: 'app_get_notifications')]
    public function getAllNotifications(NotificationRepository $notificationRepo): Response
    {
        $result = $notificationRepo->findBy(['user' => $this->getUser()]);
        return $this->json($result, 200, [], ['groups' => 'all_notifications']);
    }

    /**
     * Marque toutes les notifications comme lues
     *
     * @param NotificationRepository $notificationRepo
     * @param EntityManagerInterface $em
     * @return Response
     */
    #[Route('/api/markAllRead', name: 'app_mark_all_read')]
    public function getMarkAllRead(NotificationRepository $notificationRepo, EntityManagerInterface $em): Response
    {
        $results = $notificationRepo->findBy(['user' => $this->getUser()]);

        foreach ($results as $result) {
            $result->setLu(true);
            $em->persist($result);
        }
        $em->flush();

        $resultsLus = $notificationRepo->findBy(['user' => $this->getUser()]);

        return $this->json($resultsLus, 200, [], ['groups' => 'all_notifications']);
    }

    /**
     * Marque une conversation comme lue
     *
     * @param Notification $notif
     * @param EntityManagerInterface $em
     * @return Response
     */
    #[Route('/api/markSingleNotifAsRead/{id}', name: 'app_mark_as_read', methods: ['POST'])]
    public function getMarkSingleNotifRead(Notification $notif, EntityManagerInterface $em): Response
    {
        // Vérification que la notification appartient à l'utilisateur connecté
        if ($notif->getUser() !== $this->getUser()) {
            return $this->json(['success' => false, 'message' => 'Accès refusé'], 403);
        }

        $notif->setLu(true);

        try {
            $em->persist($notif);
            $em->flush();
            return $this->json(['success' => true, 'message' => 'Notification marquée comme lue'], 200);
        } catch (Exception $e) {
            return $this->json(['success' => false, 'message' => 'Une erreur est survenue'], 500);
        }
    }

    /**
     * Marque une sélection de notifications comme lues
     *
     * @param Request $request
     * @param EntityManagerInterface $em
     * @param NotificationRepository $nr
     * @return Response
     */
    #[Route('/api/markSelectionAsRead', name: 'app_mark_selection_as_read', methods: ['POST'])]
    public function markSelectionAsRead(Request $request, EntityManagerInterface $em, NotificationRepository $nr): Response
    {
        $idList = json_decode($request->getContent());

        if (json_last_error() !== JSON_ERROR_NONE || empty($idList)) {
            return $this->json(['success' => false, 'message' => "Aucun notification fournie"], 400);
        }
        try {
            $notifications = $nr->findBy(['id' => $idList]);
            if (empty($notifications)) {
                return $this->json(['success' => false, 'message' => "Aucune notification trouvée"], 400);
            }
            foreach ($notifications as $notification) {
                $notification->setLu(true);
                $em->persist($notification);
            }
            $em->flush();
            return $this->json(['success' => true, 'message' => 'Les notifications ont été marquées comme lues'], 200);
        } catch (Exception $e) {
            return $this->json(['success' => false, 'message' => "Une erreur est survenue"], 500);
        }

    }


    /**
     * Supprime les notifications spécifiques
     *
     * @param Request $request
     * @param EntityManagerInterface $em
     * @param NotificationRepository $nr
     * @return Response
     */
    #[Route('/api/deleteNotifications', name: 'app_delete_notifications', methods: ['POST'])]
    public function deleteNotification(Request $request, EntityManagerInterface $em, NotificationRepository $nr): Response
    {
        $idList = json_decode($request->getContent());

        if (empty($idList)) {
            return $this->json(['success' => false, 'message' => "Aucun notification fournie"], 400);
        }
        try {
            $notifications = $nr->findBy(['id' => $idList]);
            if (empty($notifications)) {
                return $this->json(['success' => false, 'message' => "Aucune notification trouvée"], 400);
            }
            foreach ($notifications as $notification) {

                $em->remove($notification);
            }
            $em->flush();
            return $this->json(['success' => true, 'message' => 'Les notifications ont été supprimées'], 200);
        } catch (Exception $e) {
            return $this->json(['success' => false, 'message' => "Une erreur est survenue"], 500);
        }

    }

}
