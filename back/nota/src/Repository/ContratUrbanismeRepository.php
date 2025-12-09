<?php

namespace App\Repository;

use App\Entity\ContratUrbanisme;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ContratUrbanisme>
 */
class ContratUrbanismeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ContratUrbanisme::class);
    }

    /**
     * Récupère les contrats signés.
     *
     *
     * @return array Retourne les contrats signés.
     */
    public function findContratsSignes(): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.yousign', 'y')
            ->addSelect('y')
            ->where('c.contrat_signe = 1')
            ->andWhere('y.etat = 3')
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return ContratUrbanisme[] Returns an array of ContratUrbanisme objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?ContratUrbanisme
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
