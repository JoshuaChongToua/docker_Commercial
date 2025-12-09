<?php

namespace App\DataFixtures;

use App\Entity\Message;
use App\Repository\ConversationRepository;
use App\Repository\UserRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;


class MessageFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private UserRepository $userRepo, private ConversationRepository $conversationRepo)
    {
    }

    /**
     * Charge des données dans la base de données SQLite.
     *
     * - Récupère l'ensemble des conversations existantes.
     * - Génère des messages fictifs pour chaque conversation existante.
     * - Sélectionne un nombre aléatoire de conversations pour lesquelles ajouter des messages supplémentaires
     *   si le nombre total de messages est inférieur à 70.
     * - Persiste les messages dans la base de données en utilisant `ObjectManager`.
     *
     * @param ObjectManager $manager Instance permettant de gérer les entités et leur persistance.
     */
    public function load(ObjectManager $manager): void
    {
        // Récupérer toutes les conversations
        $conversations = $this->conversationRepo->findAll();
        $fake = new fakeDonnees();

        // Assigner au moins un message par conversation
        foreach ($conversations as $conversation) {
            $contenuRandom = $fake->getMessages()[round(rand(0, count($fake->getMessages()) - 1))];
            $message = (new Message())
                ->setConversation($conversation)
                ->setContenu($contenuRandom)
                ->setCreatedAt($fake->generateRandomDateTimeImmutable('01-01-2024'))
                ->setAuteur(rand(0, 1));

            $manager->persist($message);
        }


        $nbMessagesRestants = max(0, 70 - count($conversations));

        for ($i = 0; $i < $nbMessagesRestants; $i++) {
            $randomConversation = $conversations[round(rand(0, count($this->conversationRepo->findAll()) - 1))];
            $contenuRandom = $fake->getMessages()[round(rand(0, count($fake->getMessages()) - 1))];

            $message = (new Message())
                ->setConversation($randomConversation)
                ->setContenu($contenuRandom)
                ->setCreatedAt($fake->generateRandomDateTimeImmutable('01-01-2024'))
                ->setAuteur(rand(0, 1));

            $manager->persist($message);
        }


        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class, ConversationFixtures::class,];
    }
}
