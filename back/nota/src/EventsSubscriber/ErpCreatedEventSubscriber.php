<?php

namespace App\EventsSubscriber;

use App\Events\ErpCreatedEvent;
use App\Service\NotificationsService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class ErpCreatedEventSubscriber implements EventSubscriberInterface
{

    public function __construct(private NotificationsService $notificationService) {}

    /**
     * Récupère l'évènement de création d'Erp
     *
     * @return array
     */
    public static function getSubscribedEvents(): array
    {
        return [ErpCreatedEvent::class => 'onErpAvailable'];
    }

    /**
     * Gère l'envoi de notification lorsqu'un erp est disponible
     *
     * @param ErpCreatedEvent $event - Evènement de création d'erp
     * @return void
     */
    public function onErpAvailable(ErpCreatedEvent $event): void
    {
        $e = $event->getErp();

        $channel = "http://localhost:8000/user-{$e->getUser()->getId()}/erp-disponible";
        $message = "Le document concernant l'ERP se trouvant à l'adresse " . $e->getAdresse() . ", " . $e->getCp() . " " . $e->getVille() . " est désormais disponible à destination de l'utilisateur " . $e->getUser()->getEmail();
        $this->notificationService->sendNotificationsAll($channel, $message, $e);
    }
}
