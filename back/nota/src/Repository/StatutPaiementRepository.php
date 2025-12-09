<?php

namespace App\Repository;

use App\Entity\StatutPaiement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<StatutPaiement>
 *
 * @method StatutPaiement|null find($id, $lockMode = null, $lockVersion = null)
 * @method StatutPaiement|null findOneBy(array $criteria, array $orderBy = null)
 * @method StatutPaiement[]    findAll()
 * @method StatutPaiement[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class StatutPaiementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StatutPaiement::class);
    }

    //    /**
    //     * @return StatutPaiement[] Returns an array of StatutPaiement objects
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

    //    public function findOneBySomeField($value): ?StatutPaiement
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function findEchecsPaiementEtude()
    {

        return $this->createQueryBuilder('s')
            ->leftJoin('s.etude', 'e')
            ->leftJoin('e.users', 'u')
            ->addSelect('e')
            ->addSelect('u')
            ->andWhere('s.statut <> :etat')
            ->andWhere('u.roles LIKE :role')
            ->setParameter('role', '%ROLE_SUPER_ADMIN%')
            ->setParameter('etat', 1)
            ->getQuery()
            ->getResult();

    }

    public function findAllEchecsPaiement()
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.statut <> :etat')
            ->setParameter('etat', 1)
            ->getQuery()
            ->getResult();
    }


    public function findStatsEchecs(): array
    {
        $now = new \DateTimeImmutable();
        $periods = [
            'today' => [(clone $now)->setTime(0, 0, 0), null],
            'week' => [(clone $now)->modify('monday this week')->setTime(0, 0, 0), (clone $now)->modify('sunday this week')->setTime(23, 59, 59)],
            'month' => [(clone $now)->modify('first day of this month')->setTime(0, 0, 0), (clone $now)->modify('last day of this month')->setTime(23, 59, 59)],
            'year' => [(clone $now)->modify('first day of January this year')->setTime(0, 0, 0), (clone $now)->modify('last day of December this year')->setTime(23, 59, 59)],
        ];

        $query = $this->createQueryBuilder('s')
            ->select('');

        $selects = [];
        foreach ($periods as $alias => [$start, $end]) {
            if ($end === null) {
                $selects[] = "SUM(CASE WHEN s.created_at >= :{$alias}_start AND s.statut <> 1 THEN 1 ELSE 0 END) AS {$alias}";
            } else {
                $selects[] = "SUM(CASE WHEN s.created_at BETWEEN :{$alias}_start AND :{$alias}_end AND s.statut <> 1 THEN 1 ELSE 0 END) AS {$alias}";
            }
        }
        $query->select(implode(",", $selects));

        foreach ($periods as $alias => [$start, $end]) {
            $query->setParameter("{$alias}_start", $start);
            if ($end !== null) {
                $query->setParameter("{$alias}_end", $end);
            }
        }

        return $query->getQuery()->getSingleResult();
    }

    public function findSearch($periode)
    {
        $now = new \DateTimeImmutable();
        $periods = [
            'today' => [(clone $now)->setTime(0, 0, 0), (clone $now)->setTime(23, 59, 59)],
            'week' => [(clone $now)->modify('monday this week')->setTime(0, 0, 0), (clone $now)->modify('sunday this week')->setTime(23, 59, 59)],
            'month' => [(clone $now)->modify('first day of this month')->setTime(0, 0, 0), (clone $now)->modify('last day of this month')->setTime(23, 59, 59)],
            'year' => [(clone $now)->modify('first day of January this year')->setTime(0, 0, 0), (clone $now)->modify('last day of December this year')->setTime(23, 59, 59)],
        ];
        $period = $periods[$periode];
        $query = $this->createQueryBuilder('s')
            ->where("s.created_at BETWEEN :periode_start AND :periode_end")
            ->andWhere("s.statut <> 1");

        $query->setParameter(":periode_start", $period[0]);
        $query->setParameter(":periode_end", $period[1]);

        return $query->getQuery()->getResult();

    }

}
