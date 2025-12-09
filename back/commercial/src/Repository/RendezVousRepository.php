<?php

namespace App\Repository;

use App\Entity\RendezVous;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RendezVous>
 */
class RendezVousRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RendezVous::class);
    }

    //    /**
    //     * @return RendezVous[] Returns an array of RendezVous objects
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

    //    public function findOneBySomeField($value): ?RendezVous
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
    public function findAllByClientFromOneYear($clientId, $plateformeId)
    {
        $oneYearAgo = new \DateTimeImmutable('-1 year');

        return $this->createQueryBuilder('r')
            ->where('r.id_client = :clientId')
            ->andWhere('r.plateforme_client = :plateformeId')
            ->andWhere('r.masquer = false')
            ->andWhere('r.date_debut >= :date')
            ->setParameter('clientId', $clientId)
            ->setParameter('plateformeId', $plateformeId)
            ->setParameter('date', $oneYearAgo)
            ->orderBy('r.date_debut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAllByProspectFromOneYear($prospectId)
    {
        $oneYearAgo = new \DateTimeImmutable('-1 year');

        return $this->createQueryBuilder('r')
            ->where('r.prospect = :prospectId')
            ->andWhere('r.masquer = false')
            ->andWhere('r.date_debut >= :date')
            ->setParameter('prospectId', $prospectId)
            ->setParameter('date', $oneYearAgo)
            ->orderBy('r.date_debut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAllByClientStartAt($ref, $thisMonth)
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.id_client = :ref')
            ->andWhere('a.date_debut >= :start')
            ->andWhere('a.masquer = false')
            ->setParameter('ref', $ref)
            ->setParameter('start', $thisMonth)
            ->getQuery()
            ->getResult();
    }

    public function findAllByProspectStartAt($ref, $thisMonth)
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.prospect = :ref')
            ->andWhere('r.date_debut >= :start')
            ->andWhere('r.masquer = false')
            ->setParameter('ref', $ref)
            ->setParameter('start', $thisMonth)
            ->getQuery()
            ->getResult();
    }

    public function findAllRendezVousAvenir()
    {
        $now= new \DateTimeImmutable('now');

        return $this->createQueryBuilder('r')
            ->where('r.date_debut >= :date')
            ->andWhere('r.masquer = false')
            ->setParameter('date', $now)
            ->orderBy('r.date_debut', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
