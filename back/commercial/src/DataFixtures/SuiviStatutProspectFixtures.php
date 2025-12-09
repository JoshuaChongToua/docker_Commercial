<?php

namespace App\DataFixtures;

use App\Entity\SuiviStatutProspect;
use App\Repository\ProspectRepository;
use App\Repository\StatutProspectRepository;
use App\Repository\UserRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class SuiviStatutProspectFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private ProspectRepository $prospectRepository, private StatutProspectRepository $statutProspectRepository, private UserRepository $userRepository)
    {
    }

    public function load(ObjectManager $manager): void
    {
//        $prospects = $this->prospectRepository->findAll();
//
//        foreach ($prospects as $prospect) {
//            $suiviStatutProspect = new SuiviStatutProspect();
//            $suiviStatutProspect->setProspect($prospect)
//                ->setStatutProspect($this->statutProspectRepository->findOneBy(['id' => round(rand(1, 7))]))
//                ->setUser($this->userRepository->findOneBy(['id' => round(rand(1, 12))]))
//                ->setCreatedAt(new \DateTimeImmutable());
//            $manager->persist($suiviStatutProspect);
//        }
//        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [ProspectFixtures::class, StatutProspectFixtures::class, CommerciauxFixtures::class];
    }
}
