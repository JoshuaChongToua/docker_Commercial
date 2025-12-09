<?php

namespace App\EventsSubscriber;

use App\Service\NotificationsService;
use App\Events\MessageSentToCommercialEvent;
use App\Repository\ConversationRepository;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;


class MessageSentToCommmercialSubscriber  implements EventSubscriberInterface
{
    public function __construct(
        private readonly NotificationsService $notificationService,
        private readonly ConversationRepository $convRepo,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            MessageSentToCommercialEvent::class => 'onMessageSent',
        ];
    }


    public function onMessageSent(MessageSentToCommercialEvent $event)
    {
        $messagesSemaine = $this->convRepo->findMessagesSemaineGlisante();
        $compteurNotifsMessagesSemaine = count($messagesSemaine);
        $e = $event->getMessageToCommercial();

        $message = (int)$compteurNotifsMessagesSemaine;

        if ($event->getMessageToCommercial()->isAuteur()) {
            $channel = "http://localhost:8000/new-message-from-Not";
            $this->notificationService->sendNotificationsAll($channel, $message, $e);
        } else {
            $channel = "http://localhost:8000/new-message-from-commercial";
            $this->notificationService->sendNotificationsAll($channel, $message, $e);
        }
    }
}
