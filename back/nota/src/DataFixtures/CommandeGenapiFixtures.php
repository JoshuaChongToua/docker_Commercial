<?php

namespace App\DataFixtures;


use DateTimeImmutable;
use App\Entity\CommandeGenapi;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use App\Repository\ErpRepository;
use App\Repository\UrbanismeRepository;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class CommandeGenapiFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private UrbanismeRepository $urbaRepo, private ErpRepository $erpRepo, private fakeDonnees $fakeDonnees)
    {
        $this->urbaRepo = $urbaRepo;
        $this->erpRepo = $erpRepo;
        $this->fakeDonnees = $fakeDonnees;
    }

    /**
     * Charge les données initiales dans la base de données via l'ObjectManager.
     *
     * La méthode génère 10 instances de CommandeGenapi en sélectionnant de manière
     * aléatoire des objets Urbanisme depuis le dépôt associé, en s'assurant qu'aucun
     * objet Urbanisme ne soit utilisé plus d'une fois.
     * Chaque instance est persistée avec des données aléatoires pour les champs dossier,
     * createdAt, et sentAt.
     *
     * @param ObjectManager $manager Le gestionnaire d'objets Doctrine utilisé pour
     *                                la persistance des données.
     */
    public function load(ObjectManager $manager): void
    {

        $urba = $this->urbaRepo->findAll();
        $urbaUsed = [];


        for ($i = 0; $i < 10; $i++) {
            $randomIndex = round(rand(0, count($urba) - 1));
            $selectedUrba = $urba[$randomIndex];
          

            if (!in_array($selectedUrba, $urbaUsed)) {
                $urbaUsed[]=$selectedUrba;

                $manager->persist((new CommandeGenapi())
                        ->setDossier(round(rand(10000000, 29999999)))
                        ->setCreatedAt((new DateTimeImmutable())->modify("-1 month"))
                        ->setSentAt((new DateTimeImmutable())->modify("+1 month"))
                        ->setUrbanisme($selectedUrba)
                        ->setNomDossier("nom_dossier")
                );
                $manager->flush();
            }
          
        }
    }
    public function getDependencies(): array
    {
        return [UrbanismeFixtures::class, ErpFixtures::class];
    }
}
