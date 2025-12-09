<?php

namespace App\DataFixtures;

use DateTimeImmutable;
use App\Entity\Notification;
use App\Repository\ErpRepository;
use App\Repository\UrbanismeRepository;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use App\Repository\TypeNotificationRepository;
use App\Repository\UserRepository;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class NotificationFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private UrbanismeRepository $urbaRepo, private TypeNotificationRepository $tnRepo, private ErpRepository $erpRepo, private UserRepository $userRepo) {}

    /**
     * Charge des données de notification fictives dans la base de données SQLite.
     *
     * Cette méthode génère 55 notifications aléatoires en utilisant des données simulées
     * et les persiste dans la base de données via l'ObjectManager.
     *
     * Chaque notification contient des informations liées au type, à l'état, à la date de création
     * et d'expiration, au statut de lecture, au sujet, au contenu, à l'utilisateur associé, ainsi qu'à
     * d'autres entités comme ERP ou Urbanisme, en fonction de la condition parité.
     *
     * Les notifications possèdent aussi un canal de distribution basé sur les utilisateurs disponibles,
     * et l'ensemble des persistes est finalisé avec un flush de ObjectManager.
     *
     * @param ObjectManager $manager Instance de gestion des entités utilisée pour persister les notifications.
     */
    public function load(ObjectManager $manager):void
    {
        $fake = new fakeDonnees();

        for ($i = 0; $i < 55; $i++) {
            // $manager->persist((new Notification())
            //         ->setTypeNotification($this->tnRepo->findAll()[round(rand(0, 3))])
            //         ->setEtat(round(rand(0, 1)))
            //         ->setErp($this->erpRepo->findAll()[round(rand(0, count($this->erpRepo->findAll()) - 1))])
            //         ->setUrbanisme($this->urbaRepo->findAll()[round(rand(0, count($this->urbaRepo->findAll()) - 1))])
            //         ->setCreatedAt(new DateTimeImmutable)
            //         ->setExpiredAt((new DateTimeImmutable())->modify('+1 month'))
            //         ->setLu(round(rand(0, 1)))
            //         ->setSujet($fake->getSujetNotif()[round(rand(0,19))])
            //         ->setContenu($fake->getContenuNotif()[round(rand(0,19))])
            //         ->setUser($this->userRepo->findAll()[round(rand(0, count($this->userRepo->findAll())- 1))])
            //     );

            $user = $this->userRepo->findAll()[round(rand(0, count($this->userRepo->findAll())- 1))];
            
            $channels = [
                "http://localhost:8000/user-{$user->getId()}/urba-disponible",
                "http://localhost:8000/user-{$user->getId()}/erp-disponible",
            ];

            if ($i % 2 == 0) {
                $manager->persist((new Notification())
                        ->setChannel($channels[round(rand(0,1))])
                        ->setTypeNotification($this->tnRepo->findAll()[round(rand(0, 3))])
                        ->setEtat(round(rand(0, 1)))
                        ->setErp($this->erpRepo->findAll()[round(rand(0, count($this->erpRepo->findAll()) - 1))])
                        // ->setUrbanisme($this->urbaRepo->findAll()[round(rand(0, count($this->urbaRepo->findAll()) - 1))])
                        ->setCreatedAt(new DateTimeImmutable)
                        ->setExpiredAt((new DateTimeImmutable())->modify('+1 month'))
                        ->setLu(round(rand(0, 1)))
                        ->setSujet($fake->getSujetNotif()[round(rand(0, 19))])
                        ->setContenu($fake->getContenuNotif()[round(rand(0, 19))])
                        ->setUser($user)
                );
            } else {
                $manager->persist((new Notification())
                        ->setChannel($channels[round(rand(0,1))])
                        ->setTypeNotification($this->tnRepo->findAll()[round(rand(0, 3))])
                        ->setEtat(round(rand(0, 1)))
                        // ->setErp($this->erpRepo->findAll()[round(rand(0, count($this->erpRepo->findAll()) - 1))])
                        ->setUrbanisme($this->urbaRepo->findAll()[round(rand(0, count($this->urbaRepo->findAll()) - 1))])
                        ->setCreatedAt(new DateTimeImmutable)
                        ->setExpiredAt((new DateTimeImmutable())->modify('+1 month'))
                        ->setLu(round(rand(0, 1)))
                        ->setSujet($fake->getSujetNotif()[round(rand(0, 19))])
                        ->setContenu($fake->getContenuNotif()[round(rand(0, 19))])
                        ->setUser($user)
                );
            }

            $manager->flush();
        }
    }

    public function getDependencies(): array
    {
        return [TypeNotificationFixtures::class, UserFixtures::class, UrbanismeFixtures::class, ErpFixtures::class];
    }
}
