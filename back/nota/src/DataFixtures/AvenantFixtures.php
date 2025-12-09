<?php

namespace App\DataFixtures;


use App\Entity\Avenant;
use App\Repository\AbonnementRepository;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class AvenantFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private AbonnementRepository $aboRepo)
    {
    }

    /**
     * Charge des données fictives dans la base de données.
     *
     * Cette méthode initialise un objet `fakeDonnees` pour créer des instances
     * d'Avenant avec des valeurs générées aléatoirement telles que l'abonnement,
     * la date de création, l'IBAN et le BIC. Les données sont ensuite persistées
     * dans la base de données avec l'aide de l'EntityManager.
     *
     * @param ObjectManager $manager Gestionnaire d'entités utilisé
     *                               pour persister les données.
     */
    public function load(ObjectManager $manager): void
    {
        $fake = new fakeDonnees();
        for ($i = 0; $i < 10; $i++) {
            $manager->persist((new Avenant())
                    ->setAbonnement($this->aboRepo->findAll()[round(rand(0, count($this->aboRepo->findAll()) - 1))])
                    ->setCreatedAt(new DateTimeImmutable())
                    ->setIban($fake->generateFrenchIBAN())
                    ->setBic($fake->getBic()[round(rand(0, count($this->aboRepo->findAll()) - 1))])
                    ->setMoyenPaiement('PRELEVEMENT')
            );
           
        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [AbonnementFixtures::class];
    }
}
