<?php

namespace App\Repository;

use App\Entity\Etude;
use App\Entity\Offre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Offre>
 *
 * @method Offre|null find($id, $lockMode = null, $lockVersion = null)
 * @method Offre|null findOneBy(array $criteria, array $orderBy = null)
 * @method Offre[]    findAll()
 * @method Offre[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class OffreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Offre::class);
    }


    /**
     * Trouve et retourne une liste d'offres nationales et spéciales pour une étude donnée.
     *
     * Cette méthode crée une requête pour récupérer les offres qui sont soit de type "NATIONALE"
     * soit associées à l'étude donnée. Les résultats sont ordonnés de manière à ce que les offres
     * nationales apparaissent en premier, suivies des autres offres, et au sein de chaque groupe,
     * les offres sont ordonnées par leur date de création par ordre décroissant. L'ensemble des résultats
     * est limité à un maximum de 3 offres.
     *
     * @param Etude $etude L'étude pour laquelle trouver des offres.
     * @return array Un tableau d'offres correspondant aux critères.
     */
    public function findOffresNationalesEtSpeciales(Etude $etude,string $typeOffre): array
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.offre_nationale = :nationale OR o.etude = :etude')
            ->andWhere('o.type = :typeOffre')
            ->setParameter('nationale', true)
            ->setParameter('etude', $etude)
            ->setParameter('typeOffre', $typeOffre)
            ->orderBy("CASE WHEN o.offre_nationale = :nationale THEN 1 ELSE 2 END", 'ASC')
            ->addOrderBy("o.created_at", 'DESC')
            ->setMaxResults(3)
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return Offre[] Returns an array of Offre objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('o')
    //            ->andWhere('o.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('o.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Offre
    //    {
    //        return $this->createQueryBuilder('o')
    //            ->andWhere('o.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
