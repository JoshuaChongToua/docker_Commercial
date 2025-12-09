<?php

namespace App\Repository;

use App\Entity\Urbanisme;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Urbanisme>
 *
 * @method Urbanisme|null find($id, $lockMode = null, $lockVersion = null)
 * @method Urbanisme|null findOneBy(array $criteria, array $orderBy = null)
 * @method Urbanisme[]    findAll()
 * @method Urbanisme[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class UrbanismeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Urbanisme::class);
    }

    /**
     * Récupère toutes les entrées d'urbanisme associées à un client donné.
     *
     * @param mixed $client Le client utilisé comme critère de recherche.
     *
     * @return array Résultat des entrées d'urbanisme triées par date de création décroissante.
     */
       public function findAllUrbanisme($etude, $user = null)
       {
           $query = $this->createQueryBuilder('u')
                ->where('u.etude = :etude')
                ->andWhere('u.packUrba IS NULL')
                ->setParameter('etude', $etude)
                ->orderBy('u.created_at', 'desc');

           if ($user) {
               $query->andWhere('u.user = :user')
                   ->setParameter('user', $user);
           }
           return $query->getQuery()->getResult();
       }

    /**
     * Récupère toutes les entrées du pack urbanisme associées à un client donné.
     *
     * @param mixed $client Le client utilisé comme critère de recherche.
     *
     * @return array Résultat des entrées du pack urbanisme triées par date de création décroissante, groupées par pack.
     */
        public function findAllPackUrba($etude, $user = null)
        {
            $query = $this->createQueryBuilder('u')
                ->where('u.etude = :etude')
                ->andWhere('u.packUrba IS NOT NULL')
                ->setParameter('etude', $etude)
                ->groupBy('u.packUrba')
                ->orderBy('u.created_at', 'desc');

            if ($user) {
                $query->andWhere('u.user = :user')
                    ->setParameter('user', $user);
            }
            return $query->getQuery()->getResult();
        }

    /**
     * Récupère toutes les entrées du pack urbanisme associées à un client donné.
     *
     * @param mixed $client Le client utilisé comme critère de recherche.
     *
     * @return array Résultat des entrées du pack urbanisme triées par date de création décroissante, groupées par pack.
     */
    public function findAllUrbanismeByEtude($etude)
    {
        return $this->createQueryBuilder('u')
            ->where('u.etude = :etude')
            ->andWhere('u.packUrba IS NULL')
            ->setParameter('etude', $etude)
            ->orderBy('u.created_at', 'desc')
            ->getQuery()
            ->getResult()
            ;
    }

    /**
     * Récupère toutes les entrées du pack urbanisme associées à un client donné.
     *
     * @param mixed $client Le client utilisé comme critère de recherche.
     *
     * @return array Résultat des entrées du pack urbanisme triées par date de création décroissante, groupées par pack.
     */
    public function findAllPackUrbaByEtude($etude)
    {
        return $this->createQueryBuilder('u')
            ->where('u.etude = :etude')
            ->andWhere('u.packUrba IS NOT NULL')
            ->setParameter('etude', $etude)
            ->groupBy('u.packUrba')
            ->orderBy('u.created_at', 'desc')
            ->getQuery()
            ->getResult()
            ;
    }

    /**
     * Récupère un enregistrement d'urbanisme en utilisant un token sécurisé.
     *
     * @param string $token Token unique basé sur l'id de l'utilisateur et l'id de l'enregistrement.
     *
     * @return array|null Retourne un tableau associatif contenant les données si trouvé, sinon retourne null.
     */
        public function findUrbaPasserelle($token)
        {
            $sql = "SELECT * FROM urbanisme WHERE sha1(concat(user_id , '#' , id)) = '$token'";
            $sqlPrep = $this->getEntityManager()->getConnection()->prepare($sql);
            $res = $sqlPrep->executeQuery();

            if($res = $res->fetchAllAssociative()) {
                return $res[0];
            }
        }
 
    //    public function findOneBySomeField($value): ?Urbanisme
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
