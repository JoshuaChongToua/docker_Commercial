<?php

namespace App\DataFixtures;

use App\Entity\Facture;
use App\Repository\AbonnementRepository;
use App\Repository\EtudeRepository;
use App\Repository\PrestationRepository;
use App\Repository\StatutPaiementRepository;
use App\Repository\UserRepository;
use DateTimeImmutable;
use DateTimeZone;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;


class FacturesFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private readonly AbonnementRepository $aboRepo, private readonly PrestationRepository $prestationRepo, private StatutPaiementRepository $statutPaiementRepo, private EtudeRepository $etudeRepo)
    {
    }

    /**
     * Charge des données factices dans la base de données.
     *
     * Cette méthode génère des instances de la classe Facture associées à des abonnements existants
     * et les persiste à l'aide de l'ObjectManager. Les données générées incluent des informations
     * telles que le numéro de facture, le moyen de paiement, le montant HT et TTC, les prestataires,
     * et d'autres données pertinentes pour simuler un environnement réaliste.
     *
     * @param ObjectManager $manager L'interface pour manipuler les entités et synchroniser leur état avec la base de données.
     */
    public function load(ObjectManager $manager): void
    {
        $manager->clear();

        $fake = new fakeDonnees();
        $faker = Factory::create('fr_FR');
        $prestation = $this->prestationRepo->findAll();
        $abonnements = $this->aboRepo->findAll();
        $statutP = $this->statutPaiementRepo->findAll();
        $typesFacture = ['ABONNEMENT', 'ABONNEMENTSP', 'PACK', 'PACKSP', 'URBANISME', 'PACK-URBANISME'];


        for ($i = 0; $i < 150; $i++) {

            $presta = $faker->randomElement($prestation);

            $manager->persist((new Facture())
            ->setEtude($this->etudeRepo->findAll()[round(rand(0, count($this->etudeRepo->findAll()) - 1))])
            ->setNumero($fake->genereNumFacture())
            ->setMoyenPaiement($fake->getMoyenPaiement()[round(rand(0, count($fake->getMoyenPaiement()) - 1))])
            ->setPaye(round(rand(0, 1)))
            ->setPrestation($presta)
            ->setMontantHT($presta->getPrixHT())
            ->setMontantTTC(($presta->getPrixHT()) * 1.2)
            ->setExportSage(round(rand(0, 1)))
            ->setCreatedAt($fake->generateRandomDate())
            ->setAbonnement($this->etudeRepo->findAll()[round(rand(0, count($this->etudeRepo->findAll()) - 1))]->getAbonnements()[0])
            ->setType($fake->getTypeFact()[round(rand(0, count($fake->getTypeFact()) - 1))])
            ->setEtat(0)
            ->setStatutPaiement($faker->randomElement($statutP))
            ->setDateEcheance($fake->generateRandomDate())
            );
        }

//        foreach ($abonnements as $abonnement) {
//
//            $facture = new Facture();
//            $facture->setAbonnement($abonnement);
//            $facture->setNumero($fake->genereNumFacture());
//            $facture->setMoyenPaiement(rand(0, 1) == 1 ? "CB" : 'PRELEVEMENT');
//            $facture->setPaye(1);
//            $facture->setMontantHT($faker->randomFloat(2, 5, 500));
//            $facture->setMontantTTC($faker->randomFloat(2, 6, 1000));
//            $facture->setExportSage(1);
//            $facture->setCreatedAt($abonnement->getCreatedAt());
//            $facture->setType($faker->randomElement($typesFacture));
//            $facture->setEtude($abonnement->getEtude());
//            $facture->setStatutPaiement($faker->randomElement($statutP));
//            $facture->setEtat(0);
//            $facture->setPrestation($faker->randomElement($prestation));
//            $facture->setDateEcheance($facture->getCreatedAt());
//            if ($facture->getType() == 'URBANISME') {
//                $facture->setDateEcheance($facture->getCreatedAt()->modify('+2 months'));
//            }
//
//
//            $manager->persist($facture);
//        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class, AbonnementFixtures::class, PrestationFixtures::class];
    }
}
