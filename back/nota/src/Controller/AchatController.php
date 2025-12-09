<?php

namespace App\Controller;

use App\Manager\CreditManager;
use App\Manager\StatutPaiementManager;
use App\Manager\SuiviCreditManager;
use App\Repository\AbonnementRepository;
use App\Repository\FactureRepository;
use App\Repository\OffreRepository;
use App\Repository\PrestationRepository;
use App\Service\AchatService;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class AchatController extends AbstractController
{
    public function __construct(private readonly LoggerInterface $logger, private readonly AchatService $achatService, private readonly SuiviCreditManager $suiviCreditManager)
    {
    }

    /**
     * Gère la création et le paiement d'un nouveau devis.
     *
     * Cette méthode permet de créer un devis à partir des données JSON envoyées
     * dans la requête et de le persister en base de données. Elle gère également
     * les cas spécifiques aux types d'achats "Abonnement" et "AbonnementSP"
     * ainsi que le traitement associé au moyen de paiement "PRELEVEMENT".
     *
     * @param Request $request La requête HTTP contenant les données JSON nécessaires à la création du devis.
     * @param StatutPaiementManager $statutPaiementManager
     * @return JsonResponse Une réponse JSON fournissant le statut de l'opération
     *                      ainsi que l'identifiant du devis en cas de succès.
     * @throws \Exception
     */
    #[Route('/api/addDevis', name: 'app_add_devis', methods: ['POST'])]
    public function addDevisPaiement(Request $request, StatutPaiementManager $statutPaiementManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $etude = $this->getUser()->getEtude();
        $newDevis = $statutPaiementManager->addStatutPaiement($data,$etude);
        
        try {
            if ($data['moyenPaiement'] == 'PRELEVEMENT') {
                $this->achatService->achat($data, $newDevis, $data['montantTTC']);
            }
            return $this->json(['success' => true, 'idDevis' => $newDevis->getId()], 200);
        } catch (\Exception $e) {
            return $this->json(['success' => false, 'message' => "Une erreur est survenue " . $e->getMessage()], 500);
        }
    }


    /**
     * Vérifie si l'étude de l'utilisateur connecté possède un abonnement actif.
     *
     * Recherche les abonnements actifs associés à l'étude de l'utilisateur.
     * Si un abonnement actif est trouvé, retourne une réponse JSON avec la valeur `true`.
     * Sinon, récupère les prestations disponibles (offres, packs, et abonnements) pour l'étude
     * et les retourne dans une réponse JSON avec les groupes de sérialisation appropriés.
     *
     * @param AbonnementRepository $abonnementRepository Repository permettant de gérer les abonnements.
     * @param PrestationRepository $prestationRepository Repository permettant de gérer les prestations.
     * @param OffreRepository $offreRepository Repository permettant de gérer les offres.
     *
     * @return JsonResponse Réponse JSON indiquant si un abonnement actif est présent ou renvoyant les prestations disponibles.
     */
    #[Route('/api/checkStatusAbo', name: 'app_check_status_abo', methods: ['GET'])]
    public function checkIfAbonnementEtude(AbonnementRepository $abonnementRepository, PrestationRepository $prestationRepository, OffreRepository $offreRepository): JsonResponse
    {
        $userEtude = $this->getUser()->getEtude();
        $aboActif = $abonnementRepository->findAbonnementActif($userEtude, [0, 1]);
        if (!empty($aboActif)) {
            return $this->json(true);
        }
        $prestations['offresAbos'] = $offreRepository->findOffresNationalesEtSpeciales($userEtude,'ABONNEMENT');
        $prestations['offresPacks'] = $offreRepository->findOffresNationalesEtSpeciales($userEtude,'PACK');
        $prestations['pack'] = $prestationRepository->findBy(['type' => 'PACK']);
        $prestations['abonnement'] = $prestationRepository->findBy(['type' => 'ABONNEMENT']);

        return $this->json($prestations, 200, [], ['groups' => 'nru_prestations']);
    }

    /**
     * Ajoute des crédits pour une facture donnée.
     *
     * Cette méthode traite une requête contenant l'identifiant d'une facture,
     * cherche cette dernière dans le dépôt de factures, et tente d'ajouter
     * des crédits en conséquence. En cas d'erreurs, des réponses JSON informatives
     * sont retournées.
     *
     * fonction utilisée par le script de facturation.
     *
     * @param Request $request Requête HTTP contenant les données au format JSON.
     * @param FactureRepository $factureRepository Dépôt de factures pour récupérer une facture donnée.
     * @param CreditManager $creditManager Gestionnaire des crédits pour effectuer l'opération d'ajout.
     *
     * @return JsonResponse Réponse JSON indiquant le succès ou l'échec de l'opération.
     */
    #[Route('/genere-document/addCredits', name: 'app_add_credits')]
    public function addCredits(Request $request, FactureRepository $factureRepository, CreditManager $creditManager)
    {
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->json(['success' => 0, 'message' => json_last_error_msg()], 500);
        }
        $fact = $factureRepository->find($data['idFact']);
        $libelle = $data['libelleCredit'] ?? 'achat de crédits';

        if (!$fact) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Facture introuvable !',
            ], 400);
        }
        try {
            $resp = $creditManager->addCreditsEtude($fact);
            if ($resp) {

                $this->suiviCreditManager->addNewSuiviCredit($fact,   $libelle, null);
                return $this->json('Update réussi', 200, []);
            }
        } catch (\Exception $e) {
            $this->logger->warning($e->getMessage());
            return new JsonResponse([
                'success' => false,
                'message' => 'Une erreur est survenue !',
            ], 400);
        }
    }
}
