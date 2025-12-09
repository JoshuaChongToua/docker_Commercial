<?php

namespace App\Repository;

use App\Entity\Prospect;
use App\Entity\StatutProspect;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<StatutProspect>
 */
class StatutProspectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StatutProspect::class);
    }

    //    /**
    //     * @return StatutProspect[] Returns an array of StatutProspect objects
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

    //    public function findOneBySomeField($value): ?StatutProspect
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
    public function countByStatus($departements)
    {

        //MADE BY ADRIEN LE MECANICIEN BRICOLEUR
        $req = "SELECT s.id , nom , count(p.id) as nb  FROM `statut_prospect` s left join prospect p on (p.statut_id = s.id and (##LISTE##) ) group by s.id;";
        $liste = "";
        foreach ($departements as $i => $dep) {
            $liste .= ($i>0 ? ' or ' : '')." ((CASE WHEN SUBSTR(cp,1,2) = 97 THEN SUBSTR(cp,1,3) ELSE SUBSTR(cp,1,2) END) = ".$dep.")";
        }
        $req = str_replace("##LISTE##" , ($liste <> "" ? $liste : 'true') , $req);
        //echo ($req);
        return $this->getEntityManager()->getConnection()->executeQuery($req)->fetchAllAssociative();



//        $qb = $this->createQueryBuilder('statut')
//            ->select('statut.nom, statut.id, COUNT(p.id) as nb')
//            ->leftJoin(Prospect::class, 'p', 'WITH', 'p.statut = statut.id AND p.masque = 0');
//
//        // Ajout des filtres sur les codes postaux dans la jointure (important)
//        $orX = $qb->expr()->orX();
//        foreach ($departements as $i => $dep) {
//            $orX->add($qb->expr()->like('p.cp', ':dep'.$i));
//            $qb->setParameter('dep'.$i, $dep.'%');
//        }
//
//        if (count($departements) > 0) {
//            $qb->andWhere($orX);
//        }
//
//        $qb->groupBy('statut.id')
//            ->orderBy('statut.id', 'ASC');
//
//        return $qb->getQuery()->getSQL();
    }
}
