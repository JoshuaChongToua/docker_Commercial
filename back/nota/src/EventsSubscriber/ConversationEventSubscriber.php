<?php

namespace App\EventsSubscriber;

use App\Repository\MessageRepository;
use App\Service\NotificationsService;
use App\Events\ConversationAvailableEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class ConversationEventSubscriber implements EventSubscriberInterface
{

    public function __construct(private NotificationsService $notificationService, private MessageRepository $messageRepo) {}

    /**
     * Récupère l'évènement d'un nouveau message disponible dans une conversation
     *
     * @return array
     */
    public static function getSubscribedEvents(): array
    {
        return [ConversationAvailableEvent::class => 'onConversationAvailable'];
    }

    /**
     * Gère l'envoi de notification lorsqu'un message est disponible
     *
     * @param ConversationAvailableEvent $event - Evènement d'un nouveau message disponible
     * @return void
     */
    public function onConversationAvailable(ConversationAvailableEvent $event): void
    {

        $messagesSemaine = $this->messageRepo->findMessagesSemaineGlisante();

        $compteurNotifsMessagesSemaine = count($messagesSemaine);

        $conversation = $event->getConversation();
        $user = $conversation->getUser();

        // $channel = "http://localhost:8000/user-{$user->getId()}/message-disponible";
        $message = "Nouveau message " . $conversation->getId() . " est désormais disponible à destination de l'utilisateur " . $user->getEmail();
        // $this->notificationService->sendNotificationsAll($channel, $message, $conversation);

        $channel = "http://localhost:8000/new-message";

        // $channels = [
        //     // "http://localhost:8000/user-{$user->getId()}/message-disponible",
        //     "http://localhost:8000/new-message"
        // ];

        // foreach ($channels as $channel) {
        //     if ($channel == "http://localhost:8000/new-message") {
        //         $message = (int)$compteurNotifsMessagesSemaine;
        //         $this->notificationService->sendNotificationsAll($channel, $message, $conversation);
        //     }

        //     $this->notificationService->sendNotificationsAll($channel, $message, $conversation);
        // }

        $this->notificationService->sendNotificationsAll($channel, $message, $conversation);
    }
}
