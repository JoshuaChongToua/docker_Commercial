<?php

namespace App\EventsSubscriber;

use App\Events\NotificationCreatedEvent;
use App\Service\NotificationsService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Symfony\Component\Serializer\SerializerInterface;

class MercureSubscriber implements EventSubscriberInterface
{


    public function __construct(private NotificationsService $notification, private HubInterface $hub, private readonly SerializerInterface $serializer) {}

    /**
     * Gère l'évènement de création de notification
     *
     * @return array
     */
    public static function getSubscribedEvents(): array
    {
        return [
            NotificationCreatedEvent::class => 'onPublishNotification',
            // NotificationReadEvent::class => 'onNotificationRead'
        ];
    }

    /**
     * Publie la notification
     *
     * @param NotificationCreatedEvent $event - Evènement de création de notification
     * @return void
     */
    public function onPublishNotification(NotificationCreatedEvent $event)
    {
        $notification = $event->getNotification();
        $channel = $notification->getChannel();
        $data = [
            'id' => $notification->getId(),
            'message' => $notification->getContenu(),
            'target' => $notification->getTarget(),
            'created_at' => $notification->getCreatedAt()->format(\DateTimeInterface::ATOM),
            'user' => $notification->getUser()
        ];
        $update = new Update($channel, $this->serializer->serialize(
            [
                'type' => 'notification',
                'data' => $data,
            ],
            'json',
            [
                'groups' => 'testNotifications',
                'iri' => false
            ]
        ), false);

        $this->hub->publish($update);
    }
    // public function onNotificationRead(NotificationReadEvent $event): void
    // {
    //     $user = $event->getUser();
    //     $update = new Update("/notifications/user/{$user->getId()}", '{"type": "notificationRead"}', true);

    //     $this->hub->publish($update);
    // }
}
