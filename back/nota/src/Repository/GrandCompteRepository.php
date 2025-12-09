<?php

namespace App\Repository;

use App\Entity\GrandCompte;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GrandCompte>
 *
 * @method GrandCompte|null find($id, $lockMode = null, $lockVersion = null)
 * @method GrandCompte|null findOneBy(array $criteria, array $orderBy = null)
 * @method GrandCompte[]    findAll()
 * @method GrandCompte[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class GrandCompteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GrandCompte::class);
    }

    //    /**
    //     * @return GrandCompte[] Returns an array of GrandCompte objects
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

    //    public function findOneBySomeField($value): ?GrandCompte
    //    {
    //        return $this->createQueryBuilder('g')
    //            ->andWhere('g.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
