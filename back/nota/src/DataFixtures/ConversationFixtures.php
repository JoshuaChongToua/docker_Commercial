<?php

namespace App\DataFixtures;

use App\Entity\Conversation;
use App\Repository\ServiceRepository;
use App\Repository\UserRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;


class ConversationFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private UserRepository $userRepo, private ServiceRepository $serviceRepo) {}

    /**
     * Charge des données fictives dans la base de données SQLite.
     *
     * Cette méthode crée 300 instances de la classe Conversation avec des données générées aléatoirement.
     * Chaque instance est persistée dans l'EntityManager fourni et finalement enregistrée en base de données.
     *
     * @param ObjectManager $manager Gestionnaire d'entités pour manipuler les données persistées.
     */
    public function load(ObjectManager $manager): void
    {
        for ($i = 1; $i <= 300; $i++) {


            $fake = new fakeDonnees();
            $randomDate =  $fake->generateRandomDateTimeImmutable('01-01-2024');
            $manager->persist((new Conversation())
                    ->setUser($this->userRepo->findAll()[round(rand(0, count($this->userRepo->findAll()) - 1))])
                    ->setService($this->serviceRepo->findAll()[round(rand(0, count($this->serviceRepo->findAll()) - 1))])
                    ->setTitre($fake->getTitreConversation()[round(rand(0, count($fake->getTitreConversation()) - 1))])
                    ->setLu(round(rand(0, 1)))
                    ->setLuByCommercial(round(rand(0, 1)))
                    ->setCommercial(round(rand(1, 25)))
                    ->setCreatedAt($randomDate)
                    ->setUpdatedAt($randomDate)
                    ->setLuByCommercial(rand(0, 1))
            );
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class, ServiceFixtures::class];
    }
}
