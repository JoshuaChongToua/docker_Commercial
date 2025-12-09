<?php

namespace App\Repository;

use App\Entity\PackUrba;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PackUrba>
 *
 * @method PackUrba|null find($id, $lockMode = null, $lockVersion = null)
 * @method PackUrba|null findOneBy(array $criteria, array $orderBy = null)
 * @method PackUrba[]    findAll()
 * @method PackUrba[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PackUrbaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PackUrba::class);
    }

    //    /**
    //     * @return PackUrba[] Returns an array of PackUrba objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?PackUrba
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
