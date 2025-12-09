<?php

namespace App\DataFixtures;

use App\Entity\Plateforme;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PlateformeFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $plateformes =  ['NOT', 'NR', 'EP', 'PR'];

        foreach ($plateformes as $p) {
            $manager->persist((new Plateforme)->setLibelle($p));
        }

        $manager->flush();
    }
}
