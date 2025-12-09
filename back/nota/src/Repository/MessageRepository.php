<?php

namespace App\Repository;

use App\Entity\Message;
use Doctrine\DBAL\Types\Types;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @extends ServiceEntityRepository<Message>
 *
 * @method Message|null find($id, $lockMode = null, $lockVersion = null)
 * @method Message|null findOneBy(array $criteria, array $orderBy = null)
 * @method Message[]    findAll()
 * @method Message[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class MessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Message::class);
    }

    //    /**
    //     * @return Message[] Returns an array of Message objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('m.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Message
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }


    public function findMessagesSemaineGlisante(): ?array
    {
        $debut = (new \DateTime('-7 days'))->setTime(0, 0, 0);
        $aujourdHui = (new \DateTime('now'));

        return $this->createQueryBuilder('m')
            // ->andwhere('m.target LIKE :entity ')
            ->andwhere('m.created_at >= :debut')
            ->andwhere('m.created_at <= :aujourdHui')
            ->setParameter('debut', $debut, Types::DATETIME_MUTABLE)
            ->setParameter('aujourdHui', $aujourdHui, Types::DATETIME_MUTABLE)
            // ->setParameter('entity', 'App\Entity\Message::%')
            ->getQuery()
            ->getResult();
    }
}
