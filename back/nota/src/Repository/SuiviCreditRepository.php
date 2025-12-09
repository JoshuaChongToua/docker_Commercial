<?php

namespace App\Repository;

use App\Entity\SuiviCredit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SuiviCredit>
 */
class SuiviCreditRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SuiviCredit::class);
    }
    /**
     * Trouve les crédits pour une période donnée.
     *
     * @param mixed $etude L'étude pour laquelle les crédits doivent être trouvés.
     * @param \DateTime|string $debut La date de début de la période.
     * @param \DateTime|string $fin La date de fin de la période.
     *
     * @return array Retourne un tableau des crédits correspondant aux critères.
     */
    public function findCreditsByPeriod($etude, $debut, $fin): array
    {
        return $this->createQueryBuilder('s')
            ->where('s.etude = :etude')
            ->andWhere('s.created_at BETWEEN :debut AND :fin')
            ->andWhere('s.type_credit = :type')
            ->setParameter('etude', $etude)
            ->setParameter('debut', $debut)
            ->setParameter('fin', $fin)
            ->setParameter('type', 5)
            ->orderBy('s.id', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    //    /**
    //     * @return SuiviCredit[] Returns an array of SuiviCredit objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('s.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?SuiviCredit
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
