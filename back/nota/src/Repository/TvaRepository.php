<?php

namespace App\Repository;

use App\Entity\Tva;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Tva>
 *
 * @method Tva|null find($id, $lockMode = null, $lockVersion = null)
 * @method Tva|null findOneBy(array $criteria, array $orderBy = null)
 * @method Tva[]    findAll()
 * @method Tva[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TvaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tva::class);
    }

    /**
     * @method Tva|null findByCodePostal(string $cp)
     *
     * Cette méthode permet de trouver une entrée "Tva" en fonction du code postal fourni.
     * Elle extrait le département à partir des deux ou trois premiers caractères du code postal
     * (en prenant en compte des spécificités comme les DOM/TOM), puis effectue une recherche
     * pour trouver une correspondance avec la colonne "departement".
     *
     * @param string $cp Le code postal à analyser et utiliser pour la recherche.
     *
     * @return Tva|null Retourne une instance de Tva correspondante ou null si aucune correspondance n'est trouvée.
     */
    public function findByCodePostal($cp)
    {
        $dep = substr($cp, 0, 2) == "97" ? substr($cp, 0, 3) : substr($cp, 0, 2);
        
        return $this->createQueryBuilder('t')
                    ->andWhere('t.departement = :dep')
                    ->setParameter('dep', $dep)
                    ->getQuery()
                    ->getOneOrNullResult()
        ;
    }

    //    /**
    //     * @return Tva[] Returns an array of Tva objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('t.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Tva
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
