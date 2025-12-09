<?php

namespace App\DataFixtures;

use App\Entity\Urbanisme;
use App\Repository\EtudeRepository;
use App\Repository\FactureRepository;
use App\Repository\PackUrbaRepository;
use App\Repository\UserRepository;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;


class UrbanismeFixtures extends Fixture implements DependentFixtureInterface, FixtureGroupInterface
{

    public function __construct(private UserPasswordHasherInterface $hasher, private UserRepository $userRepo, private FactureRepository $factureRepo, private PackUrbaRepository $puRepo, private EtudeRepository $etudeRepo)
    {
        $this->hasher = $hasher;
    }

    /**
     * Charge des données fictives dans la base de données pour l'entité Urbanisme.
     *
     * Cette méthode utilise des données générées aléatoirement pour créer
     * des objets Urbanisme et les associer à des utilisateurs, des études,
     * des factures et d'autres entités. Chaque objet est configuré, persisté,
     * puis enregistré dans la base de données SQLite.
     *
     * @param ObjectManager $manager Le gestionnaire d'entités utilisé pour persister les objets.
     */
    public function load(ObjectManager $manager): void
    {

        $fake = new fakeDonnees();

        $etude = $this->etudeRepo->findAll()[0];

//        $allEtudes = $this->etudeRepo->findAll();
//        $etudeCount = count($allEtudes);

        for ($i = 0; $i < 50; $i++) {
            // Créer l'objet Urbanisme une fois par itération
            $urbanisme = new Urbanisme();
            $user = $etude->getUsers()[intval(round(rand(0, 3)))];
            $facture = $etude->getFactures()[intval(round(rand(0,count($etude->getFactures()))))];
            $packUrba = $this->puRepo->findAll()[intval(round(rand(0, 5)))];

            $urbanisme->setUser($user)
                ->setEtude($etude)
                ->setFacture($facture)
                ->setEtat(round(rand(1, 4)))
                ->setCle($fake->genereCle())
                ->setCreatedAt(new DateTimeImmutable())
                ->setCp($fake->getCodesPostaux()[round(rand(0, 19))])
                ->setVille($fake->getVilles()[round(rand(0, 19))])
                ->setAdresse($fake->getAdresses()[round(rand(0, 19))])
                ->setAcquereur($fake->getNoms()[round(rand(0, 19))])
                ->setVendeur($fake->getNoms()[round(rand(0, 19))])

                ->setGeneratedAt(new DateTimeImmutable())
                ->setReferenceDossier('ref' . (string)$i);


            $urbanisme->setType(round(rand(1, 8)));

            if ($i % 7 != 0) {
                $urbanisme->setPackUrba($packUrba)
                    ->setReferenceDossier('ref');
            }



            $manager->persist($urbanisme); // Cloner l'objet avant de le persister pour chaque type
        }

        // }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class, EtudeFixtures::class, FacturesFixtures::class, PackUrbaFixtures::class];
    }

    public static function getGroups(): array
    {
        return ['group1', 'group2'];
    }
}
