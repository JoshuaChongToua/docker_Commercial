<?php

namespace App\Manager;

use App\Entity\Erp;
use App\Entity\Facture;
use App\Entity\SuiviCredit;
use App\Repository\TypeCreditRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;


class SuiviCreditManager
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface        $logger,
        private readonly TypeCreditRepository   $typeCreditRepo,
    )
    {
    }

    /**
     * Ajoute un nouvel enregistrement de suivi de crédit.
     *
     * @param Facture $fact
     * @param string $libelle Le libellé du suivi de crédit.
     * @param Erp|null $erp L'ERP associé (optionnel).
     *
     * @return bool Retourne `true` si l'opération réussit, sinon `false`.
     */
        public function addNewSuiviCredit(Facture $fact, string $libelle, ?Erp $erp): bool
        {
            try {
                $type = match ($fact->getType()) {
                    'PACK', 'PACKSP' => 'pack_credits',
                    'ABONNEMENT', 'ABONNEMENTSP' => 'abonnement',
                    default => $fact->getType(),
                };
                $typeFact = $this->typeCreditRepo->findOneBy(['libelle' => strtolower($type)]);
                $nbCredits = match (true) {
                    $fact->getPrestation() !== null => $fact->getPrestation()->getNbCredits(),
                    $fact->getOffre() !== null => $fact->getOffre()->getNbCredit(),
                    default => throw new \RuntimeException('Aucune source de crédits disponible'),
                };
                $newSuiviCredit = (new SuiviCredit())
                    ->setEtude($fact->getEtude())
                    ->setErp($erp)
                    ->setTypeCredit($typeFact)
                    ->setNbCredit($nbCredits)
                    ->setLibelle($libelle)
                    ->setCreatedAt(new \DateTimeImmutable());
                $this->em->persist($newSuiviCredit);
                $this->em->flush();
                $this->logger->info('Ajout ligne de suivi crédit avec success : ', ['facture' => $fact->getId()]);
                return true;
            } catch (\Error $e) {
                $this->logger->error($e->getMessage());
                return false;
            }
        }

}
