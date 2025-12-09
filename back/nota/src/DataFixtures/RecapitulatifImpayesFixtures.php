<?php

namespace App\DataFixtures;

use App\Entity\RecapitulatifImpayes;
use App\Repository\FactureRepository;
use App\Repository\UserRepository;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class RecapitulatifImpayesFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private FactureRepository $factRepo, private UserRepository $userRepo)
    {
    }


    /**
     * Charge des données fictives dans la base de données pour les récapitulaitfs des factures impayées.
     *
     * @param ObjectManager $manager Gestionnaire d'entités utilisé pour persister les données.
     */
    public function load(ObjectManager $manager):void
    {

        $manager->persist((new RecapitulatifImpayes())
                ->setCreatedAt((new DateTimeImmutable()))
                ->addFacture($this->factRepo->findAll()[1])
                ->setUser($this->userRepo->findAll()[1])
        );

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [FacturesFixtures::class];
    }
}
