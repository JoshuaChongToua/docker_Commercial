<?php

namespace App\Controller\commercial;

use App\Entity\Abonnement;
use App\Service\AwsService;
use Exception;
use App\Entity\Etude;
use App\Manager\AbonnementManager;
use App\Manager\AvenantManager;
use App\Manager\CreditManager;
use App\Manager\FactureManager;
use App\Manager\OffreManager;
use App\Manager\StatutPaiementManager;
use App\Manager\SuiviCreditManager;
use App\Repository\AbonnementRepository;
use App\Repository\TvaRepository;
use App\Service\Tools;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class AbonnementController extends AbstractController
{

    public function __construct(private readonly Tools $tools, private readonly LoggerInterface $logger, private readonly AwsService $awsService)
    {
    }

    #[Route('/commercial/getAbonnementActif/{id}', name: 'app_commercial_get_abonnement_actif_etude', methods: ['GET'])]
    public function getAbonnementActif(Etude $etude, Request $request, AbonnementRepository $abonnementRepo): JsonResponse
    {
        $abonnement = $abonnementRepo->findOneBy(['etude' => $etude->getId(), 'etat' => [0, 1]]);
        return $this->json($abonnement, 200, [], ['groups' => 'abo_actif']);
    }

    /**
     * Création d'un abonnement pour une étude spécifique.
     *
     * Cette méthode permet de créer un abonnement en effectuant plusieurs étapes :
     * - Calcul du montant HT et TTC.
     * - Ajout d'une offre associée à l'étude.
     * - Création d'un devis.
     * - Ajout d'un abonnement lié au devis.
     * - Génération d'une facture pour l'abonnement.
     * - Ajout de crédits liés à l'étude.
     * - Suivi des crédits ajoutés.
     *
     * @param Etude $etude L'entité représentant l'étude pour laquelle l'abonnement est créé.
     * @param Request $request La requête HTTP contenant les données nécessaires à la création de l'abonnement.
     * @param StatutPaiementManager $statutPaiementManager Service pour gérer les statuts de paiement.
     * @param OffreManager $offreManager Service pour gérer les offres.
     * @param AbonnementManager $abonnementManager Service pour gérer les abonnements.
     * @param FactureManager $factureManager Service pour gérer les factures.
     * @param TvaRepository $tvaRepository Repository pour récupérer les informations de TVA.
     * @param CreditManager $creditManager Service pour gérer les crédits.
     * @param SuiviCreditManager $suiviCreditManager Service pour gérer le suivi des crédits.
     *
     * @return JsonResponse Réponse JSON indiquant le succès ou l'échec de la création de l'abonnement.
     *
     * @throws Exception En cas d'erreur lors de la création de l'abonnement.
     */
    #[Route('/commercial/creationAbonnement/{id}', name: 'app_commercial_creation_abonnement', methods: ['POST'])]
    public function creationAbonnement(Etude $etude, Request $request, StatutPaiementManager $statutPaiementManager, OffreManager $offreManager, AbonnementManager $abonnementManager, FactureManager $factureManager, TvaRepository $tvaRepository, CreditManager $creditManager, SuiviCreditManager $suiviCreditManager): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);
            $data['montantHT'] = round($data['prix_unitaire_ht'] * $data['quantite'], 2);
            $data['typeAchat'] = 'ABONNEMENTSP';
            $cpDep = $this->tools->getCpDepartementEtude($etude);
            $tva = $tvaRepository->findOneBy(['departement' => $cpDep]);
            $montantTTC = $this->tools->calculTTC($data['montantHT'], $tva->getTaux());

            //            ajout d'offre
            $offre = $offreManager->addOffre($data, $etude);
            //            ajout devis
            $devis = $statutPaiementManager->addStatutPaiement($data, $etude);
            //            ajout abonnement
            $abonnement = $abonnementManager->addAbonnementAchat($data, $devis);
            //            ajout facture
            $facture = $factureManager->addFactureAchat($montantTTC, $devis, $offre, $abonnement);
            //            ajout credits
            $resp = $creditManager->addCreditsEtude($facture);
            //            ajout suiviCredit
            if ($resp) {
                $suiviCreditManager->addNewSuiviCredit($facture, "achat de crédits par un commercial", null);
            }

            return $this->json(["success" => true, "message" => "abonnement crée avec succès"]);
        } catch (Exception $e) {
            return $this->json(["success" => false, "message" => $e->getMessage()]);
        }
    }

    /**
     *
     *  on recupere la liste des abonnements et on la renvoie vers le front de commercial
     *
     */
    #[Route('/commercial/getAllAbonnements/{id}', name: 'app_commercial_get_all_abonnements')]
    public function getAbosEtude(Etude $etude, AbonnementRepository $aboRepo): JsonResponse
    {
        if(!$etude){
            return $this->json(["success" => false, "message" => "Etude introuvable"]);
        }
        $abonnements = $aboRepo->findBy(['etude' => $etude->getId()]);
        if (!$abonnements) {
            return $this->json(['empty' => true, 'message' => 'Aucun abonnement trouvé'], 404);
        }

        return $this->json($abonnements, 200, [], ['groups' => 'all_abonnements']);
    }

    /**
     *   on fait appel a aws pour recuperer le contrat d abonent de l' etude,
     *   on renvoie une url signée du document vers le front de commercial
     *
     *
     */
    #[Route('/commercial/getContratsAbonnementsToShowOrDownload/{etudeId}/{abonnementId}', name: 'app_commercial_get_contrats_abonnements_to_show_or_download')]
    public function getContratsAbonnementsToShowOrDownload(int $etudeId, int $abonnementId)
    {

        $docName = 'contrat_' .$abonnementId  . '.pdf';

        $path = sprintf('contrats/etude_%d/documents_signes/%s', $etudeId, $docName);

//        $signedUrl = $this->awsService->getFileInAwsBucketWithPathToRetrieveSignedUrl($path);
        $signedUrl = $this->awsService->getFileInAwsBucket($path, $docName);

//        if ($signedUrl instanceof JsonResponse) {
//            return $signedUrl;
//        }
        if ($signedUrl) {
            return $signedUrl;
        }




        // Chemin alternatif (non signés)
        $altPath = sprintf('contrats/etude_%d/%s', $etudeId, $docName);
//        $altUrl = $this->awsService->getFileInAwsBucketWithPathToRetrieveSignedUrl($altPath);
        $altUrl = $this->awsService->getFileInAwsBucket($altPath, $docName);

//        if ($altUrl instanceof JsonResponse) {
//            return  $altUrl;
//        }
        if ($altUrl) {
            return $altUrl;
        }
        else {
            return $this->json('Fichier introuvable dans AWS S3.', 404);
        }
    }


    /**
     * Modification d'un abonnement existant.
     *
     * Cette méthode permet de modifier un abonnement en effectuant les actions suivantes :
     * - Décodage des données JSON de la requête.
     * - Création d'un avenant pour documenter les modifications apportées à l'abonnement.
     * - Mise à jour de l'état de l'abonnement (par exemple, désactivation si nécessaire).
     *
     * @param Abonnement $abonnement L'entité représentant l'abonnement à modifier.
     * @param Request $request La requête HTTP contenant les données de modification de l'abonnement.
     * @param AvenantManager $avenantManager Service pour gérer les avenants liés aux abonnements.
     * @param AbonnementManager $abonnementManager Service pour gérer les abonnements.
     *
     * @return JsonResponse Réponse JSON indiquant le succès ou l'échec de la modification de l'abonnement.
     *
     * @throws \InvalidArgumentException Si les données JSON fournies sont invalides.
     * @throws \Exception En cas d'erreur lors de la modification de l'abonnement, avec journalisation de l'erreur.
     */
    #[Route('/commercial/modificationAbonnement/{id}', name: 'app_commercial_modification_abonnement', methods: ['POST'])]
    public function modificationAbonnement(Abonnement $abonnement, Request $request, AvenantManager $avenantManager, AbonnementManager $abonnementManager): JsonResponse
    {
        try {

            $data = json_decode($request->getContent(), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \InvalidArgumentException('JSON invalide');
            }
            // Création de l'avenant
            $avenantManager->addAvenant($data, $abonnement);

            // Mise à jour de l'état de l'abonnement
            $abonnementManager->updateAbonnement($abonnement, ['etat' => 0]);


            return $this->json(["success" => true, "message" => "Abonnement modifié avec succès"]);
        } catch (\Exception $e) {
            $this->logger->error('Erreur modification abonnement: ' . $e->getMessage());
            return $this->json([
                "success" => false,
                "message" => "Une erreur est survenue"
            ], 500);
        }
    }
    #[Route('/commercial/cloturerAbonnement/{id}', name: 'app_commercial_cloturer_abonnement', methods: ['POST'])]
    public function cloturerAbonnement(Abonnement $abonnement, AbonnementManager $abonnementManager, Request $request): JsonResponse
    {
        $dateCloture = json_decode($request->getContent(), true);
        $reponse = $abonnementManager->cloturerAbonnement($abonnement, $dateCloture);
        if($reponse['success']){
            return $this->json(['success' => true, 'message' => 'Date de cloture prise en compte']);
        }else{
            return $this->json(['error' => true , 'message' => $reponse['error']]);
        }
    }

}
