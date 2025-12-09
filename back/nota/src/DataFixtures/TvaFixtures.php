<?php

namespace App\DataFixtures;

use App\Entity\Tva;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class TvaFixtures extends Fixture
{
    /**
     * Charge les données de TVA dans la base de données en initialisant
     * les taux standard, intermédiaire, réduit, ainsi que des taux spécifiques
     * pour certains départements en métropole et dans les DOM-TOM.
     *
     * - Taux standard : 20% pour les départements de métropole.
     * - Taux intermédiaire et réduit réservés à certains départements spécifiques.
     * - Taux particuliers pour les DOM-TOM (Guadeloupe, Martinique, etc.).
     * - Les départements à taux intermédiaire comme Paris (75) et Bouches-du-Rhône (13) sont également configurés.
     *
     * Persist les entités Tva et effectue un flush pour enregistrer les changements.
     *
     * @param ObjectManager $manager Gestionnaire d'entités pour persister dans la base de données.
     */
    public function load(ObjectManager $manager): void
    {
        // Taux de TVA standard en métropole
        $tauxStandard = 20.0;
        $tauxIntermediaire = 10.0;
        $tauxReduit = 5.5;

        // Taux de TVA spécifiques pour certains départements
        $tauxDomTom = [
            '971' => 8.5,  // Guadeloupe
            '972' => 8.5,  // Martinique
            '973' => 0,  // Guyane (exemptée de TVA mais on met un taux réduit pour l'exemple)
            '974' => 8.5,  // La Réunion
            '976' => 0,  // Mayotte
        ];

        // Ajout des départements de métropole (numéros 01 à 95)
        for ($i = 1; $i <= 95; $i++) {
            $departement = str_pad($i, 2, '0', STR_PAD_LEFT);  // Format 2 chiffres
            $tva = new Tva();
            $tva->setDepartement($departement);
            $tva->setTaux($tauxStandard);  // TVA standard 20%
            $manager->persist($tva);
        }

        // Ajout des taux spécifiques pour les DOM-TOM
        foreach ($tauxDomTom as $departement => $tauxTva) {
            $tva = new Tva();
            $tva->setDepartement($departement);
            $tva->setTaux($tauxTva);
            $manager->persist($tva);
        }

        // Ajouter des taux intermédiaires ou réduits pour d'autres départements si nécessaire
        // Exemple pour le taux intermédiaire (facultatif)
        $tauxIntermediairesDepartements = ['75', '13']; // Paris et Bouches-du-Rhône
        foreach ($tauxIntermediairesDepartements as $departement) {
            $tva = new Tva();
            $tva->setDepartement($departement);
            $tva->setTaux($tauxIntermediaire);
            $manager->persist($tva);
        }

        $manager->flush();
    }
}
