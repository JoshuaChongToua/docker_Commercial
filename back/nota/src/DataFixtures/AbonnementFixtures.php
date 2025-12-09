<?php

namespace App\DataFixtures;

use App\Entity\Abonnement;
use App\Repository\EtudeRepository;
use App\Repository\StatutPaiementRepository;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use phpDocumentor\Reflection\Types\This;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;


class AbonnementFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private UserPasswordHasherInterface $hasher, private EtudeRepository $etudeRepo, private StatutPaiementRepository $statutPaiementRepo)
    {
        $this->hasher = $hasher;
    }

    /**
     * Charge des données initiales dans la base de données SQL en créant des abonnements fictifs.
     *
     * Cette méthode utilise Faker pour générer des données aléatoires et associe
     * les abonnements créés aux études existantes récupérées depuis le dépôt `etudeRepo`.
     *
     * - Définit la durée d'engagement aléatoire
     * - Génère des crédits et dates aléatoires
     * - Attribue des propriétés telles que le statut de contrat, état, SEPA, et dépassement.
     *
     * Après la génération des objets Abonnement, ceux-ci sont persistés via l'EntityManager.
     *
     * @param ObjectManager $manager Instance utilisée pour persister les données dans la base.
     */
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $etudes = $this->etudeRepo->findAll();

        foreach ($etudes as $k => $etude) {
            $abonnement = new Abonnement();
            $statutPaiement = $this->statutPaiementRepo->findAll()[$k];

            $abonnement->setContratSigne(0);
            $abonnement->setEtat(0);
            $abonnement->setDureeEngagement(rand(1, 46));
            $abonnement->setNbCredits(rand(5, 500));
            $abonnement->setPrixHt($abonnement->getNbCredits() * $faker->randomFloat(2, 0.5, 5.45));
            $abonnement->setCreatedAt(new DateTimeImmutable());
            $abonnement->setDateDebut(\DateTimeImmutable::createFromMutable($faker->dateTimeInInterval('now', '+1 year')));
            $abonnement->setDateProchaineFacture(($abonnement->getDateDebut())->modify("+1 month"));
            $abonnement->setDateCloture($abonnement->getDateDebut()->modify("+" . $abonnement->getDureeEngagement() . "month"));
            $abonnement->setSepa(rand(0, 2));
            $abonnement->setEtude($etude);
            $abonnement->setStatutPaiement($statutPaiement);

            $manager->persist($abonnement);
        }


        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [EtudeFixtures::class, StatutPaiementFixtures::class];
    }
}
