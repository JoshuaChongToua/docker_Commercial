<?php

namespace App\DataFixtures;

use App\Entity\FormeJuridique;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class FormeJuridiqueFixtures extends Fixture
{
    public function __construct()
    {
    }

    /**
     * Charge des données factices dans la base de données.
     *
     * Cette méthode utilise l'objet `fakeDonnees` pour générer aléatoirement
     * des données relatives aux formes juridiques, puis les persiste et les
     * sauvegarde dans la base de données SQLite via l'EntityManager.
     *
     * @param ObjectManager $manager Gestionnaire d'entités permettant de persister les données.
     */
    public function load(ObjectManager $manager): void
    {
        $fake = new fakeDonnees();

        for ($i = 0; $i < 50; $i++) {
            # code...

            $manager->persist((new FormeJuridique())
                    ->setLibelle($fake->getFormeJuridiqueLibele()[round(rand(0, count($fake->getFormeJuridiqueLibele()) - 1))])
            );
            $manager->flush();
        }
    }
}
