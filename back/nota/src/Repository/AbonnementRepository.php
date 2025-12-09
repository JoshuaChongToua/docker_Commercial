<?php

namespace App\Repository;

use App\Entity\Abonnement;
use App\Entity\Etude;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Abonnement>
 *
 * @method Abonnement|null find($id, $lockMode = null, $lockVersion = null)
 * @method Abonnement|null findOneBy(array $criteria, array $orderBy = null)
 * @method Abonnement[]    findAll()
 * @method Abonnement[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AbonnementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Abonnement::class);
    }

    /**
     * Récupère les abonnements actifs pour une étude donnée, un état spécifique et une date précise.
     *
     * @param Etude $etude L'étude associée aux abonnements.
     * @param array $etat Les états des abonnements à rechercher.
     * @param DateTimeImmutable $date La date pour filtrer les abonnements actifs.
     *
     * @return Abonnement[] Retourne un tableau d'abonnements actifs correspondant aux critères.
     */
    public function findAbonnementActif(Etude $etude, array $etat)
    {


        return  $this->createQueryBuilder('a')
            ->where('a.etude = :etudeId')
            ->andWhere('a.etat IN (:etat)')
            ->setParameter('etudeId', $etude)
            ->setParameter('etat', $etat)
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère tous les abonnements actifs en fonction de leur état et d'une date de prélèvement donnée.
     *
     * @param array $etat Liste des états pour filtrer les abonnements.
     * @param DateTimeImmutable $datePrelev Date limite de prélèvement pour filtrer les abonnements.
     *
     * @return Abonnement[] Retourne un tableau d'entités Abonnement correspondant aux critères donnés.
     */
    public function getAllAbonnementsActifs(array $etat, DateTimeImmutable $datePrelev){
        return  $this->createQueryBuilder('a')
            ->where('a.etat =:etat')
            ->andWhere('a.date_prochaine_facture <= :date_prelev')
            ->setParameter('etat', $etat)
            ->setParameter('date_prelev', $datePrelev->setTime(23, 59, 59))
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les contrats signés.
     *
     *
     * @return array Retourne les contrats signés.
     */
    public function findContratsSignes(): array
    {
        return $this->createQueryBuilder('a')
            ->leftJoin('a.yousign', 'y')
            ->addSelect('y')
            ->where('a.contrat_signe = 1')
            ->andWhere('y.etat = 3')
            ->getQuery()
            ->getResult();
    }
    //    /**
    //     * @return Abonnement[] Returns an array of Abonnement objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('a.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Abonnement
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
