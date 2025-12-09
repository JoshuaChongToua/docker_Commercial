<?php

namespace App\Repository;

use App\Entity\Avoir;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Avoir>
 *
 * @method Avoir|null find($id, $lockMode = null, $lockVersion = null)
 * @method Avoir|null findOneBy(array $criteria, array $orderBy = null)
 * @method Avoir[]    findAll()
 * @method Avoir[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AvoirRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Avoir::class);
    }

    /**
     * Récupère les avoirs non soldés pour une étude donnée.
     *
     * @param int|string $etudeId Identifiant de l'étude.
     *
     * @return array Retourne un tableau d'entités Avoir pour l'étude spécifiée avec un montant résiduel non nul.
     */
    public function findAvoirsEtudeNonSoldes($etudeId): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.etude = :val')
            ->andWhere('a.montant_residuel <> 0')
            ->setParameter('val', $etudeId)
            ->orderBy('a.id', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    //    public function findOneBySomeField($value): ?Avoir
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function findAvoirsListFactures(array $factures)
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.facture IN (:factures)')
            ->setParameter('factures', $factures)
            ->getQuery()
            ->getResult();
    }
}
