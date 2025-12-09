<?php

namespace App\EventsSubscriber;

use App\Events\UrbaCreatedEvent;
use App\Service\NotificationsService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class UrbaCreatedEventSubscriber implements EventSubscriberInterface
{

    public function __construct(private NotificationsService $notificationService) {}

    /**
     * Récupère l'évènement de création de document d'urbanisme
     *
     * @return array
     */
    public static function getSubscribedEvents(): array
    {
        return [UrbaCreatedEvent::class => 'onUrbaAvailable'];
    }

    /**
     * Gère l'envoi de notification lorsqu'un document d'urbanisme est disponible
     *
     * @param UrbaCreatedEvent $event - Evènement de création de document d'urbanisme
     * @return void
     */
    public function onUrbaAvailable(UrbaCreatedEvent $event): void
    {
        $e = $event->getUrba();

        $typeUrba = match ($e->getType()) {
            1 => 'Certificat d\'urbanisme d\'information' ,
            2 => 'Certificat d\'urbanisme opérationnel' ,
            3 => 'Note de renseignement d\'urbanisme',
            4 => 'Droit de préemption chrono',
            6 => 'Certificat d\'alignement',
            7 => 'Certificat de carrière',
            8 => 'Certificat de numérotage',
            9 => 'Certificat d\'hygiène, non-péril et salubrité',
        };

        $channel = "http://localhost:8000/user-{$e->getUser()->getId()}/urba-disponible";
        $message = "Le document concernant la demande de " . $typeUrba . " à l'adresse " . $e->getAdresse() . ", " . $e->getCp() . " " .  $e->getVille() . " est désormais disponible à destination de l'utilisateur " . $e->getUser()->getEmail();
        $this->notificationService->sendNotificationsAll($channel, $message, $e);
    }
}
