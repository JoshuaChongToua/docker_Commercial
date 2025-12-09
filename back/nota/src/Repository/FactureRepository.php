<?php

namespace App\Repository;

use App\Entity\Avoir;
use App\Entity\Etude;
use App\Entity\Facture;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\DBAL\Exception;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Query\Parameter;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @extends ServiceEntityRepository<Facture>
 *
 * @method Facture|null find($id, $lockMode = null, $lockVersion = null)
 * @method Facture|null findOneBy(array $criteria, array $orderBy = null)
 * @method Facture[]    findAll()
 * @method Facture[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FactureRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Facture::class);
    }

    // /**
    //  * @return Facture[] Returns an array of Facture objects
    //  */
    // public function findByExampleField($value = null): array
    // {
    //     return $this->createQueryBuilder('f')
    //         ->leftJoin('f.etude', 'e')
    //         ->leftJoin('e.avoirs', 'a', 'WITH', 'a.montant_residuel <> 0')
    //         ->andWhere('f.etat = 0 ')
    //         // ->setParameter('val', $value)
    //         ->orderBy('e.id', 'ASC')
    //         // ->setMaxResults(10)
    //         ->getQuery()
    //         ->getResult()
    //     ;
    // }

    //    public function findOneBySomeField($value): ?Facture
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    /**
     * @param array $criteres refer to etude_id
     * @param int $limit
     * @return Facture[] Returns an array of Facture linked to Erp
     * @return Facture[]
     *
     */
    public function findFacturesErpByCriteres($etude, $criteres = null, $limit = null)
    {
        $query = $this->createQueryBuilder('f');
        $query->where("f.etude = :etude")
            ->andWhere($query->expr()->orX(
                "f.type = 'PACK'",
                "f.type = 'ABONNEMENT'"
            ))
            ->setParameter('etude', $etude)
            ->orderBy('f.id', 'DESC')
            ->setMaxResults($limit);

        if ($criteres) {
            $query->andWhere($criteres);
        }

        return $query->getQuery()->getResult();
    }

    /**
     * @param array $criteres refer to etude_id
     * @param int $limit
     * @return Facture[] Returns an array of Facture linked to Urbanism
     * @return Facture[]
     *
     */
    public function findFacturesUrbaByCriteres($etude, $criteres = null, $limit = null)
    {
        $query = $this->createQueryBuilder('f');
        $query->where("f.etude = :etude")
            ->andWhere($query->expr()->orX(
                "f.type = 'URBANISME'",
                "f.type = 'PACK-URBANISME'"
            ))
            ->setParameter('etude', $etude)
            ->orderBy('f.id', 'DESC')
            ->setMaxResults($limit);

        if ($criteres) {
            $query->andWhere($criteres);
        }
        return $query->getQuery()->getResult();
    }

    public function findFacturesImpayeesEchues(Etude $etude)
    {
        return $this->createQueryBuilder('f')
            ->where('f.etude = :etude')
            ->andWhere('f.paye = :paye')
            ->andWhere('f.date_echeance < :today')
            ->setParameters(new ArrayCollection([
                    new Parameter('etude', $etude),
                    new Parameter('paye', false),
                    new Parameter('today', new \DateTimeImmutable())
                ])
            )
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère la dernière facture par étude qui n'a pas de notification de fin de pack.
     *
     * @return array Tableau des résultats de la requête.
     */
    public function findLastFactureGroupByEtudeWithNoNotif(): array
    {
        return $this->createQueryBuilder('f')
            ->where("f.type = 'PACK'")
            ->andWhere("f.notification_fin_pack = 0")
            ->orderBy('created_at', 'DESC')
            ->groupBy('f.etude')
            ->setMaxResults(1)
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les dernières factures regroupées par étude,
     * sans notification de fin de pack et avec un solde de crédits faible.
     *
     * @return array Retourne un tableau des factures correspondant aux critères.
     */
    public function findLastFactureGroupByEtudeWithNoNotifAndLowCredits(): array
    {
        return $this->createQueryBuilder('f')
            ->join('App\Entity\Credit', 'c', 'WITH', ' f.etude = c.etude')
            ->where("f.type = 'PACK'")
            ->andWhere("f.notification_fin_pack = 0 or f.notification_fin_pack IS NULL")
            ->andWhere("c.solde <= 5")
            ->orderBy('f.created_at', 'DESC')
            ->groupBy('f.etude')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les factures pour l'exportation comptable en fonction du type, de la date de début et de la date de fin.
     *
     * @param array $type Types de factures à inclure dans la recherche.
     * @param mixed $debut Date de début de la période.
     * @param mixed $fin Date de fin de la période.
     *
     * @return array Résultat de la recherche incluant les factures correspondant aux critères spécifiés.
     */
    public function getFacturesForExportCompta(array $type, $debut, $fin)
    {

        return $this->createQueryBuilder('f')
            ->where('f.type IN (:types) AND f.moyen_paiement = :moyenPaiement AND f.export_sage = 0')
            ->andWhere('f.date_echeance BETWEEN :debut AND :fin')
            ->setParameter('types', $type)
            ->setParameter('moyenPaiement', 'PRELEVEMENT')
            ->setParameter('debut', $debut)
            ->setParameter('fin', $fin)
            ->orderBy('f.date_echeance', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les nouveaux achats effectués aujourd'hui.
     *
     * Cette méthode retourne une liste de commandes ayant pour type 'PACK' ou 'ABONNEMENT'
     * et qui ont été créées à partir de la date d'aujourd'hui.
     *
     * @return array Liste des commandes correspondant aux critères de recherche.
     *
     * @throws Exception Si une erreur se produit lors de l'exécution de la requête.
     */
    public function findNewAchats(): array
    {

        $aujourdHui = (new \DateTime('today'))->setTime(0, 0, 0);

        return $this->createQueryBuilder('f')
            ->leftJoin('f.etude', 'e')
            ->leftJoin('f.prestation', 'p')
            ->leftJoin('e.users', 'u')
            ->where("f.type = 'PACK' OR  f.type = 'ABONNEMENT'")
            ->andWhere('f.created_at >= :aujourdHui')
            ->setParameter('aujourdHui', $aujourdHui, Types::DATETIME_MUTABLE)
            ->getQuery()
            ->getResult();
    }

    public function findCountAchats(): array
    {
        $aujourdHui = (new \DateTime('today'))->setTime(0, 0, 0);

        return $this->createQueryBuilder('f')
            ->where("f.type = 'PACK' OR  f.type = 'ABONNEMENT'")
            ->andWhere('f.created_at >= :aujourdHui')
            ->setParameter('aujourdHui', $aujourdHui, Types::DATETIME_MUTABLE)
            ->getQuery()
            ->getResult();
    }


    public function findByCriteresComptabilite($criteres, $limit = null)
    {
        $qb = $this->createQueryBuilder('f')
            ->orderBy('f.id', 'DESC')
            ->setMaxResults($limit);
        if ($criteres->idEtude) {
            $qb->andWhere("f.etude = $criteres->idEtude");
        }
        if ($criteres->idAbonnement) {
            $qb->andWhere("f.abonnement = $criteres->idAbonnement");
        }
        if ($criteres->numeroFacture) {
            $qb->andWhere("f.numero = '$criteres->numeroFacture'");
        }
        return $qb->getQuery()->getResult();
    }

    public function findByFilters(string|null $numCompte, string|null $numAbonnement, string|null $numFacture)
    {

        $query = $this->createQueryBuilder('f');

        if ($numCompte) {
            $query->leftJoin('f.etude', 'e')
                ->where('e.id = :numCompte')
                ->setParameter('numCompte', $numCompte);
        }
        if ($numAbonnement) {
            $query->andWhere('f.abonnement = :numAbonnement')
                ->setParameter('numAbonnement', $numAbonnement);
        }

        if ($numFacture) {
            $query->andWhere('f.numero = :numFacture')
                ->setParameter('numFacture', $numFacture);
        }

        return $query->getQuery()->getResult();
    }


    /**
     * Retourne les factures non payées dont le moyen de paiement n'est ni CB ni PRELEVEMENT
     * @throws Exception
     */
    public function findFacturesEnAttenteDePaiement(): array
    {
        return $this->createQueryBuilder('f')
            ->leftJoin('f.avoir', 'a')
            ->where('f.paye = 0')
            ->andWhere("f.moyen_paiement <> 'PRELEVEMENT'")
            ->andWhere("f.etat <> 4")
            ->andWhere('a.id IS NULL')
            ->getQuery()
            ->getResult();
    }


    public function findStatsAchat(): array
    {
        $now = new \DateTimeImmutable();
        $periods = [
            'today' => [(clone $now)->setTime(0, 0, 0), null],
            'yesterday' => [(clone $now)->modify('-1 day')->setTime(0, 0, 0), (clone $now)->modify('-1 day')->setTime(23, 59, 59)],
            'week' => [(clone $now)->modify('monday this week')->setTime(0, 0, 0), (clone $now)->modify('sunday this week')->setTime(23, 59, 59)],
            'lastWeek' => [(clone $now)->modify('monday last week')->setTime(0, 0, 0), (clone $now)->modify('sunday last week')->setTime(23, 59, 59)],
            'month' => [(clone $now)->modify('first day of this month')->setTime(0, 0, 0), (clone $now)->modify('last day of this month')->setTime(23, 59, 59)],
            'lastMonth' => [(clone $now)->modify('first day of last month')->setTime(0, 0, 0), (clone $now)->modify('last day of last month')->setTime(23, 59, 59)],
            'year' => [(clone $now)->modify('first day of January this year')->setTime(0, 0, 0), (clone $now)->modify('last day of December this year')->setTime(23, 59, 59)],
            'lastYear' => [(clone $now)->modify('first day of January last year')->setTime(0, 0, 0), (clone $now)->modify('last day of December last year')->setTime(23, 59, 59)],
        ];

        $query = $this->createQueryBuilder('f')
            ->select('');

        $selects = [];
        foreach ($periods as $alias => [$start, $end]) {
            if ($end === null) {
                $selects[] = "SUM(CASE WHEN f.created_at >= :{$alias}_start THEN 1 ELSE 0 END) AS {$alias}";
                $selects[] = "SUM(CASE WHEN f.created_at >= :{$alias}_start THEN f.montantTTC ELSE 0 END) AS {$alias}_amount";
            } else {
                $selects[] = "SUM(CASE WHEN f.created_at BETWEEN :{$alias}_start AND :{$alias}_end THEN 1 ELSE 0 END) AS {$alias}";
                $selects[] = "SUM(CASE WHEN f.created_at BETWEEN :{$alias}_start AND :{$alias}_end THEN f.montantTTC ELSE 0 END) AS {$alias}_amount";
            }

            if ($alias === "year") {
                $selects[] = "SUM(CASE WHEN f.created_at BETWEEN :{$alias}_start AND :{$alias}_end AND f.type = 'PACK' THEN 1 ELSE 0 END ) AS pack_amount";
                $selects[] = "SUM(CASE WHEN f.created_at BETWEEN :{$alias}_start AND :{$alias}_end AND f.type = 'ABONNEMENT' THEN 1 ELSE 0 END ) AS abonnement_amount";
            }
        }
        $query->select(implode(",", $selects))
            ->andWhere("f.type IN ('PACK', 'ABONNEMENT')");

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
        $query = $this->createQueryBuilder('f')
            ->where("f.created_at BETWEEN :periode_start AND :periode_end")
            ->andWhere("f.type IN ('PACK', 'ABONNEMENT')");

        $query->setParameter(":periode_start", $period[0]);
        $query->setParameter(":periode_end", $period[1]);

        return $query->getQuery()->getResult();

    }

}
