<?php

namespace App\DataFixtures;

use App\Entity\Prospect;
use App\Entity\SuiviStatutProspect;
use App\Repository\ActiviteRepository;
use App\Repository\PlateformeRepository;
use App\Repository\StatutProspectRepository;
use App\Repository\UserRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ProspectFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(
        private readonly ActiviteRepository $activiteRepository,
        private readonly PlateformeRepository $plateformeRepository,
        private readonly StatutProspectRepository $statutProspectRepository,
        private readonly UserRepository $userRepository,
    )
    {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = new fakeDatas();
        for ($i = 0; $i < 3000; $i++) {
            $activite = $this->activiteRepository->find(round(rand(1,17)));
            $plateforme = $this->plateformeRepository->find(round(rand(1,4)));
            $statut = $this->statutProspectRepository->find(round(rand(1,7)));
            $user = $this->userRepository->find(round(rand(1,11)));

            $prospect = new Prospect();
            $prospect->setSociete($faker->getSocietes()[round(rand(0, count($faker->getSocietes()) - 1))])
                ->setNomDirigeant($faker->getNoms()[round(rand(0, count($faker->getNoms()) - 1))])
                ->setPrenomDirigeant($faker->getPrenoms()[round(rand(0, count($faker->getPrenoms()) - 1))])
                ->setAdresse($faker->getAdresses()[round(rand(0, count($faker->getAdresses()) - 1))])
                ->setCp($faker->getCodesPostaux()[round(rand(0, count($faker->getCodesPostaux()) - 1))])
                ->setVille($faker->getVilles()[round(rand(0, count($faker->getVilles()) - 1))])
                ->setSiren($faker->getSiren()[round(rand(0, count($faker->getSiren()) - 1))])
                ->setTelephone($faker->getNumerosTelephone()[round(rand(0, count($faker->getNumerosTelephone()) - 1))])
                ->setEmail($faker->getNoms()[round(rand(0, count($faker->getNoms()) - 1))].'.'.$faker->getNoms()[round(rand(0, count($faker->getNoms()) - 1))].'-'.$i.'@prospect.fr')
                ->setInformationsComplementaires($faker->getSlogans()[round(rand(0, count($faker->getSlogans()) - 1))])
                ->setCreatedAt(new \DateTimeImmutable())
                ->setDeletedAt(null)
                ->setActivite($activite)
                ->setPlateforme($plateforme)
                ->setStatut($statut);
            $manager->persist($prospect);
            $manager->persist(
                (new SuiviStatutProspect())
                    ->setProspect($prospect)
                    ->setStatutProspect($statut)
                    ->setUser($user)
                    ->setCreatedAt(new \DateTimeImmutable())
            );
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [ActiviteFixtures::class, PlateformeFixtures::class, StatutProspectFixtures::class];
    }
}
