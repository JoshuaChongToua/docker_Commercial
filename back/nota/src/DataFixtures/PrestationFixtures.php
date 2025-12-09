<?php

namespace App\DataFixtures;

use App\Entity\Prestation;


use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class PrestationFixtures extends Fixture
{
    /**
     * Charge les données des prestations dans la base de données SQLite.
     *
     * Cette méthode crée une liste de prestations avec leurs propriétés associées,
     * telles que le libellé, le prix HT, le nombre de crédits, et le type de prestation.
     * Les données sont ensuite persistées dans la base de données à l'aide de l'ObjectManager.
     *
     * @param ObjectManager $manager Gestionnaire d'entités permettant de persister les prestations.
     */
    public function load(ObjectManager $manager): void
    {
        $prestations = [
            ['libelle' => 'Pack de 10 crédits', 'puHT' => 54.50, 'nbCredits' => 10, 'type' => 'PACK'],
            ['libelle' => 'Pack de 25 crédits', 'puHT' => 136.25, 'nbCredits' => 25, 'type' => 'PACK'],
            ['libelle' => 'Pack de 50 crédits', 'puHT' => 272.50, 'nbCredits' => 50, 'type' => 'PACK'],
            ['libelle' => 'Pack de 100 crédits', 'puHT' => 545.00, 'nbCredits' => 100, 'type' => 'PACK'],
            ['libelle' => 'Pack de 500 crédits', 'puHT' => 2725.00, 'nbCredits' => 500, 'type' => 'PACK'],

            ['libelle' => 'Abonnement de 5 crédits/mois', 'puHT' => 27.25, 'nbCredits' => 5, 'type' => 'ABONNEMENT'],
            ['libelle' => 'Abonnement de 10 crédits/mois', 'puHT' => 54.50, 'nbCredits' => 10, 'type' => 'ABONNEMENT'],
            ['libelle' => 'Abonnement de 25 crédits/mois', 'puHT' => 136.25, 'nbCredits' => 25, 'type' => 'ABONNEMENT'],
            ['libelle' => 'Abonnement de 50 crédits/mois', 'puHT' => 272.50, 'nbCredits' => 50, 'type' => 'ABONNEMENT'],

            ['libelle' => 'Certificat d\'urbanisme d\'information', 'puHT' => 19.90, 'nbCredits' => 0, 'type' => 'URBANISME'],
            ['libelle' => 'Certificat d\'urbanisme opérationnel', 'puHT' => 19.90, 'nbCredits' => 0, 'type' => 'URBANISME'],
            ['libelle' => 'Note de renseignement d\'urbanisme', 'puHT' => 45.00, 'nbCredits' => 0, 'type' => 'URBANISME'],
            ['libelle' => 'Droit de préemption chrono', 'puHT' => 19.90, 'nbCredits' => 0, 'type' => 'URBANISME'],
            ['libelle' => 'Certificat d\'alignement', 'puHT' => 19.90, 'nbCredits' => 0, 'type' => 'URBANISME'],
            ['libelle' => 'Certificat de carrières', 'puHT' => 19.90, 'nbCredits' => 0, 'type' => 'URBANISME'],
            ['libelle' => 'Certificat de numérotage', 'puHT' => 19.90, 'nbCredits' => 0, 'type' => 'URBANISME'],
            ['libelle' => 'Certificat d\'hygiène, non-péril et insalubrité', 'puHT' => 19.90, 'nbCredits' => 0, 'type' => 'URBANISME'],
            ['libelle' => 'Pack urbanisme', 'puHT' => 92.00, 'nbCredits' => 0, 'type' => 'URBANISME'],
        ];
        foreach ($prestations as $presta) {

            $manager->persist((new Prestation())
                    ->setNbCredits($presta['nbCredits'])
                    ->setPrixHT($presta['puHT'])
                    ->setLibelle($presta['libelle'])
                    ->setType($presta['type'])
            );
        }
        $manager->flush();
    }
}
