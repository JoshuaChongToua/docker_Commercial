<?php

namespace App\Repository;

use App\Entity\Prospect;
use App\Entity\StatutProspect;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Prospect>
 */
class ProspectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Prospect::class);
    }

    /**
     * @return Prospect[] Returns an array of Prospect objects
     */
    public function countByStatus($departements): array
    {
        $qb = $this->createQueryBuilder('p')
            ->select('statut.nom, statut.id, COUNT(p.id) as nb')
            ->join('p.statut', 'statut');

        $orX = $qb->expr()->orX();

        foreach ($departements as $i => $dep) {
            $orX->add($qb->expr()->like('p.cp', ':dep'.$i));
            $qb->setParameter('dep'.$i, $dep.'%');
        }

        $qb->where($orX)
            ->andWhere('p.masque = 0')
            ->groupBy('statut.id')
        ->orderBy('statut.id', 'ASC');


        return $qb->getQuery()->getResult();
    }
    

    public function findBySecteur($departements, $statutProspect){

        $qb = $this->createQueryBuilder('p');
        $orX = $qb->expr()->orX();

        foreach ($departements as $index => $dep) {
            $orX->add($qb->expr()->like('p.cp', ':dep' . $index));
            $qb->setParameter('dep' . $index, $dep . '%');
        }

        $qb->where($orX);
        $qb->andWhere('p.statut = :statutProspect');
        $qb->andWhere('p.masque = 0');
        $qb->setParameter('statutProspect', $statutProspect);
        $query = $qb->getQuery();
        return $query->getResult();
    }

    public function findProspectsByCriteres(mixed $data)
    {

        $qb = $this->createQueryBuilder('p');
        $orX = $qb->expr()->orX();


        if(isset($data['departements'])){
            foreach ($data['departements'] as $index => $dep) {
                $orX->add($qb->expr()->like('p.cp', ':dep' . $index));
                $qb->setParameter('dep' . $index, $dep . '%');
            }
        }
        $qb->where($orX)
        ->andWhere('p.masque = 0');

        
        if(isset($data['plateforme'])){
            $qb->andWhere('p.plateforme = :plateforme');
            $qb->setParameter('plateforme', $data['plateforme']);
        }

        if(isset($data['statuts'])){
            $qb->andWhere('p.statut = :statutProspect');
            $qb->setParameter('statutProspect', $data['statuts']);
        }

        if(isset($data['activites'])){
            $qb->andWhere('p.activite = :activite');
            $qb->setParameter('activite', $data['activites']);
        }

        $query = $qb->getQuery();
        return $query->getResult();

    }


}
