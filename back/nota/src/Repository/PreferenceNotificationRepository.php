<?php

namespace App\Repository;

use App\Entity\PreferenceNotification;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PreferenceNotification>
 *
 * @method PreferenceNotification|null find($id, $lockMode = null, $lockVersion = null)
 * @method PreferenceNotification|null findOneBy(array $criteria, array $orderBy = null)
 * @method PreferenceNotification[]    findAll()
 * @method PreferenceNotification[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PreferenceNotificationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PreferenceNotification::class);
    }

    //    /**
    //     * @return PreferenceNotification[] Returns an array of PreferenceNotification objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    /**
     * Recherche une entité PreferenceNotification par son type de notification.
     *
     * @param mixed $value La valeur du type de notification à rechercher.
     *
     * @return PreferenceNotification|null Retourne l'entité PreferenceNotification correspondante ou null si aucune correspondance n'est trouvée.
     */
    public function findOneByTypeNotifId($value): ?PreferenceNotification
       {
           return $this->createQueryBuilder('p')
               ->andWhere('p.type_notification= :val')
               ->setParameter('val', $value)
               ->getQuery()
               ->getOneOrNullResult()
           ;
       }
}
