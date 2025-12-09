<?php

namespace App\Manager;


use App\Entity\Etude;
use App\Entity\StatutPaiement;
use App\Service\Tools;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class StatutPaiementManager
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface        $logger,
        private readonly Tools                  $tools
    ) {}


    /**
     * Ajoute un nouveau statut de paiement pour une étude donnée.
     *
     * @param array $infosAchat Tableau contenant les informations de l'achat :
     *                          - 'montantHT' (float) : Le montant hors taxes.
     *                          - 'typeAchat' (string) : Le type d'achat (ex : 'Abonnement', 'AbonnementSP', etc.).
     *                          - 'moyenPaiement' (string) : Le moyen de paiement (ex : 'PRELEVEMENT', 'CARTE', etc.).
     *                          - 'iban' (string, optionnel) : L'IBAN pour les abonnements.
     *                          - 'bic' (string, optionnel) : Le BIC pour les abonnements.
     *                          - 'titulaire' (string, optionnel) : Le titulaire du compte pour les abonnements.
     * @param Etude $etude L'entité de l'étude associée au statut de paiement.
     *
     * @return StatutPaiement|bool Retourne l'entité StatutPaiement créée en cas de succès, ou false en cas d'erreur.
     *
     * @throws \Exception Enregistre une erreur dans le logger en cas d'exception.
     */
    public function addStatutPaiement(array $infosAchat, Etude $etude): StatutPaiement|bool
    {
        try {
            $newDevis = new StatutPaiement();
            $newDevis->setStatut(0);
            $newDevis->setCreatedAt(new \DateTimeImmutable());
            $newDevis->setEtude($etude);
            $newDevis->setPrixHt($infosAchat['montantHT']);
            $newDevis->setType($infosAchat['typeAchat']);
            $newDevis->setMoyenPaiement(strtoupper($infosAchat['moyenPaiement']));
            $newDevis->setUser($this->tools->getSuperAdminOfEtude($etude));

            if ($infosAchat['typeAchat'] == 'ABONNEMENT' || $infosAchat['typeAchat'] == 'ABONNEMENTSP') {
                $newDevis->setIban($this->tools->cleanString($infosAchat['iban']));
                $newDevis->setBic($infosAchat['bic']);
                $newDevis->setTitulaireCompte($infosAchat['titulaire']);
                if (strtoupper($infosAchat['moyenPaiement']) == 'PRELEVEMENT') {
                    $newDevis->setStatut(1);
                }
            }
            $this->em->persist($newDevis);
            $this->em->flush();

            return $newDevis;
        } catch (\Exception $e) {
            $this->logger->error($e->getMessage());
            return false;
        }
    }
}
