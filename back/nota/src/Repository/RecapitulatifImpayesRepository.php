<?php

namespace App\Repository;

use App\Entity\RecapitulatifImpayes;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RecapitulatifImpayes>
 *
 * @method RecapitulatifImpayes|null find($id, $lockMode = null, $lockVersion = null)
 * @method RecapitulatifImpayes|null findOneBy(array $criteria, array $orderBy = null)
 * @method RecapitulatifImpayes[]    findAll()
 * @method RecapitulatifImpayes[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class RecapitulatifImpayesRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RecapitulatifImpayes::class);
    }

    //    /**
    //     * @return RecapitulatifImpayes[] Returns an array of RecapitulatifImpayes objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('r.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?RecapitulatifImpayes
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
