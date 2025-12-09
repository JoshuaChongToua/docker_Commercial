<?php

namespace App\DataFixtures;


use App\Entity\Offre;
use App\Repository\EtudeRepository;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;


class OffreFixtures extends Fixture implements DependentFixtureInterface,FixtureGroupInterface
{
    public function __construct(private EtudeRepository $etudeRepo) {}

    /**
     * Charge des données initiales pour l'entité Offre dans la base de données.
     *
     * Cette méthode crée une instance de l'entité Offre avec des données aléatoires,
     * puis la persiste dans la base de données en l'associant aux entités nécessaires.
     * Elle utilise les méthodes du repository pour récupérer les entités associées
     * et génère des valeurs aléatoires pour certaines propriétés comme le nombre de crédits,
     * le prix et la durée d'engagement.
     *
     * @param ObjectManager $manager Le gestionnaire d'entités utilisé pour persister les données.
     */
    public function load(ObjectManager $manager):void
    {
        $faker = Factory::create('fr_FR');
        $etudes=$this->etudeRepo->findAll();
        for ($i = 0; $i <= count($etudes); $i++) {
            $manager->persist((new Offre())
                ->setEtude($this->etudeRepo->findAll()[round(rand(0, count($this->etudeRepo->findAll()) - 1))])
                ->setNbCredit(round(rand(0, 100)))
                ->setPrixHT(round(rand(50, 100), 2))
                ->setCreatedAt(new DateTimeImmutable)
                ->setExpiredAt((new DateTimeImmutable())->modify('+12 month'))
                ->setDebutAbo((new DateTimeImmutable())->modify('first day of next month'))
                ->setDureeEngagement(rand(1, 48))
                ->setType($faker->randomElement(['PACK','ABONNEMENT']))
                ->setOffreNationale(0)
                ->setEtat(($faker->randomElement([0,1])))
            );
        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [EtudeFixtures::class];
    }
    public static function getGroups(): array
    {
        return ['offres_group'];
    }
}
