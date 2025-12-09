<?php

namespace App\Manager;

use App\Dto\CommentaireDTO;
use App\Entity\Commentaire;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

class CommentaireManager
{

    public function  __construct(private readonly EntityManagerInterface $em,) {}


    /**
     * Crée un nouveau commentaire à partir des données fournies par un CommentaireDTO.
     *
     * @param CommentaireDTO $commentaireDTO Objet DTO contenant les données du commentaire à créer.
     *
     * @return array
     */
    public function createCommentaire(CommentaireDTO $commentaireDTO)
    {
        $newCommentaire = new Commentaire();

        try {
            $newCommentaire->setSujet($commentaireDTO->sujet)
                ->setCategorie($commentaireDTO->categorie)
                ->setCommentaire($commentaireDTO->commentaire)
                ->setCreePar($commentaireDTO->cree_par)
                ->setIdClient($commentaireDTO->id_client)
                ->setPlateformeClient($commentaireDTO->plateforme_client_id)
                ->setCreatedAt($commentaireDTO->created_at)
                ->setUpdatedAt($commentaireDTO->created_at)
                ->setMasquer($commentaireDTO->masquer)
                ->setProspect($commentaireDTO->prospect);


            $this->em->persist($newCommentaire);
            $this->em->flush();
            return ['success' => 1];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }


    /**
     * Met à jour les propriétés d'un commentaire existant en fonction des données fournies, puis sauvegarde les modifications dans la base de données.
     *
     * @param Commentaire $commentaireToEdit L'entité du commentaire à mettre à jour.
     * @param CommentaireDTO $commentaireDTO L'objet DTO contenant les nouvelles données pour le commentaire, y compris le sujet, la catégorie, le contenu et la date de mise à jour.
     *
     * @return array
     */
    public function updateCommentaire(Commentaire $commentaireToEdit, CommentaireDTO $commentaireDTO)
    {
        try {
            $commentaireToEdit->setSujet($commentaireDTO->sujet);
            $commentaireToEdit->setCategorie($commentaireDTO->categorie);
            $commentaireToEdit->setCommentaire($commentaireDTO->commentaire);
            $commentaireToEdit->setUpdatedAt($commentaireDTO->updated_at);

            $this->em->persist($commentaireToEdit);
            $this->em->flush();
            return ['success' => 1];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }


}
