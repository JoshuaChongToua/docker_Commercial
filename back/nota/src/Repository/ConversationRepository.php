<?php

namespace App\Repository;

use App\Entity\User;
use App\Entity\Etude;
use App\Entity\Conversation;
use Doctrine\DBAL\Types\Types;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @extends ServiceEntityRepository<Conversation>
 *
 * @method Conversation|null find($id, $lockMode = null, $lockVersion = null)
 * @method Conversation|null findOneBy(array $criteria, array $orderBy = null)
 * @method Conversation[]    findAll()
 * @method Conversation[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ConversationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Conversation::class);
    }

    /**
     * Récupère les conversations associées à une étude spécifique.
     *
     * @param mixed $value Identifiant de l'étude pour laquelle récupérer les conversations.
     *
     * @return array Les conversations triées par date de mise à jour décroissante.
     */
    public function getConversationParEtude($value): array
    {

        return $this->createQueryBuilder('c')
            ->leftJoin('c.user', 'u') // 'user' doit être une relation définie dans Conversation
            ->leftJoin('u.etude', 'e') // 'etude' doit être une relation définie dans User
            ->andWhere('e.id = :val')
            ->setParameter('val', $value)
            ->orderBy('c.updated_at', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getAllConversationsSinceOneWeek(){
        $oneWeekAgo = (new \DateTime('-7 days'))->setTime(0, 0, 0);
        return $this->createQueryBuilder('c')
            ->where('c.updated_at >= :oneWeekAgo')
            ->setParameter('oneWeekAgo', $oneWeekAgo)
            ->orderBy('c.updated_at', 'DESC')
            ->getQuery()
            ->getResult();
    }

    //    public function findOneBySomeField($value): ?Conversation
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
      public function findMessagesSemaineGlisante(): ?array
    {
        $debut = (new \DateTime('-7 days'))->setTime(0, 0, 0);
        $aujourdHui = (new \DateTime('now'));

        return $this->createQueryBuilder('c')
            // ->andwhere('m.target LIKE :entity ')
            ->andwhere('c.created_at >= :debut')
            ->andwhere('c.created_at <= :aujourdHui')
            ->andwhere('c.luByCommercial != 1')
            ->setParameter('debut', $debut, Types::DATETIME_MUTABLE)
            ->setParameter('aujourdHui', $aujourdHui, Types::DATETIME_MUTABLE)
            // ->setParameter('entity', 'App\Entity\Message::%')
            ->getQuery()
            ->getResult();
    }
}
