<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 *
 * @method User|null find($id, $lockMode = null, $lockVersion = null)
 * @method User|null findOneBy(array $criteria, array $orderBy = null)
 * @method User[]    findAll()
 * @method User[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Met à jour le mot de passe haché de l'utilisateur.
     *
     * @param PasswordAuthenticatedUserInterface $user L'utilisateur dont le mot de passe doit être mis à jour.
     * @param string $newHashedPassword Le nouveau mot de passe haché.
     *
     * @throws UnsupportedUserException Si l'utilisateur fourni n'est pas une instance de la classe User.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    /**
     * Méthode pour trouver un utilisateur par son champ crpcen.
     *
     * @param mixed $value La valeur du champ crpcen à rechercher.
     *
     * @return array Retourne un tableau d'objets utilisateur correspondant au critère spécifié.
     */
    public function findByCrpcen($value): array
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.crpcen = :val')
            ->setParameter('val', $value)
            ->orderBy('u.id', 'ASC')
            ->setMaxResults(1)
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * @method User[] findByEtudeId($etudeId, $userId)
     *
     * Méthode pour récupérer les utilisateurs associés à une étude spécifique,
     * en excluant un utilisateur en particulier identifié par son ID.
     *
     * @param int $etudeId Identifiant de l'étude.
     * @param int $userId Identifiant de l'utilisateur à exclure des résultats.
     *
     * @return User[] Tableau d'objets User correspondant aux critères donnés.
     */
    public function findByEtudeId($etudeId, $userId): array
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.etude = :etudeId')
            ->andWhere('u.id != :userId') // Exclut l'utilisateur avec l'id $userId
            ->setParameter('etudeId', $etudeId)
            ->setParameter('userId', $userId)
            ->orderBy('u.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les utilisateurs associés à une étude spécifique qui ont des ERPs créés
     * dans une période donnée.
     *
     * @param int $etudeId L'identifiant de l'étude.
     * @param \DateTime|string $start La date de début de la période (format DateTime ou chaîne).
     * @param \DateTime|string $end La date de fin de la période (format DateTime ou chaîne).
     *
     * @return array Retourne un tableau d'utilisateurs ayant des ERPs dans la période spécifiée.
     *
     * Cette méthode effectue une jointure entre les utilisateurs et leurs études, ainsi qu'une
     * jointure à gauche avec leurs ERPs, en filtrant les ERPs créés entre les dates spécifiées.
     * Les doublons sont évités en regroupant les résultats par l'identifiant de l'utilisateur.
     */
    public function findUsersWithErpInPeriod(int $etudeId,  $start,  $end): array
    {
        return $this->createQueryBuilder('u')
            ->join('u.etude', 'e')
            ->leftJoin('u.erps', 'erp', 'WITH', 'erp.created_at BETWEEN :start AND :end')
            ->where('e.id = :etudeId')
            ->andWhere('erp.id IS NOT NULL')
            ->setParameter('etudeId', $etudeId)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->groupBy('u.id')  // Évite les doublons si un user a plusieurs ERPs
            ->getQuery()
            ->getResult();
    }


    //    public function findOneBySomeField($value): ?User
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    /**
     * Effectue une recherche avancée basée sur plusieurs critères optionnels.
     *
     * @param string|null $nom    Le nom à rechercher.
     * @param string|null $prenom Le prénom à rechercher.
     * @param string|null $email  L'email à rechercher.
     *
     * @return array Résultats de la recherche sous forme d'un tableau d'utilisateurs.
     */

    public function rechercheAvancee(string|null $nom, string|null $prenom, string|null $email)
    {
        $query = $this->createQueryBuilder('u');

        if ($nom) {
            $query->where('u.nom LIKE :nom');
            $query->setParameter('nom', '%' . $nom . '%');
        }

        if ($prenom) {
            $query->andWhere('u.prenom LIKE :prenom');
            $query->setParameter('prenom', '%' . $prenom . '%');
        }

        if ($email) {
            $query->andWhere('u.email LIKE :email');
            $query->setParameter('email', '%' . $email . '%');
        }

        return $query->getQuery()->getResult();
    }
}
