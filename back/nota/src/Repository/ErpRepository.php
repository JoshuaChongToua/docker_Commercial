<?php

namespace App\Repository;

use App\Entity\Erp;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Erp>
 *
 * @method Erp|null find($id, $lockMode = null, $lockVersion = null)
 * @method Erp|null findOneBy(array $criteria, array $orderBy = null)
 * @method Erp[]    findAll()
 * @method Erp[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ErpRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Erp::class);
    }

    //    /**
    //     * @return Erp[] Returns an array of Erp objects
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

    //    public function findOneBySomeField($value): ?Erp
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;s
    //    }

    /**
     * Recherche des entités en fonction de critères spécifiques.
     *
     * @param string $criteres Critères de recherche sous forme de tableau associatif.
     * @param int|null $limit Nombre maximum de résultats à retourner (optionnel).
     *
     * @return array Résultats trouvés correspondant aux critères, triés par ordre décroissant d'ID.
     */
    public function findByCriteres($etude, $limit = null, $user = null)
    {
        $query = $this->createQueryBuilder('e')
            ->where('e.etude = :etude')
            ->andWhere('e.etat != 5')
            ->andWhere('(e.masque IS NULL OR e.masque <> 1)')
            ->setParameter('etude', $etude)
            ->orderBy('e.created_at', 'DESC')
            ->setMaxResults($limit);

        if ($user) {
            $query->andWhere('e.user = :user')
                ->setParameter('user', $user);
        }
        return $query->getQuery()->getResult();
    }

    /**
     * Recherche les consommations par utilisateur en fonction de l'étude et du mois.
     *
     * @param mixed $user L'utilisateur pour lequel récupérer les consommations.
     *
     * @return array Les résultats comprenant les consommations regroupées par étude et mois.
     */
    public function findConsoByEtudeMois($user)
    {

        return $this->createQueryBuilder('e')
            ->select(
                'e.created_at, 
                e.beneficiaire,
                e.reference_dossier,
                u.nom, u.prenom, 
                u.email,
                et.id as etude, 
                et.societe,  
                SUM(e.type) as quantite, 
                SUBSTRING(e.created_at, 3,5) as laDateCool'
            )
            ->join('e.user', 'u')
            ->join('e.etude', 'et')
            ->where('e.user = :user')
            ->setParameter('user', $user)
            ->groupBy('et.id, laDateCool') // On groupe par l'étude et par mois (laDateCool)
            ->orderBy('laDateCool', 'DESC') // On trie par la date de manière décroissante
            ->getQuery()
            ->getResult();
    }


    /**
     * Récupère les consommations basées sur l'étude, le mois, une date de début et une date de fin.
     *
     * @param Etude $etude L'étude pour laquelle les consommations sont recherchées.
     * @param \DateTimeInterface $dateDebut La date de début de la période.
     * @param \DateTimeInterface $dateFin La date de fin de la période.
     *
     * @return array Retourne un tableau de résultats contenant les consommations groupées par étude et mois.
     */
    public function findConsoByEtudeMoisDateDebutDateFin($etude, $dateDebut, $dateFin)
    {
        return $this->createQueryBuilder('e')
            ->select(
                'e.created_at, 
                e.beneficiaire,
                e.reference_dossier,
                u.nom, u.prenom, 
                u.email,
                et.id as etude, 
                et.societe,  
                SUM(e.type) as quantite, 
                SUBSTRING(e.created_at, 3,5) as laDateCool'
            )
            ->join('e.user', 'u')
            ->join('e.etude', 'et')
            ->where('e.etude = :etude')
            ->andWhere('e.created_at BETWEEN :debut AND :fin')
            ->setParameter('etude', $etude)
            ->setParameter('debut', $dateDebut)
            ->setParameter('fin', $dateFin)
            ->groupBy('et.id, laDateCool') // On groupe par l'étude et par mois (laDateCool)
            ->orderBy('laDateCool', 'DESC') // On trie par la date de manière décroissante
            ->getQuery()
            ->getResult();


    }


    /**
     * Recherche les enregistrements dont la date de génération plus six mois
     * est inférieure à une date limite spécifiée.
     *
     * @param \DateTimeInterface|string $dateLimite La date limite pour la comparaison.
     *
     * @return array Retourne un tableau des résultats correspondant aux critères.
     */
    public function findByDateGeneration($dateLimite): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere("DATE_ADD(e.generated_at,6, 'MONTH') < :date")
            ->setParameter('date', $dateLimite)
            ->orderBy('e.id', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }
}
