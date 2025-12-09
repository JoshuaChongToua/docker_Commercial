<?php

namespace App\Controller;

use App\Manager\FactureManager;
use App\Manager\SuiviCreditManager;
use App\Repository\ErpRepository;
use App\Repository\SuiviCreditRepository;
use App\Repository\TypeCreditRepository;
use App\Repository\UserRepository;
use JsonException;
use App\Entity\Avoir;
use App\Entity\Etude;
use App\Repository\AbonnementRepository;
use App\Repository\AvoirRepository;
use App\Repository\EtudeRepository;
use App\Repository\FactureRepository;
use App\Repository\OffreRepository;
use App\Repository\PrestationRepository;
use App\Repository\StatutPaiementRepository;
use App\Repository\TvaRepository;
use App\Service\Tools;
use App\Security\CheckRole;
use App\Service\AwsService;
use Psr\Log\LoggerInterface;
use App\Service\CreditService;
use App\Service\EmailingService;



use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


class FactureController extends AbstractController
{
    public function __construct(
        private readonly CheckRole              $checkRole,
        private readonly LoggerInterface        $logger,
        private readonly AwsService             $awservice,
        private readonly EmailingService        $emailingService,
        private readonly EtudeRepository        $etudeRepository,
        private readonly CreditService          $creditService,
        private readonly Tools                  $toolsService,
        private readonly EntityManagerInterface $em,
        private readonly FactureRepository      $factureRepository,
        private readonly FactureManager $factureManager,
        private readonly AvoirRepository $avoirRepository,
    ) {}

    /**
     * Récupère toutes les factures non générées.
     *
     * Cette méthode interroge le dépôt des factures pour obtenir toutes les factures
     * dont l'état est égal à 0 (non générées), triées par ordre croissant d'étude.
     *
     * @Route("/genere-facture/getAllFactures", name="app_get_all_facture")
     *
     * @return Response Retourne une réponse JSON contenant la liste des factures non générées,
     *                  avec le groupe de sérialisation "all_factures".
     */
    #[Route('/genere-facture/getAllFactures', name: 'app_get_all_facture')]
    public function getAllFactureNonGenerees(): Response
    {
        $allFactures = $this->factureRepository->findBy(['etat' => 0], ['etude' => 'ASC']);
        return $this->json($allFactures, 200, [], ['groups' => 'all_factures']);
    }


    /**
     * Récupère tous les avoirs non soldés pour une étude donnée.
     *
     * @param Etude $etude L'entité de l'étude pour laquelle récupérer les avoirs.
     * @param AvoirRepository $avoirRepository Le dépôt permettant d'accéder aux données des avoirs.
     *
     * @return Response Une réponse JSON contenant soit la liste des avoirs non soldés,
     *                  soit `false` si aucun avoir n'est trouvé.
     *
     * @Route("/genere-facture/getAvoirsEtude/{id}", name="app_get_avoirs_etude")
     */
    #[Route('/genere-facture/getAvoirsEtude/{id}', name: 'app_get_avoirs_etude')]
    public function getAllAvoirsNonSoldes(Etude $etude, AvoirRepository $avoirRepository): Response
    {
        $avoirsEtude = $avoirRepository->findAvoirsEtudeNonSoldes($etude->getId());

        if (empty($avoirsEtude)) {
            return $this->json(false, 200);
        } else {
            return $this->json($avoirsEtude, 200, [], ['groups' => 'avoir_etude']);
        }
    }

    #[Route('/genere-facture/getAllAvoirs', name: 'app_get_all_avoirs_non_generes')]
    public function getAllAvoirsNonGenerees(): Response
    {
        $allFactures = $this->avoirRepository->findBy(['etat' => 0], ['etude' => 'ASC']);
        return $this->json($allFactures, 200, [], ['groups' => 'all_avoirs']);
    }

    /**
     * Met à jour l'état d'une facture en fonction de son identifiant et de son état précédent.
     *
     * @param Request $request Requête HTTP contenant les informations nécessaires (idFact, state, old).
     *
     * @return Response Réponse JSON indiquant le succès ou l'échec de l'opération, avec le nombre de lignes affectées ou un message d'erreur.
     */
    #[Route('/genere-facture/updateStateFacture', name: 'app_update_state_facture')]
    public function updateStateFacture(Request $request): Response
    {
        $idFact = json_decode($request->getContent(), true)['idFact'];
        $state = json_decode($request->getContent(), true)['state'];
        $old = json_decode($request->getContent(), true)['old'];

        if ($idFact != null && $idFact != '') {
            try {
                $query = $this->em->createQuery(
                    'UPDATE App\Entity\Facture f SET f.etat = :newState WHERE f.id = :idFact and f.etat = :old'
                )->setParameter('newState', $state)
                    ->setParameter('idFact', $idFact)
                    ->setParameter('old', $old);

                $affectedRows = $query->execute();

                return new JsonResponse([
                    'success' => true,
                    'message' => 'Etat de facture mis à jour avec succès',
                    'affectedRows' => $affectedRows
                ]);
            } catch (\Exception $e) {
                $this->logger->warning($e->getMessage());

                return new JsonResponse([
                    'success' => false,
                    'message' => 'Erreur',
                ], 500);
            }
        }

        return new JsonResponse([
            'success' => false,
            'message' => 'Facture ID introuvable ou invalide',
        ], 400);
    }

    #[Route('/genere-facture/updateStateAvoir', name: 'app_update_state_avoir')]
    public function updateStateAvoir(Request $request): Response
    {
        $idAvoir = json_decode($request->getContent(), true)['idAvoir'];
        $state = json_decode($request->getContent(), true)['state'];
        $old = json_decode($request->getContent(), true)['old'];

        if ($idAvoir != null && $idAvoir != '') {
            try {
                $query = $this->em->createQuery(
                    'UPDATE App\Entity\Avoir a SET a.etat = :newState WHERE a.id = :idAvoir and a.etat = :old'
                )->setParameter('newState', $state)
                    ->setParameter('idAvoir', $idAvoir)
                    ->setParameter('old', $old);

                $affectedRows = $query->execute();

                return new JsonResponse([
                    'success' => true,
                    'message' => 'Etat de facture mis à jour avec succès',
                    'affectedRows' => $affectedRows
                ]);
            } catch (\Exception $e) {
                $this->logger->warning($e->getMessage());

                return new JsonResponse([
                    'success' => false,
                    'message' => 'Erreur',
                ], 500);
            }
        }

        return new JsonResponse([
            'success' => false,
            'message' => 'Facture ID introuvable ou invalide',
        ], 400);
    }
    /**
     * Met à jour le montant résiduel d'un avoir à partir des données reçues dans la requête.
     *
     * @param AvoirRepository $avoirRepo Gestion des entités d'avoir.
     * @param Request $request Objet représentant la requête entrante.

     * @return Response Retourne une réponse JSON indiquant le succès ou l'échec de l'opération.
     *
     * @throws \Exception En cas d'erreur pendant l'exécution de la requête.
     */
    #[Route('/genere-facture/updateAvoirs', name: 'app_update_avoirs')]
    public function updateAvoirs(AvoirRepository $avoirRepo, Request $request): Response
    {
        $idAvoir = json_decode($request->getContent(), true)['id'];
        $montant_residuel = json_decode($request->getContent(), true)['montant_residuel'];

        try {
            $query = $this->em->createQuery(
                'UPDATE App\Entity\Avoir a SET a.montant_residuel = :newMontant WHERE a.id = :idAvoir'
            )->setParameter('newMontant', $montant_residuel)
                ->setParameter('idAvoir', $idAvoir);

            $affectedRows = $query->execute();

            return new JsonResponse([
                'success' => true,
                'message' => 'Montant de l\'avoir mis à jour avec succès',
                'affectedRows' => $affectedRows
            ]);
        } catch (\Exception $e) {
            $this->logger->warning($e->getMessage());
            return new JsonResponse([
                'success' => false,
                'message' => 'Erreur',
            ], 500);
        }
    }

    /**
     *
     */
    /**
     * Récupère le numéro de référence de la facture associée à un avoir.
     *
     * @param Avoir $avoir L'entité Avoir pour laquelle récupérer la référence de la facture.
     * 
     * @return JsonResponse Retourne le numéro de la facture associée sous forme de réponse JSON.
     */
    #[Route('genere-facture/getFactureReferenceAvoir/{id}', name: 'app_ref_facture_avoir')]
    public function getReferenceAvoirPourFacture(Avoir $avoir)
    {
        $numeroFactureReference = $avoir->getFacture()->getNumero();
        return $this->json($numeroFactureReference, 200);
    }

    /**
     * Ajoute un nouvel email dans le système.
     *
     * @param Request $request Requête contenant les données de l'email au format JSON.
     *
     * @return JsonResponse Réponse indiquant le succès ou l'échec de l'opération.
     */
    #[Route('genere-facture/addNewMail', name: 'app_genere_facture_send_mail', methods: 'POST')]
    public function addNewMail(Request $request)
    {

        $infos_mail = json_decode($request->getContent(), true);

        $object = $infos_mail['object'];
        $contenu = $infos_mail['contenu'];
        $piece_jointe = $infos_mail['piece_jointe'];

        $retour = $this->emailingService->addNewMail($object, $contenu, $piece_jointe);

        if ($retour) {
            return new JsonResponse(['success' => true]);
        } else {
            return new JsonException("une erreur est survenue lors de l'insertion du mail en base de données", 500);
        }
    }

    /**
     * Point d'entrée API pour télécharger une facture.
     *
     * Cette méthode est accessible via la méthode POST et permet de télécharger
     * un fichier de facture depuis AWS en fonction de l'identifiant de la facture
     * et de l'étude associés. Elle effectue également une vérification des rôles
     * pour s'assurer que seuls les utilisateurs autorisés peuvent accéder à cette
     * fonctionnalité.
     *
     * @param Request $request Requête contenant les données JSON nécessaires,
     *                         y compris les identifiants de la facture et de l'étude.
     *
     * @return JsonResponse|binary Retourne le fichier de la facture si le téléchargement
     *                             réussit, sinon un objet JsonResponse avec un message
     *                             d'erreur et le code HTTP 500.
     */
    #[Route('/api/downloadFacture', name: 'app_download_facture', methods: 'POST')]
    public function downloadFacture(Request $request)
    {
        $this->checkRole->checkRole(['ROLE_SUPER_ADMIN', 'ROLE_ADMIN', 'ROLE_COMPTABLE']);

        $data = json_decode($request->getContent(), true);
        $factureId = $data['factureId'];
        $etudeId = $data['etudeId'];

        $file = $this->awservice->downloadFactureFromAWS($etudeId, $factureId);

        if ($file) {
            return $file;
        } else {
            return new JsonResponse([
                'success' => false,
                'message' => 'Erreur lors du téléchargement du fichier',
            ], 500);
        }
    }

    /**
     * Retourne la liste des dix dernières demandes d'erps
     *
     * @return Response
     * @throws JsonException
     */
    #[Route('/api/getLastTenFacturesErp', name: 'app_get_last_ten_factures_erp')]
    public function getLastTenFacturesErp(): Response
    {
        $this->checkRole->checkRole(['ROLE_COMPTABLE']);

        $listfactureErp = $this->factureRepository->findFacturesErpByCriteres($this->getUser()->getEtude()->getId(), null, 10);
        return $this->json($listfactureErp, 200, [], ['groups' => 'last_10_factures_erp']);
    }


    /**
     * Retourne la liste des dix dernières factures d'erps payees
     *
     * @return Response
     * @throws JsonException
     */
    #[Route('/api/getLastTenFacturesErpPayees', name: 'app_get_last_ten_factures_erp_payees')]
    public function getLastTenFacturesErpPayees(): Response
    {
        $this->checkRole->checkRole(['ROLE_COMPTABLE']);

        $listfactureErp = $this->factureRepository->findFacturesErpByCriteres($this->getUser()->getEtude()->getId(), "f.paye = 1", 10);
        return $this->json($listfactureErp, 200, [], ['groups' => 'last_10_factures_erp']);
    }


    /**
     * Retourne la liste des dix dernières factures d'erps à régler
     *
     * @return Response
     * @throws JsonException
     */
    #[Route('/api/getLastTenFacturesErpARegler', name: 'app_get_last_ten_factures_erp_a_regler')]
    public function getLastTenFacturesErpARegler(): Response
    {
        $this->checkRole->checkRole(['ROLE_COMPTABLE']);

        $listfactureErp = $this->factureRepository->findFacturesErpByCriteres($this->getUser()->getEtude()->getId(), "f.paye = 0", 10);
        return $this->json($listfactureErp, 200, [], ['groups' => 'last_10_factures_erp']);
    }

    /**
     * Retourne la liste des dix dernières factures urba
     *
     * @return Response
     * @throws JsonException
     */
    #[Route('/api/getLastTenFacturesUrba', name: 'app_get_last_ten_urba')]
    public function getLastTenFacturesUrba(): Response
    {
        $this->checkRole->checkRole(['ROLE_COMPTABLE']);

        $listfactureUrba = $this->factureRepository->findFacturesUrbaByCriteres($this->getUser()->getEtude()->getId(), null, 10);
        return $this->json($listfactureUrba, 200, [], ['groups' => 'last_10_factures_urba']);
    }


    /**
     * Retourne la liste des dix dernières factures Urba Payees
     *
     * @return Response
     * @throws JsonException
     */
    #[Route('/api/getLastTenFacturesUrbaPayees', name: 'app_get_last_ten_urba_payees')]
    public function getLastTenFacturesUrbaPayees(): Response
    {
        $this->checkRole->checkRole(['ROLE_COMPTABLE']);

        $listfactureUrba = $this->factureRepository->findFacturesUrbaByCriteres($this->getUser()->getEtude()->getId(), "f.paye = 1", 10);
        return $this->json($listfactureUrba, 200, [], ['groups' => 'last_10_factures_urba']);
    }

    /**
     * Retourne la liste des dix dernières factures Urba A regler
     *
     * @return Response
     * @throws JsonException
     */
    #[Route('/api/getLastTenFacturesUrbaARegler', name: 'app_get_last_ten_urba_a_regler')]
    public function getLastTenFacturesUrbaARegler(): Response
    {
        $this->checkRole->checkRole(['ROLE_COMPTABLE']);

        $listfactureUrba = $this->factureRepository->findFacturesUrbaByCriteres($this->getUser()->getEtude()->getId(), "f.paye = 0", 10);
        return $this->json($listfactureUrba, 200, [], ['groups' => 'last_10_factures_urba']);
    }

    /**
     * Ajoute une nouvelle ligne de facture dans la base de données.
     *
     * @param Request $request La requête HTTP contenant les données de la facture au format JSON.
     * @param AbonnementRepository $aboRepo Le repository pour gérer les abonnements.
     * @param TvaRepository $tvaRepository Le repository pour gérer les taux de TVA.
     * @param EtudeRepository $etudeRepo Le repository pour gérer les études.
     * @param StatutPaiementRepository $statutPaiementRepo Le repository pour gérer les statuts de paiement.
     * @param PrestationRepository $prestationRepo Le repository pour gérer les prestations.
     * @param OffreRepository $offreRepo Le repository pour gérer les offres.
     * @return JsonResponse Retourne une réponse JSON indiquant le succès ou l'échec de l'opération.
     *
     */
    #[Route('/genere-document/addNewFacture', name: 'app_add_new_facture', methods: 'POST')]
    public function addNewFactureLineInBdd(Request $request, AbonnementRepository $aboRepo, TvaRepository $tvaRepository, EtudeRepository $etudeRepo, StatutPaiementRepository $statutPaiementRepo, PrestationRepository $prestationRepo, OffreRepository $offreRepo)
    {

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            $this->logger->error('Données invalides');
            return $this->json('Données invalides', 400);
        }

        try {

            $etude = $etudeRepo->find($data['etude']);

            $tva = $tvaRepository->findByCodePostal($etude->getCp());

            $montantTTC = $this->toolsService->calculTTC($data['montantHT'], $tva->getTaux());

            $offre = $data['offre'] != null ? $offreRepo->find($data['offre']) : null;
            $prestation = $data['prestation'] != null ? $prestationRepo->find($data['prestation']) : null;
            $abonnement = $aboRepo->find($data['idAbo']);
            $statutPaiement = $statutPaiementRepo->find($data['statutPaiement']);

            $newFact = $this->factureManager->addFactureMensuelle($data,$abonnement,$statutPaiement,$abonnement->getEtude(),$prestation,$offre,$montantTTC);


            return $this->json(['success' => true, 'idFact' => $newFact->getId()], 200);
        } catch (\Error $e) {
            $this->logger->error($e->getMessage());
            return $this->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * @Route("/genere-facture/getInfosConsoERP", name="app_get_infos_conso_erp", methods={"POST"})
     * 
     * Cette méthode récupère les informations de consommation mensuelle ERP pour une étude donnée.
     * 
     * @param Request $request La requête HTTP contenant les données nécessaires au traitement.
     * @param ErpRepository $erpRepository Le dépôt pour interagir avec les données ERP.
     * @param SuiviCreditRepository $suiviCreditRepository Le dépôt pour interagir avec les crédits suivis.
     * @param TypeCreditRepository $typeCreditRepository Le dépôt pour interagir avec les types de crédits.
     * @param UserRepository $userRepository Le dépôt pour interagir avec les utilisateurs.
     * 
     * @return Response Une réponse JSON contenant les informations des utilisateurs et les crédits offerts
     *                  pour la période spécifiée, ou un message d'erreur en cas de données invalides.
     * 
     * Cas de gestion des périodes :
     * - Cas 1 : Période mensuelle à partir de la date de début d'abonnement.
     * - Cas 3 : Période du mois en cours jusqu'à la date de clôture.
     * - Cas par défaut : Période du mois précédent complet.
     * 
     * @throws \Exception Si une erreur survient lors de la manipulation des dates.
     */
    #[Route('/genere-facture/getInfosConsoERP', name: 'app_get_infos_conso_erp', methods: 'POST')]
    public function getInfosConsoMensuelleERP(Request $request, ErpRepository $erpRepository, SuiviCreditRepository $suiviCreditRepository, TypeCreditRepository $typeCreditRepository, UserRepository $userRepository): Response
    {


        $data = json_decode($request->getContent(), true);

        if (!$data) {
            $this->logger->error('Données invalides');
            return $this->json('Données invalides', 400);
        }

        switch ($data['sepa']) {
            // Cas 1 : Période mensuelle à partir de la date de début d'abonnement
            case 1:
                $dateDebut = new \DateTime($data['dateDebutAbo']);
                $dateFin = new \DateTime($data['dateDebutAbo']);
                $dateFin = $dateFin->modify('last day of this month');
                $dateFin->setTime(23, 59, 59);
                break;

            // Cas 3 : Période du mois en cours jusqu'à la date de clôture
            case 3:
                $dateDebut = new \DateTime($data['dateClotureAbo']);
                $dateDebut = $dateDebut->modify('first day of this month');
                $dateDebut->setTime(00, 00, 01);
                $dateFin = new \DateTime($data['dateClotureAbo']);
                break;
            // Cas default : Période du mois précédent complet
            default:
                $dateDebut = new \DateTime('first day of last month');
                $dateDebut->setTime(00, 00, 00);
                $dateFin = new \DateTime('last day of last month');
                $dateFin->setTime(23, 59, 59);
                break;
        }


        $creditsOfferts = $suiviCreditRepository->findCreditsByPeriod($data['etudeId'], $dateDebut, $dateFin);

        $etudeUsers = $userRepository->findUsersWithErpInPeriod($data['etudeId'], $dateDebut, $dateFin);
        return $this->json(['userInfos' => $etudeUsers, 'creditsOfferts' => $creditsOfferts], 200, [], ['groups' => 'users_erp']);
    }


    /**
     * Retourne la liste des dix dernières factures Urba A regler
     * route pour tester la commande gérée par un cron  => class NotifFinPackCreditsCommand 
     *
     * @param FactureRepository $factureRepository
     * @return Response
     * @throws JsonException
     */
    #[Route('/api/testFactNotif', name: 'app_test_fact_notif')]
    public function getTestFactNotif(FactureRepository $factureRepository, Tools $tools, EmailingService $emailingService, EntityManagerInterface $em ): Response
    {
       
        $listfacture= $factureRepository->findLastFactureGroupByEtudeWithNoNotifAndLowCredits();

      
            $superAdmins = [];

            foreach($listfacture as $facture) {

            $superAdmin = $tools->getSuperAdminOfEtude($facture->getEtude());
            $emailingService->sendMailFinDeCredits($superAdmin);

            $etude = $this->etudeRepository->findOneBy(['id' => $facture->getEtude()->getId()]);

            $this->creditService->checkLowCredit($etude->getCredit());
            
            $facture->setNotificationFinPack(1);
            $em->persist($facture);
            $em->flush();
            $superAdmins[] = $superAdmin;

            }

        return $this->json($superAdmins, 200, [], ['groups' => 'infos_etude']);
    }

}
