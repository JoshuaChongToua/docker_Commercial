<?php

namespace App\DataFixtures;

use DateTimeImmutable;
use App\Entity\ParametresCompte;
use App\Repository\UserRepository;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class ParametresCompteFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private UserRepository $userRepo) {}

    public function load(ObjectManager $manager):void
    {

        $fake = new fakeDonnees();


        // $manager->persist((new ParametresCompte())
        //         ->setCompteValide(round(rand(0,1)))
        //         ->setCompteBloque(round(rand(0,1)))
        //         ->setAccordReceptionMail(round(rand(0,1)))
        //         ->setAccordReceptionNews(round(rand(0,1)))
        //         ->setDerniereConnexion((new DateTimeImmutable())->modify("-1 day"))
        //         ->setDerniereConnexionIp( $fake->getIp()[1])
        //         ->setIpCompte( $fake->getIp()[0])
        //         ->setLogoCompte("C:\Users\user\Documents\dev\\notaRisquesRefonte\\front\src\assets\logo\logo-nota-risques-urba.png")
        //         ->setAfficheLogo(round(rand(0,1)))
        //         ->setSloganCompte( $fake->getIp()[1])
        //         ->setCompteParrain($this->userRepo->findAll()[round(rand(0, count($this->userRepo->findAll()) - 1))]->getId())
        //         ->setAcceptationCgu(round(rand(0,1)))
        //         ->setAvertirGrandCompte(round(rand(0,1)))
        //         ->setUserId($this->userRepo->findAll()[0])
        //         ->setCommentConnaitreNru('Au congres des Notaires')
        //  );
        //  $manager->flush();
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class];
    }
}
