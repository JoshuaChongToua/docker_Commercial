<?php

namespace App\DataFixtures;


use App\Entity\PieceJointe;
use Doctrine\Persistence\ObjectManager;
use App\Repository\MessageRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class PieceJointeFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private MessageRepository $messageRepo)
    {
    }

    /**
     * Charge des données en persistant plusieurs instances de la classe PieceJointe
     * avec des attributs prédéfinis, puis enregistre dans la base de données.
     *
     * @param ObjectManager $manager Gestionnaire d'entités utilisé pour persister les données.
     */
    public function load(ObjectManager $manager):void
    {
        for ($i = 0; $i < 20; $i++) {

            $manager->persist((new PieceJointe())
                    ->setFichier('front\src\assets\logo\logo-nota-risques-urba.png')
                    ->setNom('logo-nota-risques-urba')
                    ->setMessage($this->messageRepo->findAll()[round(rand(0, 10))])
            );
            $manager->flush();
        }
    }
    public function getDependencies(): array
    {
        return [ConversationFixtures::class];
    }
}
