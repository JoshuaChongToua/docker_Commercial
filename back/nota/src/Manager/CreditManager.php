<?php

namespace App\Manager;


use App\Entity\Credit;
use App\Entity\Facture;
use App\Repository\CreditRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class CreditManager
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface        $logger,
        private readonly CreditRepository       $creditRepository
    ) {}


    /**
     * Ajoute des crédits à une étude à partir des informations d'une facture.
     *
     * Cette méthode utilise les informations d'une facture pour déterminer la quantité
     * de crédits à ajouter à l'étude concernée. Les crédits sont calculés en fonction
     * de l'offre ou de la prestation associée. Si l'étude dispose déjà de crédits,
     * le solde est mis à jour. Sinon, un nouveau crédit est créé pour l'étude.
     *
     * En cas de type 'ABONNEMENTSP', le traitement vérifie si la date de création
     * de l'abonnement diffère de la date de début pour ajuster les crédits.
     *
     * Un message de journalisation est écrit après la mise à jour des crédits
     * ou en cas d'erreur lors de la persistance des données.
     *
     * @param Facture $fact La facture utilisée pour le calcul et l'attribution des crédits.
     * @return bool Retourne true si les crédits ont été ajoutés avec succès, false en cas d'erreur.
     */
    public function addCreditsEtude(Facture $fact)
    {
        $quantiteCredits = $fact->getPrestation() == NULL ? $fact->getOffre()->getNbCredit() : $fact->getPrestation()->getNbCredits();
        $creditsEtude = $this->creditRepository->findOneBy(['etude' => $fact->getEtude()]);

        if ($fact->getType() == 'ABONNEMENTSP') {

            $creationAbo = $fact->getAbonnement()->getCreatedAt();
            $debutAbo = $fact->getAbonnement()->getDateDebut();
            if ($creationAbo != $debutAbo) {
                $quantiteCredits == 0;
            }
        }
        if ($creditsEtude) {
            $solde = max($creditsEtude->getSolde(), 0);
            $creditsEtude->setSoldeDernierAchat($solde + $quantiteCredits);
            $creditsEtude->setSolde($solde + $quantiteCredits);
        } else {

            $creditsEtude = new Credit();
            $creditsEtude->setEtude($fact->getEtude());
            $creditsEtude->setSoldeDernierAchat($quantiteCredits);
            $creditsEtude->setSolde($quantiteCredits);
        }
        $creditsEtude->setOffert(0);
        try {

            $this->em->persist($creditsEtude);
            $this->em->flush();
            $this->logger->info('Compte crédité avec success : ', ['facture' => $fact->getId()]);
            return true;
        } catch (\Exception $e) {
            $this->logger->error('Error ajout crédits facture ' . $fact->getId() . ' : ', [$e->getMessage()]);
            return false;
        }
    }
}
