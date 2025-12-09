<?php

namespace App\DataFixtures;

use App\Entity\Activite;
use App\Repository\PlateformeRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ActiviteFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private readonly PlateformeRepository $plateformeRepository)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $activites = [
            [
                'id' => 1,
                'nom' => 'Notaire',
                'plateforme_id' => 1,
                'slug' => 'notaire',
            ],
            [
                'id' => 2,
                'nom' => 'Diagnostiqueur immobilier',
                'plateforme_id' => 2,
                'slug' => 'diagnostiqueur_immobilier_nr',
            ],
            [
                'id' => 3,
                'nom' => 'Diagnostiqueur immobilier',
                'plateforme_id' => 3,
                'slug' => 'diagnostiqueur_immobilier_ep',
            ],
            [
                'id' => 4,
                'nom' => 'Agence immobilière',
                'plateforme_id' => 3,
                'slug' => 'agence_immobiliere',
            ],
            [
                'id' => 5,
                'nom' => 'Assurances',
                'plateforme_id' => 3,
                'slug' => 'assurances',
            ],
            [
                'id' => 6,
                'nom' => 'Avocat',
                'plateforme_id' => 3,
                'slug' => 'avocat',
            ],
            [
                'id' => 7,
                'nom' => 'Promoteur',
                'plateforme_id' => 3,
                'slug' => 'promoteur',
            ],
            [
                'id' => 8,
                'nom' => 'Géomètre',
                'plateforme_id' => 3,
                'slug' => 'geometre',
            ],
            [
                'id' => 9,
                'nom' => 'Architecte',
                'plateforme_id' => 3,
                'slug' => 'architecte',
            ],
            [
                'id' => 10,
                'nom' => 'Bailleur social',
                'plateforme_id' => 3,
                'slug' => 'bailleur_social',
            ],
            [
                'id' => 11,
                'nom' => 'Ecole de formation',
                'plateforme_id' => 3,
                'slug' => 'ecole_de_formation',
            ],
            [
                'id' => 12,
                'nom' => 'Agent immobilier indépendant',
                'plateforme_id' => 3,
                'slug' => 'agent_immobilier_independant',
            ],
            [
                'id' => 13,
                'nom' => 'Bailleur privé',
                'plateforme_id' => 3,
                'slug' => 'bailleur_prive',
            ],
            [
                'id' => 14,
                'nom' => 'Expert immobilier',
                'plateforme_id' => 3,
                'slug' => 'expert_immobilier',
            ],
            [
                'id' => 15,
                'nom' => 'Marchand de biens',
                'plateforme_id' => 3,
                'slug' => 'marchand_de_biens',
            ],
            [
                'id' => 16,
                'nom' => 'SAFER',
                'plateforme_id' => 3,
                'slug' => 'safer',
            ],
        ];

        foreach ($activites as $activite) {
            $plateforme = $this->plateformeRepository->find($activite['plateforme_id']);
            $activiteEntity = new Activite();
            $activiteEntity->setNom($activite['nom'])
                ->setPlateforme($plateforme)
                ->setSlug($activite['slug']);
            $manager->persist($activiteEntity);
        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [PlateformeFixtures::class];
    }
}
