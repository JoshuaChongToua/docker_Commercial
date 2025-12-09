<?php

namespace App\Repository;

use App\Entity\Etude;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\DBAL\Types\Types;

/**
 * @extends ServiceEntityRepository<Etude>
 *
 * @method Etude|null find($id, $lockMode = null, $lockVersion = null)
 * @method Etude|null findOneBy(array $criteria, array $orderBy = null)
 * @method Etude[]    findAll()
 * @method Etude[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class EtudeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Etude::class);
    }

    /**
     * Effectue une recherche avancée basée sur plusieurs critères optionnels.
     *
     * @param array|null $departement Liste des départements à filtrer.
     * @param bool $isAbonne Indique si l'utilisateur est abonné.
     * @param bool $aPrisUnPack Indique si l'utilisateur a déjà pris un pack.
     * @param bool $nonClient Indique si l'utilisateur n'est pas client.
     * @param string|null $crpcen Numéro CRPCEN à filtrer.
     * @param string|null $entreprise Nom de l'entreprise à filtrer.
     * @param string|null $nomDirigeant Nom du dirigeant à filtrer.
     *
     * @return array Liste des résultats correspondant aux critères.
     */
    public function rechercheAvancee(
        array|null  $departement,
        bool        $isAbonne,
        bool        $aPrisUnPack,
        bool        $nonClient,
        string|null $crpcen,
        string|null $entreprise,
        string|null $nomDirigeant
    )
    {
        $dateNow = new \DateTimeImmutable();
        $unAnAvant = $dateNow->modify('-1 year');

        $query = $this->createQueryBuilder('e')
            ->select('e.id, e.societe, e.crpcen, e.cp, e.ville, e.periode_gratuite_erp, e.periode_gratuite_urba')
            ->groupBy('e.id');

        if ($isAbonne || $aPrisUnPack || $nonClient) {
            $query->addSelect("COUNT(DISTINCT a.id) AS cntAbo")
                ->leftJoin('e.abonnements', 'a', 'WITH', 'a.etat IN (0,1)');
        }
        if ($aPrisUnPack || $nonClient) {
            $query->addSelect("COUNT(DISTINCT f.id) AS cntPack")
                ->leftJoin('e.factures', 'f', 'WITH', 'f.type = :type AND f.created_at > :dateFact')
                ->setParameter('type', 'PACK-URBANISME')
                ->setParameter('dateFact', $unAnAvant);
        }

        $conditions = [];

        if ($isAbonne) {
            $conditions[] = 'cntAbo > 0';
        }
        if ($aPrisUnPack) {
            $conditions[] = 'cntPack > 0 AND cntAbo = 0';
        }
        if ($nonClient) {
            $conditions[] = 'cntPack = 0 AND cntAbo = 0';
        }

        if (!empty($conditions)) {
            $query->having(implode(' OR ', $conditions));
        }

        if ($departement) {
            $query->andWhere('
            (SUBSTRING(e.cp, 1, 2) = :prefix AND SUBSTRING(e.cp, 1, 3) IN (:departement))
            OR (SUBSTRING(e.cp, 1, 2) <> :prefix AND SUBSTRING(e.cp, 1, 2) IN (:departement))
            ')
                ->setParameter('prefix', '97')
                ->setParameter('departement', $departement);
        }

        if ($crpcen) {
            $query->andWhere('e.crpcen = :crpcen')
                ->setParameter('crpcen', $crpcen);
        }

        if ($entreprise) {
            $query->andWhere('e.societe LIKE :entreprise')
                ->setParameter('entreprise', '%' . $entreprise . '%');
        }

        if ($nomDirigeant) {
            $query->leftJoin('e.users', 'u')
                ->andWhere('u.nom LIKE :nomDirigeant AND u.roles LIKE :roleNecessaire')
                ->setParameter('nomDirigeant', '%' . $nomDirigeant . '%')
                ->setParameter('roleNecessaire', '%"ROLE_SUPER_ADMIN"%');
        }

        return $query->getQuery()->getResult();
    }


    /**
     * Recherche une étude avec ses factures récentes (créées au cours des deux dernières années).
     *
     * @param int $etudeId L'identifiant de l'étude.
     *
     * @return Etude|null Retourne une entité Etude contenant ses factures récentes, ou null si aucune étude correspondante n'est trouvée.
     */
    public function findEtudeWithRecentFactures(int $etudeId): ?Etude
    {
        $twoYearsAgo = new \DateTimeImmutable('-2 years');

        return $this->createQueryBuilder('e')
            ->leftJoin('e.factures', 'f')
            ->addSelect('f')
            ->andWhere('e.id = :etudeId')
            ->andWhere('f.created_at >= :twoYearsAgo')
            ->setParameter('etudeId', $etudeId)
            ->setParameter('twoYearsAgo', $twoYearsAgo)
            ->getQuery()
            ->getOneOrNullResult();
    }


    public function findNewEtudes(): ?array
    {
        $debut = (new \DateTime('-30 days'))->setTime(0, 0, 0);
        $aujourdHui = (new \DateTime('today'))->setTime(0, 0, 0);

        return $this->createQueryBuilder('e')
            ->leftJoin('e.credit', 'c')
            ->leftJoin('e.users', 'u')
            ->addSelect('c')
            ->addSelect('u')
            ->andWhere('e.created_at >= :debut')
            ->andWhere('e.created_at <= :aujourdHui')
            ->andWhere('u.roles LIKE :role')
            ->setParameter('debut', $debut, Types::DATETIME_MUTABLE)
            ->setParameter('aujourdHui', $aujourdHui, Types::DATETIME_MUTABLE)
            ->setParameter('role', '%ROLE_SUPER_ADMIN%')
            ->getQuery()
            ->getResult();
    }

    public function findAllCountNewEtudes(): ?array
    {
        $debut = (new \DateTime('-30 days'))->setTime(0, 0, 0);
        $aujourdHui = (new \DateTime('today'))->setTime(0, 0, 0);

        return $this->createQueryBuilder('e')
            ->andWhere('e.created_at >= :debut')
            ->andWhere('e.created_at <= :aujourdHui')
            ->setParameter('debut', $debut, Types::DATETIME_MUTABLE)
            ->setParameter('aujourdHui', $aujourdHui, Types::DATETIME_MUTABLE)
            ->getQuery()
            ->getResult();
    }

    /**
     *
     *
     */
    public function findEtudesPE(): ?array
    {

        // Vérifie s'il existe des études à filtrer sur ERP
        $hasErp = $this->createQueryBuilder('e')
                ->select('COUNT(e.id)')
                ->where('e.periode_gratuite_erp = 1')
                ->getQuery()
                ->getSingleScalarResult() > 0;

        // Vérifie s'il existe des études à filtrer sur URBA
        $hasUrba = $this->createQueryBuilder('e')
                ->select('COUNT(e.id)')
                ->where('e.periode_gratuite_urba = 1')
                ->getQuery()
                ->getSingleScalarResult() > 0;

        if (!$hasErp && !$hasUrba) {
            return [];
        }

        // Construction de la vraie requête
        $qb = $this->createQueryBuilder('e')
            ->leftJoin('e.credit', 'c')
            ->leftJoin('e.users', 'u')
            ->addSelect('c')
            ->addSelect('u')
            ->where('u.roles LIKE :role')
            ->setParameter('role', '%ROLE_SUPER_ADMIN%');

        $conditions = [];

        if ($hasErp) {
            $conditions[] = '(e.periode_gratuite_erp = 1)';
        }

        if ($hasUrba) {
            $conditions[] = '(e.periode_gratuite_urba = 1 )';
        }

        if (!empty($conditions)) {
            $qb->andWhere(implode(' OR ', $conditions));
        }

        return $qb->getQuery()->getResult();
    }


    /**
     * Compte le nombre d'études qui remplissent les conditions pour ERP et URBA.
     *
     */
    public function findCountEtudesPE(): int
    {

        $count = $this->createQueryBuilder('e')
            ->select('COUNT(DISTINCT e.id)')
            ->where('e.periode_gratuite_erp = 1')
            ->orWhere('e.periode_gratuite_urba = 1')
            ->getQuery()
            ->getSingleScalarResult();

        return (int)$count;
    }


    public function findEtudesFinPack()
    {

        $sixMonthsAgo = (new \DateTime())->modify('-6 months');
        $abonnement = 'ABONNEMENT';
        return $this->createQueryBuilder('e')
            ->leftJoin('e.credit', 'c')
            ->leftJoin('e.factures', 'f')
            ->leftJoin('e.abonnements', 'a')
            ->addSelect('c')
            ->addSelect('f')
            ->addSelect('a')
            ->andWhere('c.solde <= (c.solde_dernier_achat * 0.1)')
            ->andWhere('a.id IS NULL')
            ->andWhere('f.created_at = (
                SELECT MAX(f2.created_at)
                FROM App\Entity\Facture f2
                WHERE f2.etude = e
            )')
            ->andWhere('f.created_at >= :sixMonthsAgo')
            ->andWhere('f.type NOT LIKE :ABONNEMENT')
            ->setParameter('sixMonthsAgo', $sixMonthsAgo)
            ->setParameter('ABONNEMENT', $abonnement)
            ->getQuery()
            ->getResult();
    }


    public function findCountEtudesFinPack()
    {
        $sixMonthsAgo = (new \DateTime())->modify('-6 months');
        $abonnement = 'ABONNEMENT';
        return $this->createQueryBuilder('e')
            ->leftJoin('e.credit', 'c')
            ->leftJoin('e.factures', 'f')
            ->leftJoin('e.abonnements', 'a')
            ->andWhere('a.id IS NULL')
            ->andWhere('c.solde <= (c.solde_dernier_achat * 0.1)')
            ->andWhere('f.created_at = (
                SELECT MAX(f2.created_at)
                FROM App\Entity\Facture f2
                WHERE f2.etude = e
            )')
            ->andWhere('f.created_at >= :sixMonthsAgo')
            ->andWhere('f.type NOT LIKE :ABONNEMENT')
            ->setParameter('sixMonthsAgo', $sixMonthsAgo)
            ->setParameter('ABONNEMENT', $abonnement)
            ->getQuery()
            ->getResult();
    }


    public function findAllUrbanismeMinusDia(int $etudeId)
    {
        return $this->createQueryBuilder('e')
            ->leftJoin('e.urbanismes', 'u')
            ->addSelect('u')
            ->where('e.id = :etudeId')
            ->andWhere('u.type IS NOT NULL  OR u.type != :type')
            ->setParameter('type', 5)
            ->setParameter('etudeId', $etudeId)
            ->getQuery()
            ->getResult();

    }

    public function findByDepartements(array $departements): array
    {
        $qb = $this->createQueryBuilder('e');

        $orX = $qb->expr()->orX();
        foreach ($departements as $dep) {
            if (in_array($dep, ['971', '972', '973', '974', '975', '976'])) {
                // outre-mer : comparer les 3 premiers chiffres
                $orX->add($qb->expr()->eq('SUBSTRING(e.cp, 1, 3)', ':dep' . $dep));
                $qb->setParameter('dep' . $dep, $dep);
            } else {
                if (in_array($dep, ['2A', '2B'])) {
                    $dep = 20;
                }
                // métropole : comparer les 2 premiers chiffres
                $orX->add($qb->expr()->eq('SUBSTRING(e.cp, 1, 2)', ':dep' . $dep));
                $qb->setParameter('dep' . $dep, $dep);
            }
        }

        $qb->where($orX);

        return $qb->getQuery()->getResult();
    }

    public function findStatsClientAndEssai($essai = false): array
    {
        $now = new \DateTimeImmutable();
        $periods = [
            'yesterday' => [(clone $now)->modify('-1 day')->setTime(0, 0, 0), (clone $now)->modify('-1 day')->setTime(23, 59, 59)],
            'week' => [(clone $now)->modify('monday this week')->setTime(0, 0, 0), (clone $now)->modify('sunday this week')->setTime(23, 59, 59)],
            'lastWeek' => [(clone $now)->modify('monday last week')->setTime(0, 0, 0), (clone $now)->modify('sunday last week')->setTime(23, 59, 59)],
            'month' => [(clone $now)->modify('first day of this month')->setTime(0, 0, 0), (clone $now)->modify('last day of this month')->setTime(23, 59, 59)],
            'lastMonth' => [(clone $now)->modify('first day of last month')->setTime(0, 0, 0), (clone $now)->modify('last day of last month')->setTime(23, 59, 59)],
            'year' => [(clone $now)->modify('first day of January this year')->setTime(0, 0, 0), (clone $now)->modify('last day of December this year')->setTime(23, 59, 59)],
            'lastYear' => [(clone $now)->modify('first day of January last year')->setTime(0, 0, 0), (clone $now)->modify('last day of December last year')->setTime(23, 59, 59)],
            'endIn2Days' => [(clone $now)->modify('+1 day')->setTime(0, 0, 0), (clone $now)->modify('+2 days')->setTime(23, 59, 59)],
        ];

        if (!$essai) {
            $periods['today'] = [(clone $now)->setTime(0, 0, 0), null];
        }

        $query = $this->createQueryBuilder('e')
            ->select('');

        $selects = [];
        foreach ($periods as $alias => [$start, $end]) {
            if (!$essai) {
                if ($end === null) {
                    $selects[] = "SUM(CASE WHEN e.created_at >= :{$alias}_start THEN 1 ELSE 0 END) AS {$alias}";
                } else {
                    $selects[] = "SUM(CASE WHEN e.created_at BETWEEN :{$alias}_start AND :{$alias}_end THEN 1 ELSE 0 END) AS {$alias}";
                }
            } else {
                if ($alias === "yesterday") {
                    $selects[] = "SUM(CASE WHEN e.created_at <= :yesterday_end AND DATE_ADD(e.created_at, 7, 'DAY') >= :yesterday_start THEN 1 ELSE 0 END) AS yesterday";
                } else if ($alias === "endIn2Days") {
                    $selects[] = "SUM(CASE WHEN (e.periode_gratuite_urba = 1 OR e.periode_gratuite_erp = 1) AND DATE_ADD(e.created_at, 7, 'DAY') BETWEEN :{$alias}_start AND :{$alias}_end THEN 1 ELSE 0 END ) AS endIn2Days";
                } else {
                    $selects[] = "SUM(CASE WHEN e.created_at BETWEEN :{$alias}_start AND :{$alias}_end THEN 1 ELSE 0 END) AS {$alias}";
                }
            }
        }

        if ($essai) {
            $selects[] = "SUM(CASE WHEN e.periode_gratuite_urba = 1 OR e.periode_gratuite_erp = 1 THEN 1 ELSE 0 END) AS today";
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

    public function findSearch($periode, $essai = false)
    {
        $now = new \DateTimeImmutable();
        $periods = [
            'today' => [(clone $now)->setTime(0, 0, 0), (clone $now)->setTime(23, 59, 59)],
            'week' => [(clone $now)->modify('monday this week')->setTime(0, 0, 0), (clone $now)->modify('sunday this week')->setTime(23, 59, 59)],
            'month' => [(clone $now)->modify('first day of this month')->setTime(0, 0, 0), (clone $now)->modify('last day of this month')->setTime(23, 59, 59)],
            'year' => [(clone $now)->modify('first day of January this year')->setTime(0, 0, 0), (clone $now)->modify('last day of December this year')->setTime(23, 59, 59)],
            'endIn2Days' => [(clone $now)->modify('+1 day')->setTime(0, 0, 0), (clone $now)->modify('+2 days')->setTime(23, 59, 59)],
        ];
        $period = $periods[$periode];
        $query = $this->createQueryBuilder('e');

        if ($essai && $periode === "today") {
            $query->andWhere('e.periode_gratuite_urba = 1 OR e.periode_gratuite_erp = 1');
        } else {
            if ($essai && $periode === "endIn2Days") {
                $query->andWhere("(e.periode_gratuite_urba = 1 OR e.periode_gratuite_erp = 1)")
                    ->andWhere("DATE_ADD(e.created_at, 7, 'DAY') BETWEEN :periode_start AND :periode_end");
            } else {
                $query->andWhere("e.created_at BETWEEN :periode_start AND :periode_end");
            }

            $query->setParameter('periode_start', $period[0]);
            $query->setParameter('periode_end', $period[1]);
        }


        return $query->getQuery()->getResult();

    }

    //    /**
    //     * @return Etude[] Returns an array of Etude objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('e.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Etude
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

}
