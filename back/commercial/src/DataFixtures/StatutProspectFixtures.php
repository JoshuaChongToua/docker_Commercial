<?php

namespace App\DataFixtures;

use App\Entity\StatutProspect;
use App\Repository\PlateformeRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class StatutProspectFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $statuts = [
            [
                'id' => 1,
                'nom' => 'Non qualifiés',
            ],
            [
                'id' => 2,
                'nom' => 'À contacter',
            ],
            [
                'id' => 3,
                'nom' => 'Contactés',
            ],
            [
                'id' => 4,
                'nom' => 'Rendez-vous fixé',
            ],
            [
                'id' => 5,
                'nom' => 'À recontacter',
            ],
            [
                'id' => 6,
                'nom' => 'Pas intéressés',
            ],
            [
                'id' => 7,
                'nom' => 'Importés',
            ],
        ];

        foreach ($statuts as $statut) {
            $statutEntity = new StatutProspect();
            $statutEntity->setNom($statut['nom']);
            $manager->persist($statutEntity);
        }
        $manager->flush();
    }
}
