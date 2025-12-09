<?php

namespace App\DataFixtures;

use App\Entity\SuiviCredit;
use App\Entity\Etude;
use App\Entity\Erp;
use App\Entity\TypeCredit;
use App\Repository\ErpRepository;
use App\Repository\EtudeRepository;
use App\Repository\TypeCreditRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use DateTimeImmutable;
use Faker\Factory;

class SuiviCreditFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private readonly EtudeRepository $etudeRepo, private readonly TypeCreditRepository $typeCreditRepo, private ErpRepository $erpRepo)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $manager->clear();
        $faker = Factory::create('fr_FR');
        $data = [
            'dateDebutAbo' => '20255-02-01',
            'dateClotureAbo' => '2025-02-28'
        ];

//        $cases = [1, 2, 3];
//        $case = $cases[array_rand($cases)];
//        switch ($case) {
//            case 1:
//                $dateDebut = DateTimeImmutable::createFromMutable($faker->dateTimeBetween($data['dateDebutAbo'],$data['dateClotureAbo']));
//                break;
//            case 3:
//                $dateDebut = new DateTime($data['dateClotureAbo']);
//                $dateDebut = $dateDebut->modify('first day of this month');
//                $dateDebut->setTime(0, 0, 1);
//                $dateFin = new DateTime($data['dateClotureAbo']);
//                break;
//            default:
//                $dateDebut = new DateTime('first day of last month');
//                $dateDebut->setTime(0, 0, 0);
//                $dateFin = new DateTime('last day of last month');
//                $dateFin->setTime(23, 59, 59);
//                break;
//        }

        $etudes = $this->etudeRepo->findAll();
        $erps = $this->erpRepo->findAll();
        $typeCredit = $this->typeCreditRepo->findAll();
        foreach ($erps as $erp) {
            $suiviCredit = new SuiviCredit();
            $suiviCredit->setTypeCredit($faker->randomElement($typeCredit));
            $suiviCredit->setNbCredit(rand(1, 2));
            $suiviCredit->setLibelle('Conso crédit');
            $suiviCredit->setCreatedAt(DateTimeImmutable::createFromMutable($faker->dateTimeBetween($data['dateDebutAbo'], $data['dateClotureAbo'])));
            $suiviCredit->setEtude($faker->randomElement($etudes));
            $suiviCredit->setErp($erp);
            $manager->persist($suiviCredit);
        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [EtudeFixtures::class, TypeCreditFixtures::class, ErpFixtures::class];
    }
}

