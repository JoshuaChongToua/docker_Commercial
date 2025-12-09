<?php

namespace App\DataFixtures;

use App\Entity\Credit;
use App\Entity\Etude;
use App\Entity\ParametresCompte;
use App\Entity\SuiviCredit;
use App\Entity\TypeCredit;
use App\Entity\User;
use App\Repository\EtudeRepository;
use App\Repository\FormeJuridiqueRepository;
use App\Repository\TypeCreditRepository;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class EtudeFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private UserPasswordHasherInterface $hasher, private EtudeRepository $etudeRepo, private typeCreditRepository $typeCreditRepo, private FormeJuridiqueRepository $formeJuridiqueRepo)
    {
        $this->hasher = $hasher;
    }

    /**
     * Charge un ensemble de données fictives pour les entités Etude et Credit dans la base de données.
     *
     * @param ObjectManager $manager Le gestionnaire d'objets pour persister les entités.
     */
    public function load(ObjectManager $manager): void
    {
        $faker = new fakeDonnees();
        $fakerSymfo = Factory::create('fr_FR');
        $aujourdhui = new DateTimeImmutable();
        for ($i = 0; $i <= count($faker->getSocietes()); $i++) {
            $etude = new Etude();
            $etude->setSociete($faker->getSocietes()[round(rand(0, count($faker->getSocietes()) - 1))])
                ->setFormeJuridique($this->formeJuridiqueRepo->findAll()[round(rand(0 , count($this->formeJuridiqueRepo->findAll()) - 1 ))])
                ->setSiren($faker->getSiren()[round(rand(0, count($faker->getSiren()) - 1))])
                ->setTelephone($faker->getNumerosTelephone()[round(rand(0, count($faker->getNumerosTelephone()) - 1))])
                ->setFacturationDifferente([0, 1][round(rand(0, 1))])
                ->setAdresse($faker->getAdresses()[round(rand(0, count($faker->getAdresses()) - 1))])
                ->setVille($faker->getVilles()[round(rand(0, count($faker->getVilles()) - 1))])
                ->setCp($faker->getCodesPostaux()[round(rand(0, count($faker->getCodesPostaux()) - 1))])
                ->setCrpcen($i.$i.$i.$i.$i)
                ->setCreatedAt($faker->generateRandomDateTimeImmutable('13-03-2025'))
                ->setPeriodeGratuiteUrba(false);
            ;
            $etude->setAdresseFacturation($etude->getAdresse());
            $etude->setVilleFacturation($etude->getVille());
            $etude->setCpFacturation($etude->getCp());

            if ($etude->isFacturationDifferente()) {
                $etude->setAdresseFacturation($fakerSymfo->streetAddress());
                $etude->setVilleFacturation($fakerSymfo->city());
                $etude->setCpFacturation($fakerSymfo->postcode());
            }


            $manager->persist($etude);

            if($etude->getCreatedAt()->modify('+7 days') > $aujourdhui) {
                $credit = (new Credit())
                    ->setEtude($etude)
                    ->setSolde(40)
                    ->setSoldeDernierAchat(40)
                    ->setOffert(0)
                    ->setGroupeEtude(null);

                $suiviCredit = (new SuiviCredit())
                    ->setEtude($etude)
                    ->setTypeCredit($this->typeCreditRepo->findOneBy(['libelle' => 'periode_essai']))
                    ->setCreatedAt($etude->getCreatedAt())
                    ->setNbCredit(40)
                    ->setErp(null);
                $manager->persist($suiviCredit);

                $etude->setCredit($credit)
                    ->setPeriodeGratuiteErp(true)
                    ->setDateFinPeriodeGratuiteErp($etude->getCreatedAt()->modify('+7 days'))
                    ->setPeriodeGratuiteUrba(false)
                    ->setDateFinPeriodeGratuiteUrba($etude->getCreatedAt());


            }else{
                $etude->setPeriodeGratuiteErp(false)
                ->setPeriodeGratuiteUrba(false);

                $soldeAuDernierAchatFicitif = round(rand(0, 1000));
                $soldeFictif = $soldeAuDernierAchatFicitif - round(rand(0, 1000));
                if ($soldeFictif < 0) {
                    $soldeFictif = 0;
                }

                $credit = new Credit();
                $credit->setEtude($etude)->setSolde($soldeFictif)->setSoldeDernierAchat($soldeAuDernierAchatFicitif)->setOffert(round(rand(0, 1)));
                $manager->persist($credit);
            }
        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [TypeCreditFixtures::class, FormeJuridiqueFixtures::class];
    }
}
