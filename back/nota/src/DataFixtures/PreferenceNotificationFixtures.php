<?php

namespace App\DataFixtures;


use DateTimeImmutable;
use App\Entity\Notification;
use App\Entity\TypeNotification;
use App\DataFixtures\UserFixtures;
use App\Repository\UserRepository;
use Doctrine\Persistence\ObjectManager;
use App\Repository\NotificationRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use App\DataFixtures\TypeNotificationFixtures;
use App\Entity\PreferenceNotification;
use App\Repository\TypeNotificationRepository;
use App\Repository\PreferenceNotificationRepository;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;


class PreferenceNotificationFixtures extends Fixture implements DependentFixtureInterface
{
     public function __construct(private UserRepository $userRepo, private TypeNotificationRepository $tnRepo )
     {

     }

    /**
     * Charge des données fictives dans la base de données pour les préférences de notifications.
     *
     * @param ObjectManager $manager Gestionnaire d'entités utilisé pour persister les données.
     */
    public function load(ObjectManager $manager):void
     {
                $manager->persist((new PreferenceNotification())
                        ->setTypeNotification($this->tnRepo->findAll()[round(rand(0,7))])
                        ->setUser($this->userRepo->findAll()[0])
                 );
                $manager->flush();
     }

     public function getDependencies(): array
     {
        return [UserFixtures::class, TypeNotificationFixtures::class];
     }

}