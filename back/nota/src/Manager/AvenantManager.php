<?php

namespace App\Manager;


use App\Entity\Abonnement;
use App\Entity\Avenant;
use App\Service\Tools;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;


class AvenantManager
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface        $logger,
        private readonly Tools $tools,

    )
    {
    }

    /**
     * Ajoute un avenant à un abonnement existant.
     *
     * @param array $infosAbonnement Tableau contenant les informations nécessaires pour créer l'avenant (iban, bic, moyen de paiement, etc.).
     * @param Abonnement $abonnement Instance de l'abonnement auquel l'avenant doit être rattaché.
     *
     * @return Avenant|bool Retourne l'instance de l'avenant créé en cas de succès, ou false en cas d'échec.
     *
     * @throws \Exception Enregistre une erreur dans les logs si une exception est levée lors de la création ou de la sauvegarde de l'avenant.
     */
    public function addAvenant(array $infosAbonnement, Abonnement $abonnement): Avenant|bool
    {

        $newAvenant = new Avenant();
        try {
            $newAvenant->setAbonnement($abonnement)
                ->setIban($this->tools->cleanString($infosAbonnement['iban']))
                ->setBic($infosAbonnement['bic'])
                ->setCreatedAt(new \DateTimeImmutable())
                ->setMoyenPaiement($infosAbonnement['moyenPaiement']);
            $this->em->persist($newAvenant);
            $this->em->flush();
            return $newAvenant;
        } catch (\Exception $e) {
            $this->logger->error("Error ajout de l'avenant ", ['error' => $e->getMessage()]);
            return false;
        }
    }
}
