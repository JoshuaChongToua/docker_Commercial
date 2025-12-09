<?php

namespace App\Service;

use App\Entity\Etude;
use App\Entity\Facture;
use App\Entity\SuiviCredit;
use App\Entity\Tva;
use App\Repository\PrestationRepository;
use App\Repository\TvaRepository;
use App\Repository\TypeCreditRepository;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Response;

class GenereAchatPackCreditsService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly PrestationRepository   $prestationRepo,
        private readonly TvaRepository          $tvaRepo,
        private readonly TypeCreditRepository   $typeCreditRepo,
        private readonly LoggerInterface        $logger,
        private readonly Tools                  $tools
    )
    {
    }

    //Créer la facture, ajouter les credits à l'etude (maj solde et et solde au dernier achat) et mettre à jour le suivi credit
    //creation de la facture en BDD qui sera ensuite récupérée par le script de facturation pour etre générée en PDF, stockée sur AWS, et envoyée par mail

    function initProcess(Etude $etude, $packId)
    {
        $factureToSave = $this->creationFactureEnBdd($etude, $packId);
        //verifie que l'enregistrement de la ligne a bien été faite
        if ($factureToSave) {
            $creditAjoutes = $this->addCreditToEtude($etude, $packId);
            if ($creditAjoutes) {
                return true;
            } else {
                $this->logger->error("Une erreur s'est produite lors de l'ajout de credits");
                return false;
            }
        } else {
            $this->logger->error("Une erreur s'est produite lors de l'enregistrement de la facture");
            return false;
        }
    }

    /**
     * Crée une nouvelle facture en base de données pour une étude et un pack donné.
     *
     * Cette méthode génère une facture associée à une étude spécifique et met à jour les informations pertinentes
     * telles que le montant HT, le montant TTC basé sur le taux de TVA correspondant, et autres attributs nécessaires.
     * Si le processus échoue, une erreur est enregistrée dans les logs.
     *
     * @param Etude $etude L'étude pour laquelle la facture doit être créée.
     * @param int $packId L'identifiant du pack associé à la facture.
     *
     * @return bool Retourne true si la facture est correctement créée et persistée, sinon false en cas d'erreur.
     *
     * @throws Exception Si une erreur inattendue survient lors de la création ou la persistance de la facture.
     */
    function creationFactureEnBdd(Etude $etude, $packId): bool
    {

        $prestation = $this->prestationRepo->find($packId);

        if ($etude->getCpFacturation()) {
            $tauxTva = $this->tvaRepo->findByCodePostal((string)$etude->getCpFacturation());
        } else {
            $tauxTva = $this->tvaRepo->findByCodePostal((string)$etude->getCp());
        }
        $newFact = new Facture();

        try {
            $newFact
                ->setEtude($etude)
                ->setAbonnement(null)
                ->setCreatedAt(new \DateTimeImmutable())
                ->setPaye(false)
                ->setEtat(0)
                ->setNumero($this->tools->generateNumFacture('PACK'))
                ->setMontantHT($prestation->getPrixHT())
//                ->setMontantTTC(($prestation->getPrixHT() * (1 + ($tauxTva->getTaux()/100))) ?? ($prestation->getPrixHT() * 1.2))
                ->setType('PACK')
                ->setPrestation($this->prestationRepo->find($packId))
                ->setOffre(null)
                ->setExportSage(false)
                ->setNotificationFinPack(false)
                ->setMoyenPaiement('VIREMENT')
                ->setDateEcheance(new \DateTimeImmutable());


            if ($tauxTva instanceof Tva) {
                $newFact->setMontantTTC($prestation->getPrixHT() * (1 + ($tauxTva->getTaux() / 100)));
            } else {
                $newFact->setMontantTTC($prestation->getPrixHT() * 1.2);
            }

            $this->em->persist($newFact);
            $this->em->flush();

            return true;

        } catch (Exception $e) {
            $this->logger->error($e->getMessage());
            return false;
        }
    }

    /**
     * Ajoute des crédits à une étude en mettant à jour le solde des crédits et en enregistrant un suivi des crédits.
     *
     * @param Etude $etude Objet représentant l'étude à laquelle les crédits seront ajoutés.
     * @param mixed $packId Identifiant du pack de crédits à utiliser.
     *
     * @return bool Retourne true si les crédits ont été ajoutés avec succès, sinon false en cas d'erreur.
     */
    function addCreditToEtude(Etude $etude, $packId): bool
    {
        //On ajoute le suivi des crédits
        $suiviCredit = new SuiviCredit();
        $typeCredit = $this->typeCreditRepo->findOneBy(['libelle' => 'pack_credits']);
        $prestation = $this->prestationRepo->find($packId);
        $nbCredits = $prestation->getNbCredits();

        if (!$typeCredit) {
            $this->logger->error('type crédit introuvable');
            return false;
        }

        try {
            $suiviCredit
                ->setEtude($etude)
                ->setErp(null)
                ->setTypeCredit($typeCredit)
                ->setNbCredit($nbCredits)
                ->setLibelle('generation depuis commercial')
                ->setCreatedAt(new \DateTimeImmutable());
            $this->em->persist($suiviCredit);
            //On met a jour le solde
            $creditEtude = $etude->getCredit();
            $creditEtude->setSoldeDernierAchat($creditEtude->getSolde() + $nbCredits);
            $creditEtude->setSolde($creditEtude->getSolde() + $nbCredits);

            $this->em->flush();
            return true;
        } catch (Exception $e) {
            $this->logger->error($e->getMessage());
            return false;
        }

    }

}