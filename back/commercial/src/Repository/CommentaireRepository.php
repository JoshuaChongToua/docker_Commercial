<?php

namespace App\Repository;

use App\Entity\Commentaire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Commentaire>
 */
class CommentaireRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Commentaire::class);
    }

    //    /**
    //     * @return Commentaire[] Returns an array of Commentaire objects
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

    //    public function findOneBySomeField($value): ?Commentaire
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function findAllByClientFromOneYear($clientId, $plateformeID)
    {
        $oneYearAgo = new \DateTimeImmutable('-1 year');

        return $this->createQueryBuilder('c')
            ->where('c.id_client = :clientId')
            ->andWhere('c.plateforme_client = :plateforme')
            ->andWhere('c.masquer = false')
            ->setParameter('clientId', $clientId)
            ->setParameter('plateforme', $plateformeID)
            ->orderBy('c.created_at', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAllByProspectFromOneYear($prospectId)
    {
        $oneYearAgo = new \DateTimeImmutable('-1 year');

        return $this->createQueryBuilder('c')
            ->where('c.prospect = :prospectId')
            ->andWhere('c.masquer = false')
            ->setParameter('prospectId', $prospectId)
            ->orderBy('c.created_at', 'DESC')
            ->getQuery()
            ->getResult();
    }

    
    public function findAllFromOneYear()
    {
        $oneYearAgo = new \DateTimeImmutable('-1 year');

        return $this->createQueryBuilder('r')
            ->andWhere('r.masquer = false')
            ->andWhere('r.created_at >= :date')
            ->setParameter('date', $oneYearAgo)
            ->orderBy('r.created_at', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
