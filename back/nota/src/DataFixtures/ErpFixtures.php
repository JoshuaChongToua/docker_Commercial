<?php

namespace App\DataFixtures;

use App\Entity\Erp;
use App\Repository\EtudeRepository;
use App\Repository\UserRepository;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;


class ErpFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private UserPasswordHasherInterface $hasher, private UserRepository $userRepo, private EtudeRepository $etudeRepo)
    {
        $this->hasher = $hasher;
    }

    /**
     * Charge des données factices dans la base de données SQLite pour tester l'application.
     * Cette méthode crée et persiste des objets de type `Erp` en utilisant des informations générées aléatoirement.
     *
     * Processus :
     * - Les 1000 objets `Erp` sont divisés en quatre séries distinctes, chaque série ayant des utilisateurs et étendues d'études différentes.
     * - Des informations comme le type, l'état, le nom, l'adresse, le code postal, et d'autres sont générées aléatoirement pour chaque objet.
     * - Les dates de création (`createdAt`) et de génération (`generatedAt`) sont automatiquement assignées à chaque objet.
     *
     * @param ObjectManager $manager Gestionnaire d'entités permettant de persister les données générées.
     */
    public function load(ObjectManager $manager): void
    {
        for ($i = 1; $i <1000; $i++) {
            $fake = new fakeDonnees();
            $faker = Factory::create('fr_FR');

           $randomDate= DateTimeImmutable::createFromMutable($faker->dateTimeBetween('2025-01-01','2025-02-28'));

            $manager->persist((new Erp())
                ->setUser($faker->randomElement($this->userRepo->findAll()))
                ->setEtude($this->etudeRepo->findAll()[round(rand(0,2))])
                ->setType(round(rand(1, 2)))
                ->setEtat(round(rand(1, 4)))
                ->setCle($fake->genereCle())
                ->setReferenceDossier($fake->genereRefDossier())
                ->setNom($fake->getNoms()[round(rand(0, count($fake->getNoms()) - 1))])
                ->setBeneficiaire($fake->getPrenoms()[round(rand(0, count($fake->getPrenoms()) - 1))])
                ->setAdresse($fake->getAdresses()[round(rand(0, count($fake->getAdresses()) - 1))])
                ->setCp($fake->getCodesPostaux()[round(rand(0, count($fake->getCodesPostaux()) - 1))])
                ->setVille($fake->getVilles()[round(rand(0, count($fake->getVilles()) - 1))])
                ->setCodeInsee($fake->getCodesPostaux()[round(rand(0, count($fake->getCodesPostaux()) - 1))])
                ->setCommentaire($fake->getCommentaires()[round(rand(0, count($fake->getCommentaires()) - 1))])
                ->setCreatedAt($randomDate)
                ->setGeneratedAt(new DateTimeImmutable()));


        $manager->flush();
         }
    }
    public function getDependencies(): array
    {
        return [UserFixtures::class];
    }
}
