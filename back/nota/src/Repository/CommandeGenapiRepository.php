<?php

namespace App\Repository;

use App\Entity\CommandeGenapi;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CommandeGenapi>
 *
 * @method CommandeGenapi|null find($id, $lockMode = null, $lockVersion = null)
 * @method CommandeGenapi|null findOneBy(array $criteria, array $orderBy = null)
 * @method CommandeGenapi[]    findAll()
 * @method CommandeGenapi[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CommandeGenapiRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CommandeGenapi::class);
    }

    //    /**
    //     * @return CommandeGenapi[] Returns an array of CommandeGenapi objects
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

    //    public function findOneBySomeField($value): ?CommandeGenapi
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
