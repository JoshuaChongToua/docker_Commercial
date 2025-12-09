<?php

namespace App\DataFixtures;

use App\DataFixtures\EtudeFixtures;
use App\Entity\ContratUrbanisme;
use App\Repository\EtudeRepository;
use Doctrine\Persistence\ObjectManager;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory;

class ContratUrbanismeFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private readonly EtudeRepository $etudeRepository)
    {
    }

    /**
     * Charge les données d'exemple dans la base de données SQLite pour les entités ContratUrbanisme.
     *
     * Cette méthode récupère toutes les études disponibles, génère des données fictives pour chaque contrat
     * et persiste ces contrats en base de données.
     *
     * @param ObjectManager $manager Gestionnaire d'entités utilisé pour persister les données.
     */
    public function load(ObjectManager $manager): void
    {
        $etudes = $this->etudeRepository->findAll();
        $faker = Factory::create('fr_FR');

        foreach ($etudes as $etude) {
            $contratUrba = new ContratUrbanisme();
            $contratUrba->setEtude($etude);
            $contratUrba->setUser($faker->randomElement($etude->getUsers()));
            $contratUrba->setEtat(0);
            $contratUrba->setMoyenPaiement('VIREMENT');
            $contratUrba->setIban($faker->iban('FR','',27));
            $contratUrba->setBic($faker->swiftBicNumber());
            $contratUrba->setTitulaireCompte($faker->userName());
            $contratUrba->setCreatedAt(new \DateTimeImmutable('now'));

            $manager->persist($contratUrba);
        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [EtudeFixtures::class];
    }
}