<?php

namespace App\Repository;

use App\Entity\GenNumAvoir;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GenNumAvoir>
 */
class GenNumAvoirRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GenNumAvoir::class);
    }

    public function findNumAvoir(): string
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "SELECT add_new_avoir()";
        $stmt = $conn->prepare($sql);
        $result = $stmt->executeQuery();
        return $result->fetchOne();
    }

    //    /**
    //     * @return GenNumAvoir[] Returns an array of GenNumAvoir objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('g')
    //            ->andWhere('g.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('g.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?GenNumAvoir
    //    {
    //        return $this->createQueryBuilder('g')
    //            ->andWhere('g.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
