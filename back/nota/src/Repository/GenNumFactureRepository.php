<?php

namespace App\Repository;

use App\Entity\GenNumFacture;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GenNumFacture>
 */
class GenNumFactureRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GenNumFacture::class);
    }

    public function findNumFacture(): string
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "SELECT add_new_facture()";
        $stmt = $conn->prepare($sql);
        $result = $stmt->executeQuery();
        return $result->fetchOne();
    }

    //    /**
    //     * @return GenNumFacture[] Returns an array of GenNumFacture objects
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

    //    public function findOneBySomeField($value): ?GenNumFacture
    //    {
    //        return $this->createQueryBuilder('g')
    //            ->andWhere('g.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
