<?php

namespace App\DataFixtures;

use App\Entity\Avoir;
use App\Repository\EtudeRepository;
use App\Repository\FactureRepository;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;


class AvoirFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private FactureRepository $factureRepo, private EtudeRepository $etudeRepo) {}

    /**
     * Charge des données fictives dans la base de données.
     *
     * Cette méthode génère et insère des entités Avoir à partir de données fictives et aléatoires.
     * Elle récupère aléatoirement des entités Etude et Facture existantes afin de les associer
     * aux objets Avoir créés. Chaque Avoir possède des propriétés telles que le numéro généré,
     * les montants HT et TTC, et un type choisi parmi une liste prédéfinie.
     *
     * @param ObjectManager $manager Gestionnaire d'entités permettant de persister les objets en base de données.
     */
    public function load(ObjectManager $manager): void
    {
        $type = ['urba', 'abo', 'pack', 'pack-urba'];

        $fake = new fakeDonnees();
        // $facture = $this->factureRepo->findAll()[round(rand(0, count($this->factureRepo->findAll()) - 1))];

        for ($i = 1; $i < 100; $i++) {

            $allEtudes = $this->etudeRepo->findAll();
            $etudeCount = count($allEtudes);
            $etude = $allEtudes[round(rand(0, $etudeCount - 1))];

            $facture = $this->factureRepo->findAll()[$i - 1];

            $manager->persist((new Avoir())
                    ->setFacture($facture)
                    ->setEtude($etude)
                    ->setNumero($fake->genereNumAvoir($facture->getNumero()))
                    ->setMontantHT($facture->getMontantHT())
                    ->setMontantTTC($facture->getMontantTTC())
                    ->setMontantResiduel($facture->getMontantHT())
                    ->setExportSage(round(rand(0, 1)))
                    ->setCreatedAt(new DateTimeImmutable())
                    ->setType($type[round(rand(0, count($type) - 1))])
                    ->setEtat(0)

            );
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [FacturesFixtures::class];
    }
}
