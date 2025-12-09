<?php

namespace App\Repository;

use App\Entity\Alerte;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Alerte>
 */
class AlerteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Alerte::class);
    }

    //    /**
    //     * @return Alertes[] Returns an array of Alertes objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('a.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Alertes
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }


    /**
     * Récupère tous les enregistrements et les trie par identifiant en ordre décroissant.
     *
     * @return array Liste des enregistrements triés.
     */
    public function findAllOrderedByIdDesc()
    {
        return $this->createQueryBuilder('a')
            ->orderBy('a.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAlertesATraiterEtAVenir($periode){

        $dateLimite = new \DateTimeImmutable('+'.$periode.' days');

        return $this->createQueryBuilder('a')
            ->where('a.etat = :etat')
            ->andWhere('COALESCE(a.date_report, a.date_debut) <= :limite')
            ->setParameter('etat', false)
            ->setParameter('limite', $dateLimite)
            ->getQuery()
            ->getResult();
    }

    public function findAllByClientFromOneYear($clientId, $plateformeId)
    {
        $oneYearAgo = new \DateTimeImmutable('-1 year');

        return $this->createQueryBuilder('a')
            ->where('a.id_client = :clientId')
            ->andWhere('a.plateforme_client = :plateformeId')
            ->andWhere('a.etat = false')
            ->andWhere('a.masquer = false')
            ->andWhere('a.date_debut >= :date')
            ->setParameter('clientId', $clientId)
            ->setParameter('plateformeId', $plateformeId)
            ->setParameter('date', $oneYearAgo)
            ->orderBy('a.date_debut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAllByProspectFromOneYear($prospectId)
    {
        $oneYearAgo = new \DateTimeImmutable('-1 year');

        return $this->createQueryBuilder('a')
            ->where('a.prospect = :prospect')
            ->andWhere('a.etat = false')
            ->andWhere('a.masquer = false')
            ->andWhere('a.date_debut >= :date')
            ->setParameter('prospect', $prospectId)
            ->setParameter('date', $oneYearAgo)
            ->orderBy('a.date_debut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAllByClientStartAt($ref, $thisMonth)
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.id_client = :ref')
            ->andWhere('a.date_debut >= :start OR a.date_report >= :start')
            ->setParameter('ref', $ref)
            ->setParameter('start', $thisMonth)
            ->getQuery()
            ->getResult();
    }

    public function findAllByProspectStartAt($ref, $thisMonth)
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.prospect = :ref')
            ->andWhere('a.date_debut >= :start OR a.date_report >= :start')
            ->setParameter('ref', $ref)
            ->setParameter('start', $thisMonth)
            ->getQuery()
            ->getResult();
    }

    public function findAllAlertesSinceOneYear(){

        $oneYearAgo = new \DateTimeImmutable('-1 year');

        return $this->createQueryBuilder('a')
            ->where('a.date_debut >= :date')
            ->andWhere('a.masquer = false')
            ->andWhere('a.etat = 0')
            ->setParameter('date', $oneYearAgo)
            ->orderBy('a.date_debut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByClients(array $clientIds): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.id_client IN (:ids)')
            ->andWhere('a.etat = 0')
            ->setParameter('ids', $clientIds)
            ->getQuery()
            ->getResult();
    }


}
