<?php

namespace App\DataFixtures;

use App\Entity\PackUrba;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PackUrbaFixtures extends Fixture
{

    public function __construct()
    {
    }

    /**
     * Charge des données fictives dans la base de données pour les pack urba.
     *
     * @param ObjectManager $manager Gestionnaire d'entités utilisé pour persister les données.
     */
    public function load(ObjectManager $manager):void
    {
        for ($i = 0; $i < 20; $i++) {

            $packUrba = new PackUrba();
            $packUrba->setEtat(1);
            $manager->persist($packUrba);
        }
        $manager->flush();
    }
   
}
