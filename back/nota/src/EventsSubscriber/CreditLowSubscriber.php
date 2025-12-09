<?php
namespace App\EventsSubscriber;

use App\Service\Tools;
use App\Events\CreditLowEvent;
use App\Service\NotificationsService;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class CreditLowSubscriber implements EventSubscriberInterface
{
    public function __construct(private HubInterface $mercureHub, private Tools $tools, private NotificationsService $notificationService) {}

    public static function getSubscribedEvents(): array
    {
        return [
            CreditLowEvent::class => 'onCreditLow',
        ];
    }




    public function onCreditLow(CreditLowEvent $event): void
    {
    $e = $event->getCredit();
    $superAdmin = $this->tools->getSuperAdminOfEtude($e->getEtude());

    $channel = "http://localhost:8000/user-{$superAdmin->getId()}/credit-bas";
    $message = "Votre étude ". $e->getEtude()->getSociete()."dispose de " . $e->getSolde()." crédits,  et ne pourra bientôt plus faire de commande. Pensez à recharger votre compte";
    $this->notificationService->sendNotificationsAll($channel, $message, $e);
  

    }
}
