<?php

namespace App\Manager;

use App\Dto\RendezVousDTO;
use App\Entity\RendezVous;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;

class RendezVousManager
{

    public function  __construct(private readonly EntityManagerInterface $em, private UserRepository $userRepository) {}


    /**
     * Crée un nouveau rendez-vous à partir des données fournies via un DTO.
     *
     * @param RendezVousDTO $rendezVousDTO Objet contenant les données du rendez-vous à créer.
     *
     * @return array
     *
     * @throws \Exception Si une erreur se produit lors de la persistance dans la base de données.
     */
    public function createRendezVous(RendezVousDTO $rendezVousDTO)
    {
        $newRendezVous = new RendezVous();
        $attribue_a = $this->userRepository->findOneBy(['username' => $rendezVousDTO->attribue_a]);

//        if ($rendezVousDTO->date) {
//            $dateString = $rendezVousDTO->date;
//            $dateObject = $dateString ? \DateTime::createFromFormat('Y-m-d\TH:i', $dateString) : null;
//        } else {
//            $dateObject = $rendezVousDTO->date;
//        }

        try {
            $newRendezVous->setSujet($rendezVousDTO->sujet)
                ->setCategorie($rendezVousDTO->categorie)
                ->setCommentaire($rendezVousDTO->commentaire)
                ->setDateDebut(\DateTime::createFromFormat('Y-m-d\TH:i', $rendezVousDTO->date_debut, new \DateTimeZone('Europe/Paris')))
                ->setDateFin(\DateTime::createFromFormat('Y-m-d\TH:i', $rendezVousDTO->date_fin, new \DateTimeZone('Europe/Paris')))
                ->setEtat(false)
                ->setCreePar($rendezVousDTO->cree_par)
                ->setIdClient($rendezVousDTO->id_client)
                ->setPlateformeClient($rendezVousDTO->plateforme_client_id)
                ->setCreatedAt($rendezVousDTO->created_at)
                ->setUpdatedAt($rendezVousDTO->created_at)
                ->setAttribueA($attribue_a)
                ->setEmailClient($rendezVousDTO->email_client)
                ->setMasquer(false)
                ->setProspect($rendezVousDTO->prospect);
            $this->em->persist($newRendezVous);
            $this->em->flush();
            return ['success' => 1];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Met à jour un rendez-vous avec les informations fournies par un DTO.
     *
     * @param RendezVous $rendezVousToEdit le rendez-vous à modifier.
     * @param RendezVousDTO $rendezVousDTO Les nouvelles données pour le rendez-vous.
     *
     * @return array
     */
    public function updateRendezVous(RendezVous $rendezVousToEdit, RendezVousDTO $rendezVousDTO)
    {
        $attribue_a = $this->userRepository->findOneBy(['username' => $rendezVousDTO->attribue_a]);
        try {
            $rendezVousToEdit->setSujet($rendezVousDTO->sujet);
            $rendezVousToEdit->setCategorie($rendezVousDTO->categorie);
            $rendezVousToEdit->setCommentaire($rendezVousDTO->commentaire);
            $rendezVousToEdit->setDateDebut(\DateTime::createFromFormat('Y-m-d\TH:i', $rendezVousDTO->date_debut));
            $rendezVousToEdit->setDateFin(\DateTime::createFromFormat('Y-m-d\TH:i', $rendezVousDTO->date_fin));
            $rendezVousToEdit->setUpdatedAt($rendezVousDTO->updated_at);
            $rendezVousToEdit->setMasquer($rendezVousDTO->masquer);
            $rendezVousToEdit->setAttribueA($attribue_a);

            $this->em->persist($rendezVousToEdit);
            $this->em->flush();
            return ['success' => 1];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Traite un rendez-vous existant en mettant à jour son état et la date de dernière mise à jour.
     *
     * @param RendezVous $rendezVousToEdit Le rendez-vous à modifier.
     * @param RendezVousDTO $rendezVousDTO Les données de mise à jour pour le rendez-vous.
     *
     * @return array
     */
    public function traiteRendezVous(RendezVous $rendezVousToEdit, RendezVousDTO $rendezVousDTO)
    {
        try {
            $rendezVousToEdit->setEtat($rendezVousDTO->etat);
            $rendezVousToEdit->setUpdatedAt($rendezVousDTO->updated_at);
            $this->em->persist($rendezVousToEdit);
            $this->em->flush();
            return ['success' => 1];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
}
