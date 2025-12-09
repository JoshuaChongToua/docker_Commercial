<?php

namespace App\Manager;

use App\Dto\FactureDTO;
use App\Entity\Abonnement;

use App\Entity\Etude;
use App\Entity\Facture;
use App\Entity\Offre;
use App\Entity\Prestation;
use App\Entity\StatutPaiement;
use App\Service\Tools;
use DateTimeZone;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class FactureManager
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly ValidatorInterface     $validator,
        private readonly LoggerInterface        $logger,
        private readonly Tools                  $tools
    )
    {
    }

    /**
     * Ajoute une nouvelle facture d'achat dans le système.
     *
     * Cette méthode crée un objet DTO pour représenter les données de la facture,
     * effectue une validation des données via un validateur, et enregistre une
     * nouvelle entité Facture en base de données si toutes les validations sont
     * passées avec succès.
     *
     * @param float $montantTTC Montant total TTC de la facture.
     * @param string $paiementMethod Méthode de paiement utilisée pour la facture.
     * @param StatutPaiement $devis Statut de paiement associé à la facture.
     * @param Prestation|Offre $prestaId Identifiant de la prestation ou de l'offre associée.
     * @param Abonnement|null $abo Objet abonnement lié à la facture, si applicable.
     *
     * @return bool Retourne true si la facture a été ajoutée avec succès, false sinon.
     *
     * @throws \Exception Si une erreur se produit lors de la persistance de la facture.
     */
    public function addFactureAchat(float $montantTTC, StatutPaiement $devis, Prestation|Offre $prestaId, ?Abonnement $abo): Facture | bool
    {

        $factureDTO = new FactureDTO();
        $factureDTO->numero = $this->tools->generateNumFacture($devis->getType());
        $factureDTO->moyen_paiement = $devis->getMoyenPaiement();
        $factureDTO->montantHT = $devis->getPrixHt();
        $factureDTO->montantTTC = $montantTTC;
        $factureDTO->created_at = new \DateTimeImmutable();
        $factureDTO->type = strtoupper($devis->getType());
        $factureDTO->etude = $devis->getEtude();
        $errors = $this->validator->validate($factureDTO);
        $validationResult = $this->tools->handleValidationErrors($errors);

        if ($validationResult) {
            $this->logger->info('Erreurs DTO', ['erreurs' => $validationResult]);
            return false;
        }
        $newFact = new Facture();
        try {
            $newFact->setNumero($factureDTO->numero);
            $newFact->setMoyenPaiement($factureDTO->moyen_paiement);
            if ($factureDTO->moyen_paiement == "CB"){
                $newFact->setPaye(1);
            }else{
                $newFact->setPaye(0);
            }
            $newFact->setMontantHT($devis->getPrixHt());
            $newFact->setMontantTTC($montantTTC);
            $newFact->setExportSage(0);
            $newFact->setCreatedAt(new \DateTimeImmutable('now', new DateTimezone('Europe/Paris')));
            $newFact->setType(strtoupper($devis->getType()));
            $newFact->setEtude($devis->getEtude());
            $newFact->setEtat(0);
            $newFact->setStatutPaiement($devis);
            $newFact->setAbonnement($abo);
            $newFact->setDateEcheance($newFact->getCreatedAt());
            if ($devis->getType() == 'ABONNEMENTSP' || $devis->getType() == 'PACKSP') {
                $newFact->setOffre($prestaId);
            } else {
                $newFact->setPrestation($prestaId);
            }
            if ($newFact->getType() == 'URBANISME') {
                $newFact->setDateEcheance($newFact->getCreatedAt()->modify('+2 months'));
            }

            $this->em->persist($newFact);
            $this->em->flush();

            $this->logger->info('Ajout nouvelle facture avec le numero ', ['numero' => $newFact->getNumero()]);

            return $newFact;
        } catch (\Exception $e) {
            $this->logger->error('Error ajout facture', ['numero ' => $newFact->getNumero(), 'error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Ajoute une facture mensuelle pour un abonnement.
     *
     * Cette méthode crée une nouvelle entité `Facture` en utilisant les données fournies,
     * puis la persiste en base de données. Elle gère également les cas de dépassement
     * de solde et génère un numéro de facture unique.
     *
     * @param array $data Données nécessaires à la création de la facture (ex. solde, moyen de paiement, type, consommation totale, etc.).
     * @param Abonnement $abonnement L'abonnement associé à la facture.
     * @param StatutPaiement $statutPaiement Le statut de paiement de la facture.
     * @param mixed $etude L'étude associée à la facture.
     * @param Prestation|null $prestation La prestation associée à la facture.
     * @param Offre|null $offre L'offre associée à la facture.
     * @param float $montantTTC Le montant total TTC de la facture.
     *
     * @return Facture|false Retourne l'entité `Facture` créée si l'opération réussit, ou `false` en cas d'erreur.
     */
    public function addFactureMensuelle(array $data, Abonnement $abonnement, StatutPaiement $statutPaiement, Etude $etude, ?Prestation $prestation, ?Offre $offre, float $montantTTC): Facture|false
    {
        try {
            $depassement = min($data['solde'],0);
            $numFact = $this->tools->generateNumFacture('ABONNEMENT');
            $newLine = new Facture();
            $newLine->setAbonnement($abonnement)
                ->setMoyenPaiement($data['moyenPaiement'])
                ->setPaye(0)
                ->setMontantHT($data['montantHT'])
                ->setMontantTTC($montantTTC)
                ->setExportSage(0)
                ->setCreatedAt(new \DateTimeImmutable('now'))
                ->setType($data['type'])
                ->setEtude($etude)
                ->setStatutPaiement($statutPaiement)
                ->setEtat(0)
                ->setPrestation($prestation)
                ->setDepassement($depassement)
                ->setConsommation($data['consoTotale'])
                ->setOffre($offre)
                ->setNumero($numFact)
                ->setDateEcheance($newLine->getCreatedAt());

            if ($newLine->getType() == 'URBANISME') {
                $newLine->setDateEcheance($newLine->getCreatedAt()->modify('+2 months'));
            }
            $this->em->persist($newLine);
            $this->em->flush();

            return $newLine;
        } catch (\Error $e) {
            $this->logger->error($e->getMessage());
            return false;
        }
    }
}
