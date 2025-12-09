<?php

namespace App\Manager;

use App\Dto\AlerteDTO;
use App\Entity\Alerte;
use Doctrine\ORM\EntityManagerInterface;

class AlerteManager
{

    public function  __construct(private readonly EntityManagerInterface $em) {}


    /**
     * Crée une nouvelle alerte à partir des données fournies via un DTO.
     *
     * @param AlerteDTO $alerteDTO Objet contenant les données de l'alerte à créer.
     *
     * @return array
     *
     * @throws \Exception Si une erreur se produit lors de la persistance dans la base de données.
     */
    public function createAlerte(AlerteDTO $alerteDTO)
    {
        $newAlerte = new Alerte();
        try {
            $newAlerte->setSujet($alerteDTO->sujet)
                ->setCategorie($alerteDTO->categorie)
                ->setCommentaire($alerteDTO->commentaire)
                ->setDateDebut(\DateTime::createFromFormat('Y-m-d\TH:i', $alerteDTO->date_debut . 'T23:59'))
                ->setEtat(false)
                ->setCreePar($alerteDTO->cree_par)
                ->setIdClient($alerteDTO->id_client)
                ->setPlateformeClient($alerteDTO->plateforme_client_id)
                ->setTraitePar(null)
                ->setCreatedAt($alerteDTO->created_at)
                ->setUpdatedAt($alerteDTO->created_at)
                ->setMasquer($alerteDTO->masquer)
                ->setProspect($alerteDTO->prospect);

            $this->em->persist($newAlerte);
            $this->em->flush();
            return ['success' => 1];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Met à jour une alerte existante avec les informations fournies par un DTO.
     *
     * @param Alerte $alerteToEdit L'alerte à modifier.
     * @param AlerteDTO $alerteDTO Les nouvelles données pour l'alerte.
     *
     * @return array
     */
    public function updateAlerte(Alerte $alerteToEdit, AlerteDTO $alerteDTO)
    {
        try {
            $alerteToEdit->setSujet($alerteDTO->sujet);
            $alerteToEdit->setCategorie($alerteDTO->categorie);
            $alerteToEdit->setCommentaire($alerteDTO->commentaire);
            $alerteToEdit->setDateDebut(\DateTime::createFromFormat('Y-m-d\TH:i', $alerteDTO->date_debut . 'T23:59'));
            $alerteToEdit->setUpdatedAt($alerteDTO->updated_at);
            $alerteToEdit->setMasquer($alerteDTO->masquer);

            $this->em->persist($alerteToEdit);
            $this->em->flush();
            return ['success' => 1];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Traite une alerte existante en mettant à jour son état, la personne qui l'a traitée
     * et la date de dernière mise à jour.
     *
     * @param Alerte $alerteToEdit L'alerte à modifier.
     * @param AlerteDTO $alerteDTO Les données de mise à jour pour l'alerte.
     *
     * @return array
     */
    public function traiteAlerte(Alerte $alerteToEdit, AlerteDTO $alerteDTO)
    {
        try {
            $alerteToEdit->setEtat(true);
            $alerteToEdit->setTraitePar($alerteDTO->traite_par);
            $alerteToEdit->setUpdatedAt($alerteDTO->updated_at);
            $this->em->persist($alerteToEdit);
            $this->em->flush();
            return ['success' => 1];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function reporterAlerte(Alerte $alerteToReport, AlerteDTO $alerteDTO)
    {
        try{
            $alerteToReport->setDateReport($alerteDTO->date_report);
            $alerteToReport->setUpdatedAt(new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris')));
            $alerteToReport->setReportePar($alerteDTO->reporte_par);
            $this->em->flush();
            return $alerteToReport;

        }catch (\Exception $e){
            return false;
        }
    }
}
