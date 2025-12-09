<?php

namespace App\Service;

use App\Entity\Credit;
use App\Events\CreditLowEvent;
use App\Repository\EtudeRepository;
use App\Repository\FactureRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\EventsSubscriber\CreditLowSubscriber;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;


class CreditService
{
    public function __construct(
        private readonly FactureRepository $factureRepository,
        private readonly NotificationsService $notificationService,
        private readonly EtudeRepository $etudeRepository,
        private readonly Tools $tools,
        private readonly EmailingService $emailingService,
        private readonly EntityManagerInterface $em,
        private readonly EventDispatcherInterface $eventDispatcher,
        private readonly CreditLowSubscriber $creditLowSubscriber,
       
    ) {}


    public function getSoldeCreditsByEtude()
    {

        $listfacture = $this->factureRepository->findLastFactureGroupByEtudeWithNoNotifAndLowCredits();
        
        foreach ($listfacture as $facture) {

            $superAdmin = $this->tools->getSuperAdminOfEtude($facture->getEtude());
            $this->emailingService->sendMailFinDeCredits($superAdmin);
            $etude = $this->etudeRepository->findOneBy(['id' => $facture->getEtude()->getId()]);

            $this->checkLowCredit($etude->getCredit());
            $facture->setNotificationFinPack(1);
            $this->em->persist($facture);
            $this->em->flush();
            
        }
    }

    public function checkLowCredit(Credit $credit)
    {
        $creditSolde = $credit->getSolde();
        
        if ($creditSolde <= 5) {
            $creditLowEvent = new CreditLowEvent($credit, $credit->getSolde());
            $this->creditLowSubscriber->onCreditLow($creditLowEvent);
        }
    }
}
