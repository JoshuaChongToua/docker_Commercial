<?php

namespace App\DataFixtures;

use App\Entity\PiecesUrbanisme;
use App\Repository\PrestationRepository;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;


class PiecesUrbanismeFixtures extends Fixture implements DependentFixtureInterface

{

    public function __construct(private PrestationRepository $prestationRepo)
    {
    }

    /**
     * Charge des données fictives dans la base de données pour les pièces d'urbanisme.
     *
     * @param ObjectManager $manager Gestionnaire d'entités utilisé pour persister les données.
     */
    public function load(ObjectManager $manager):void
    {
        $piecesUrbanisme = [
            [
                "libelle" => "Certificat d'urbanisme d'information",
                "acronyme" => "cua",
                "slug" => "certificat_urbanisme_information",
                "PUHT" => 19.90,
                'prestation_id' => 10,
            ],
            [
                "libelle" => "Certificat d'urbanisme opérationnel",
                "acronyme" => "cub",
                "slug" => "certificat_urbanisme_operationnel",
                "PUHT" => 19.90,
                'prestation_id' => 11,
            ],
            [
                "libelle" => "Note de renseignement d'urbanisme",
                "acronyme" => "nru",
                "slug" => "note_renseignement_urbanisme",
                "PUHT" => 45,
                'prestation_id' => 12,
            ],
            [
                "libelle" => "Droit de préemption chrono",
                "acronyme" => "dpc",
                "slug" => "droit_preemption_chrono",
                "PUHT" => 19.90,
                'prestation_id' => 13,
            ],
            [
                "libelle" => "Certificat d'alignement",
                "acronyme" => "ca",
                "slug" => "certificat_alignement",
                "PUHT" => 19.90,
                'prestation_id' => 14,
            ],
            [
                "libelle" => "Certificat de carrières",
                "acronyme" => "cc",
                "slug" => "certificat_carriere",
                "PUHT" => 19.90,
                'prestation_id' => 15,
            ],
            [
                "libelle" => "Certificat de numérotage",
                "acronyme" => "cn",
                "slug" => "certificat_numerotage",
                "PUHT" => 19.90,
                'prestation_id' => 16,
            ],
            [
                "libelle" => "Certificat d'hygiène, non-péril et insalubrité",
                "acronyme" => "chnps",
                "slug" => "certificat_hygiene_non_peril_salubrite",
                "PUHT" => 19.90,
                'prestation_id' => 17,
            ],
            [
                "libelle" => "Pack urbanisme",
                "acronyme" => "pack-urba",
                "slug" => "pack_urbanisme",
                "PUHT" => 92.00,
                'prestation_id' => 18,
            ],
        ];

        foreach ($piecesUrbanisme as $piece) {

            $prestation = $this->prestationRepo->findOneBy(["libelle"=> $piece['libelle']]);

            $manager->persist((new PiecesUrbanisme())
                ->setLibelle($piece["libelle"])
                ->setAcronyme($piece["acronyme"])
                ->setSlug($piece["slug"])
                ->setPUHT($piece["PUHT"])
                ->setPrestation($prestation));
        }

        $manager->flush();
    }
    public function getDependencies(): array
    {
        return [PrestationFixtures::class];
    }
}
