<?php

namespace App\DataFixtures;


use App\Entity\StatutPaiement;
use App\Repository\EtudeRepository;
use DateTimeImmutable;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory;

class StatutPaiementFixtures extends Fixture implements DependentFixtureInterface

{

    public function __construct(private EtudeRepository $etudeRepo)
    {
    }

    /**
     * Charge des données fictives dans la base de données pour les entités StatutPaiement.
     *
     * Cette méthode génère des entrées StatutPaiement en utilisant des données fournies par Faker et lie
     * ces entrées aux études obtenues depuis le repository "etudeRepo". Elle assigne différents attributs
     * tels que le statut, la date de création, le prix, le type de paiement et d'autres informations pertinentes
     * en fonction du type de paiement.
     *
     * @param ObjectManager $manager Le gestionnaire d'entités permettant de persister les données.
     */
    public function load(ObjectManager $manager):void
    {
        $faker = Factory::create();
        $etudes = $this->etudeRepo->findAll();

        foreach ($etudes as $etude) {
            $statutPaiement = new StatutPaiement();
            $statutPaiement->setStatut(rand(0, 1));
            $statutPaiement->setCreatedAt(new DateTimeImmutable());
            $statutPaiement->setEtude($etude);
            $statutPaiement->setPrixHt($faker->randomFloat(2, 0, 500));
            $statutPaiement->setType(rand(0, 1) == 0 ? 'PACK' : 'ABONNEMENT');
            $statutPaiement->setMoyenPaiement(rand(0, 1) == 0 ? 'CB' : 'PRELEVEMENT');
            if ($statutPaiement->getType() == 'ABONNEMENT') {
                $statutPaiement->setIban($faker->iban('FR'));
                $statutPaiement->setBic($faker->swiftBicNumber());
                $statutPaiement->setTitulaireCompte($faker->userName());
            }
            $statutPaiement->setUser($faker->randomElement($etude->getUsers()));

            $manager->persist($statutPaiement);
        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [EtudeFixtures::class, UserFixtures::class];
    }
}
