<?php

namespace App\DataFixtures;

use App\Entity\Tva;
use App\Entity\TypeCredit;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class TypeCreditFixtures extends Fixture
{
    /**
     * @param ObjectManager $manager Gestionnaire d'entités pour persister dans la base de données.
     */
    public function load(ObjectManager $manager): void
    {

        $typeCredit = [
            'erp',
            'pack_credits',
            'abonnement',
            'remboursement',
            'offerts',
            'periode_essai',
            'remise_a_zero'
        ];

        foreach ($typeCredit as $type) {
            $manager->persist((new typeCredit())->setLibelle($type));
        }

        $manager->flush();
    }
}
