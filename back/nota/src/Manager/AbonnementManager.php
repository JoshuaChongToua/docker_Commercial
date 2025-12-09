<?php

namespace App\Manager;


use App\Entity\Abonnement;
use App\Entity\Etude;
use App\Entity\StatutPaiement;
use App\Service\Tools;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;

use Psr\Log\LoggerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AbonnementManager
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface        $logger,

    )
    {
    }

    /**
     * Ajoute un nouvel abonnement à partir des informations d'achat fournies.
     *
     * @param array $infosAchat Informations relatives à l'achat, incluant la durée d'engagement, la quantité et la date de début.
     * @param StatutPaiement $devis Instance du statut de paiement contenant des informations liées à l'étude et au type.
     *
     * @return Abonnement|bool Retourne l'objet Abonnement créé en cas de succès, ou false en cas d'échec.
     *
     * @throws \Exception Si une erreur se produit lors de la persistance ou de la configuration de l'abonnement.
     */
    public function addAbonnementAchat(array $infosAchat, StatutPaiement $devis): Abonnement|bool
    {

        $newAbo = new Abonnement();

        try {
            $newAbo->setContratSigne(0)
                ->setEtat(0)
                ->setDureeEngagement($infosAchat['engagement'])
                ->setNbCredits($infosAchat['quantite'])
                ->setDateProchaineFacture(new \DateTimeImmutable('first day of next month midnight'))
                ->setDateCloture(null)
                ->setCreatedAt(new \DateTimeImmutable('now'))
                ->setPrixHt($devis->getPrixHt())
                ->setDateDebut(new DateTimeImmutable($infosAchat['debutAbo']))
                ->setSepa(1)
                ->setEtude($devis->getEtude())
                ->setStatutPaiement($devis);

            if ($devis->getType() == 'ABONNEMENTSP' && $infosAchat['debutAbo'] != 'now') {
                $newAbo->setDateProchaineFacture(new DateTimeImmutable($infosAchat['debutAbo']));
                $newAbo->setDateCloture(null);
            }
            $this->em->persist($newAbo);
            $this->em->flush();
            $this->logger->warning('Abonnement ajoutée ', ['idAbo ' => $newAbo->getId()]);
            return $newAbo;
        } catch (\Exception $e) {
            $this->logger->error('Error ajout abonnement', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Met à jour un abonnement existant avec les données fournies.
     *
     * @param Abonnement $abonnement Instance de l'abonnement à mettre à jour.
     * @param array $data Tableau contenant les champs à modifier et leurs nouvelles valeurs.
     *
     * @return void
     *
     * @throws \InvalidArgumentException Si un champ fourni n'est pas autorisé ou inexistant.
     */
    public function updateAbonnement(Abonnement $abonnement, array $data): void
    {
        // Liste des champs autorisés à être modifiés
        $allowedFields = ['etat',  'DateProchaineFacture','dateCloture', 'sepa'];

        foreach ($data as $field => $value) {
            if (!in_array($field, $allowedFields)) {
                continue;
            }
            $setter = 'set' . ucfirst($field);
            if (method_exists($abonnement, $setter)) {
                $abonnement->$setter($value);
            } else {
                throw new \InvalidArgumentException(sprintf('Le champ "%s" n\'existe pas ou n\'est pas modifiable', $field));
            }
        }
        $this->em->persist($abonnement);
        $this->em->flush();

    }

    public function cloturerAbonnement(Abonnement $abonnement, $date_cloture)
    {

        $timezoneParis = new \DateTimeZone('Europe/Paris');
        try{
            $abonnement->setDateCloture((new DateTimeImmutable($date_cloture))->setTimezone($timezoneParis));
            $this->em->flush();
            return ['success' => true];
        }catch (\Exception $e){
            return ['error' => $e->getMessage()];
        }

    }
}
