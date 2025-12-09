<?php

namespace App\Repository;

use App\Entity\ParametresCompte;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ParametresCompte>
 *
 * @method ParametresCompte|null find($id, $lockMode = null, $lockVersion = null)
 * @method ParametresCompte|null findOneBy(array $criteria, array $orderBy = null)
 * @method ParametresCompte[]    findAll()
 * @method ParametresCompte[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ParametresCompteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ParametresCompte::class);
    }

    //    /**
    //     * @return ParametresCompte[] Returns an array of ParametresCompte objects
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

    //    public function findOneBySomeField($value): ?ParametresCompte
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
