<?php

namespace App\Repository;

use App\Entity\Yousign;
use DateTime;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Yousign>
 */
class YousignRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Yousign::class);
    }


    /**
     * Récupère les enregistrements Yousign associés à leur dernier abonnement, en fonction de leur état et de l'état de l'abonnement.
     *
     * @param string $etatYousign L'état des enregistrements Yousign à filtrer.
     * @param string $etatAbo L'état des abonnements à filtrer.
     *
     * @return array Retourne une liste des enregistrements Yousign avec leurs abonnements correspondant.
     */
    public function getYousignAvecDernierAbo($etatYousign, $etatAbo): array
    {
        return $this->createQueryBuilder('y')
            ->leftJoin('y.etude', 'e')
            ->addSelect('e')
            ->leftJoin('e.abonnements', 'a')
            ->addSelect('a')
            ->where('y.etat = :etat')
            ->andWhere('a.etat = :etatAbo')
            // ->andWhere('a.date_cloture > :currentDate')
            ->setParameter('etat', $etatYousign)
            ->setParameter('etatAbo', $etatAbo)
            // ->setParameter('currentDate', new \DateTime();
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return Yousign[] Returns an array of Yousign objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('y')
    //            ->andWhere('y.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('y.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Yousign
    //    {
    //        return $this->createQueryBuilder('y')
    //            ->andWhere('y.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
