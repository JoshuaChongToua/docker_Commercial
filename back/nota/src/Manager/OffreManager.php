<?php

namespace App\Manager;


use App\Entity\Abonnement;
use App\Entity\Etude;
use App\Entity\Offre;
use App\Entity\StatutPaiement;
use App\Service\Tools;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;

use Psr\Log\LoggerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class OffreManager
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface        $logger,
        private readonly Tools                  $tools
    ) {}


    /**
     * Ajoute une nouvelle offre à la base de données.
     *
     * @param array $infosAchat Tableau contenant les informations d'achat, incluant :
     *                          - 'typeAchat' (string) : Le type d'achat.
     *                          - 'quantite' (int) : Le nombre de crédits.
     *                          - 'montantHT' (float) : Le montant hors taxes.
     *                          - 'debutAbo' (string) : La date de début de l'abonnement (format compatible avec DateTimeImmutable).
     * @param Etude $etude L'entité Etude associée à l'offre.
     *
     * @return Offre|bool Retourne l'entité Offre créée en cas de succès, ou false en cas d'échec.
     *
     * @throws \Exception Enregistre une erreur dans le logger en cas d'exception.
     */
    public function addOffre(array $infosAchat, Etude $etude): Offre|bool
    {
        try {
            $timezoneParis = new \DateTimeZone('Europe/Paris');

            $date_debut_offre = (new \DateTimeImmutable('now'))->setTimezone($timezoneParis);
            $date_fin_offre = (new \DateTimeImmutable('now'))->setTimezone($timezoneParis);
            $date_debut_abonnement = (new \DateTimeImmutable($infosAchat['debutAbo']))->setTimezone($timezoneParis);
            $duree_engagement = $data['duree_engagement'] ?? null;

            $newOffre = new Offre();
            $newOffre
                ->setEtude($etude)
                ->setType($infosAchat['typeAchat'])
                ->setNbCredit($infosAchat['quantite'])
                ->setPrixHT($infosAchat['montantHT'])
                ->setCreatedAt($date_debut_offre)
                ->setExpiredAt($date_fin_offre)
                ->setDebutAbo($date_debut_abonnement)
                ->setDureeEngagement($duree_engagement)
                ->setOffreNationale(false)
                ->setEtat(0);
            $this->em->persist($newOffre);
            $this->em->flush();
            return $newOffre;
        } catch (\Exception $e) {
            $this->logger->error($e->getMessage());
            return false;
        }
    }
}
