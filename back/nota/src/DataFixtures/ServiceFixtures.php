<?php

namespace App\DataFixtures;

use App\Entity\Service;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;


class ServiceFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private EntityManagerInterface $em)
    {
    }


    /**
     * Charge des données fictives dans la base de données pour les services.
     *
     * @param ObjectManager $manager Gestionnaire d'entités utilisé pour persister les données.
     */
    public function load(ObjectManager $manager): void
    {

        $services = ['Service Commercial', 'Assistance', 'Service Urbanisme', 'Service Comptabilité', 'Service ERP'];

        foreach ($services as $key => $service)
            $manager->persist((new Service())
                    ->setLibelle($service)
                    ->setSlug($service)
            );

        $manager->flush();
    }


    public function getDependencies(): array
    {
        return [UserFixtures::class, FacturesFixtures::class];
    }
}
