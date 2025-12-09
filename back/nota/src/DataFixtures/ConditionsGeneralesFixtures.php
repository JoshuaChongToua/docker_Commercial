<?php
namespace App\DataFixtures;

use App\Entity\ConditionsGenerales;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;


class ConditionsGeneralesFixtures extends Fixture 
{
    public function __construct()
    {
        
    }

    /**
     * Charge un ensemble de données factices dans la base de données.
     *
     * Cette méthode utilise une boucle pour créer et persister 50 entités
     * de type ConditionsGenerales dans la base de données. Chaque entité est
     * initialisée avec une date de création et un type généré aléatoirement
     * à l'aide de la classe fakeDonnees.
     *
     * @param ObjectManager $manager Le gestionnaire d'entités utilisé pour persister les données.
     */
    public function load(ObjectManager $manager): void
    {

        for ($i=0; $i < 50; $i++) { 
            # code...
            $fake = new fakeDonnees();
            $manager->persist((new ConditionsGenerales())
                    ->setCreatedAt(new DateTimeImmutable())
                    ->setType($fake->genereType())

        );
        }
        $manager->flush();
    }
}