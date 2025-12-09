<?php

namespace App\Service;

use App\Events\AchatNewEvent;
use App\Entity\StatutPaiement;
use App\Manager\CreditManager;
use App\Manager\FactureManager;
use App\Manager\AbonnementManager;
use App\Manager\SuiviCreditManager;
use App\Repository\OffreRepository;
use App\Repository\PrestationRepository;
use Doctrine\ORM\EntityManagerInterface;



class AchatService
{

    public function __construct(private readonly EntityManagerInterface $em, private readonly AbonnementManager $abonnementManager, private readonly FactureManager $factureManager, private readonly PrestationRepository $prestationRepository, private readonly OffreRepository $offreRepository, private readonly CreditManager $creditManager, private readonly SuiviCreditManager $suiviCreditManager,
   )
    {

    }


    /**
     * Gère le processus d'achat en fonction du type de devis fourni.
     *
     * Cette méthode vérifie le type de devis et effectue les actions correspondantes,
     * telles que l'ajout d'un abonnement en cas de type "Abonnement" ou "AbonnementSP",
     * et la création de facture pour l'achat. Elle modifie également le statut du devis
     * et persiste les modifications en base de données.
     *
     * @param array $infosAchat Données relatives à l'achat, incluant les identifiants nécessaires.
     * @param StatutPaiement $devis Objet représentant le devis, avec son type et moyen de paiement.
     * @param float|int $montantTTC Montant total de la transaction en TTC.
     *
     * @throws \InvalidArgumentException Si le type de devis est invalide.
     */
    public function achat(array $infosAchat, StatutPaiement $devis, float|int $montantTTC): void
    {

        $abo = null;
        if (strtoupper($devis->getType()) !== "PACK" && strtoupper($devis->getType()) !== "ABONNEMENT" && strtoupper($devis->getType()) !== "ABONNEMENTSP" && strtoupper($devis->getType()) !== "PACKSP") {
            throw new \InvalidArgumentException("Type d'achat invalide: " . $devis->getType());
        }


        if (strtoupper($devis->getType()) == "ABONNEMENT" || strtoupper($devis->getType()) == 'ABONNEMENTSP') {
            $abo = $this->abonnementManager->addAbonnementAchat($infosAchat, $devis);
        }
        $devis->setStatut(1);
        $this->em->flush();


        $repository = (strtoupper($devis->getType()) == 'ABONNEMENTSP' || strtoupper($devis->getType()) == 'PACKSP') ? $this->offreRepository : $this->prestationRepository;

        $presta = $repository->find($infosAchat['prestaId']);
        $fact = $this->factureManager->addFactureAchat($montantTTC, $devis, $presta, $abo);

        //A la souscription à un abonnement, après avoir enregistré la premiere facture avec le moyen de paiement 'CB' on update le statut paiement avec le moyen de paiement 'PRELEVEMENT'
        if(strtoupper($devis->getType()) == 'ABONNEMENT' || strtoupper($devis->getType()) == 'ABONNEMENTSP'){
            $devis->setMoyenPaiement('PRELEVEMENT');
            $this->em->flush();
        }

        if ($fact && (strtoupper($fact->getType()) == 'PACK' || strtoupper($fact->getType()) == 'PACKSP' )) {
       
           $resp = $this->creditManager->addCreditsEtude($fact);
            if ($resp) {
                $this->suiviCreditManager->addNewSuiviCredit($fact, "achat de crédits", null);
            }
        }
    }
}
