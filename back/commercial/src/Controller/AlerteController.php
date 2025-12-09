<?php

namespace App\Controller;

use App\Dto\AlerteDTO;
use App\Entity\Alerte;
use App\Manager\AlerteManager;
use App\Repository\AlerteRepository;
use App\Repository\PlateformeRepository;
use App\Repository\ProspectRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;


class AlerteController extends AbstractController
{
    public function __construct(
        private AlerteDTO        $alerteDTO,
        private AlerteManager    $alerteManager,
        private AlerteRepository $alerteRepository,
    )
    {
    }

    /**
     * Récupère toutes les alertes triées par ordre décroissant d'identifiant.
     *
     * @return JsonResponse Retourne la liste des alertes au format JSON.
     */
    #[Route('/api/getAllAlertesByDepartement', name: 'app_alertes')]
    public function getAllAlertesByDepartement(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $listAlertes = $this->alerteRepository->findByClients($data);

        return $this->json($listAlertes, 200, [], ['groups' => 'allAlertes']);
    }

    /**
     * Récupère toutes les alertes d'un client, triées par ID de manière décroissante.
     *
     * @param Request $request Requête contenant les données nécessaires pour filtrer les alertes du client.
     * @return Response Renvoie la liste des alertes sous forme de réponse JSON, avec les groupes de sérialisation spécifiés.
     */
    #[Route('/api/getAllAlertesByClient', name: 'app_alertes_by_client')]
    public function getAllAlertesByClient(Request $request, PlateformeRepository $plateformeRepository)
    {
        $data = json_decode($request->getContent(), true);
        $clientId = $data['clientId'];
        $plateformeLibelle = $data['plateforme'];
        $plateforme = $plateformeRepository->findOneBy(['libelle' => $plateformeLibelle]);

        if(!$clientId || !$plateforme){
            return $this->json(['error' => 'Des informations sont incorrectes ou manquantes', 500]);
        }
        $listAlertes = $this->alerteRepository->findAllByClientFromOneYear($clientId, $plateforme->getId());

        return $this->json($listAlertes, 200, [], ['groups' => 'allAlertes']);
    }

    #[Route('/api/getAllAlertesByProspect', name: 'app_alertes_by_prospect')]
    public function getAllAlertesByProspect(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $prospectId = $data['prospectId'];
        if(!$prospectId){
            return $this->json(['error' => 'Des informations sont incorrectes ou manquantes', 500]);
        }
        $listAlertes = $this->alerteRepository->findAllByProspectFromOneYear($prospectId);

        return $this->json($listAlertes, 200, [], ['groups' => 'allAlertes']);
    }

    /**
     * Récupère toutes les alertes du client à partir du mois de la date du jour
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/api/getAllAlertesByClientFromThisMonth', name: 'app_alertes_by_client_from_this_month')]
    public function getAllAlertesByClientFromThisMonth(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $thisMonth = new \DateTime("first day of this month");
        $listAlertes = $this->alerteRepository->findAllByClientStartAt($data, $thisMonth);

        $month = [];
        foreach ($listAlertes as $alerte) {
            $monthKey = $alerte->getDateReport() ? $alerte->getDateReport()->format('Y-m') : $alerte->getDateDebut()->format('Y-m');
            if (!isset($month[$monthKey])) {
                $month[$monthKey] = [];
            }
            $month[$monthKey][] = $alerte;
        }
        ksort($month);
        return $this->json($month, 200, [], ['groups' => 'allAlertes']);
    }

    #[Route('/api/getAllAlertesByProspectFromThisMonth', name: 'app_alertes_by_prospect_from_this_month')]
    public function getAllAlertesByProspectFromThisMonth(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $thisMonth = new \DateTime("first day of this month");
        $listAlertes = $this->alerteRepository->findAllByProspectStartAt($data, $thisMonth);

        $month = [];
        foreach ($listAlertes as $alerte) {
            $monthKey = $alerte->getDateReport() ? $alerte->getDateReport()->format('Y-m') : $alerte->getDateDebut()->format('Y-m');
            if (!isset($month[$monthKey])) {
                $month[$monthKey] = [];
            }
            $month[$monthKey][] = $alerte;
        }
        ksort($month);
        return $this->json($month, 200, [], ['groups' => 'allAlertes']);
    }


    /**
     * Crée une alerte pour un client spécifique à partir des données reçues dans la requête.
     *
     * - Récupère l'utilisateur authentifié.
     * - Décode les données JSON du corps de la requête.
     * - Récupère le client correspondant à l'ID fourni.
     * - Associe les données à un objet DTO d'alerte pour la création.
     * - Initialise les champs manquants comme la date (si non précisée) et la date de création.
     * - Passe les informations à un gestionnaire (manager) pour créer et sauvegarder l'alerte.
     *
     * @param Request $request La requête HTTP contenant les données nécessaires pour créer une alerte.
     *
     * @return Response Une réponse JSON contenant les informations de l'alerte créée ou des détails spécifiques.
     */
    #[Route('/api/createAlerte', name: 'app_create_alerte')]
    public function createAlerte(Request $request, PlateformeRepository $plateformeRepo, ProspectRepository $prospectRepository): Response
    {
        $data = json_decode($request->getContent(), true);

        switch ($data['plateforme']) {
            case 'NOT':
                $plateforme = $plateformeRepo->findOneBy(["libelle" => 'NOT']);
                break;
            case 'EP':
                $plateforme = $plateformeRepo->findOneBy(["libelle" => 'EP']);
                break;
            case 'NR':
                $plateforme = $plateformeRepo->findOneBy(["libelle" => 'NR']);
                break;
            default:
                $plateforme = $plateformeRepo->findOneBy(["libelle" => 'NOT']);
        }

        if ($data['type'] === "client") {
            $this->alerteDTO->id_client = $data['id_client'];
        } else {
            $prospect = $prospectRepository->findOneBy(["id" => $data['id_client']]);
            $this->alerteDTO->prospect = $prospect;
        }
        $this->alerteDTO->sujet = $data['sujet'];
        $this->alerteDTO->categorie = $data['categorie'];
        $this->alerteDTO->commentaire = $data['commentaire'];
        $this->alerteDTO->cree_par = $this->getUser();;
        $this->alerteDTO->plateforme_client_id = $plateforme;
        $this->alerteDTO->date_debut= $data['dates']["debut"];
        $this->alerteDTO->created_at = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris'));
        $this->alerteDTO->masquer = false;
        $result = $this->alerteManager->createAlerte($this->alerteDTO);

        if($result){
            return $this->json($result, 200, [], ['groups' => 'alerte_client']);
        }else{
            return $this->json($result, 500);
        }
    }

    /**
     * Met à jour une alerte existante dans la base de données.
     *
     * @param Request $request Données de la requête HTTP contenant les informations de l'alerte à modifier.
     *
     * @return Response Réponse HTTP contenant le résultat de la mise à jour et les données de l'alerte modifiée.
     */
    #[Route('/api/update/alerte/{id}', name: 'app_update_alerte')]
    public function updateAlerte(Alerte $alerteToEdit, Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        $this->alerteDTO->sujet = $data['sujet'];
        $this->alerteDTO->categorie = $data['categorie'];
        $this->alerteDTO->commentaire = $data['commentaire'];
        $this->alerteDTO->date_debut = $data['date_debut'] ?? $data['dates']['debut'];
        $this->alerteDTO->date_fin = $data['date_fin'] ?? $data['dates']['fin'];
        $this->alerteDTO->updated_at = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris'));
        $this->alerteDTO->masquer = $data['masquer'];

        $result = $this->alerteManager->updateAlerte($alerteToEdit, $this->alerteDTO);
        if ($result) {
            return $this->json(['success' => true, $result], 200, [], ['groups' => 'alerte_client']);
        } else {
            return $this->json($result, 500);
        }
    }

    /**
     * Traite une alerte en mettant à jour son état.
     *
     * Cette méthode récupère une alerte en fonction de son identifiant,
     * met à jour son état ainsi que les informations concernant l'utilisateur
     * ayant traité l'alerte. Enfin, elle enregistre les modifications.
     *
     *
     * @return Response Une réponse JSON contenant le résultat de la mise à jour de l'alerte.
     */
    #[Route('/api/traiterAlerte/{id}', name: 'app_traiter_alerte')]
    public function traiterAlerte(Alerte $alerte): Response
    {
        $user = $this->getUser();

        $this->alerteDTO->traite_par = $user;
        $this->alerteDTO->updated_at = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris'));

        $result = $this->alerteManager->traiteAlerte($alerte, $this->alerteDTO);

        return $this->json($result, 200, [], ['groups' => 'alerte_client']);
    }

    #[Route('/api/newDateReportAlerte/{id}', name: 'app_report_date_alerte', methods: ['POST'])]
    public function reportDateAlerte(Alerte $alerte, Request $request): Response
    {
        $date_report = json_decode($request->getContent(), true)['date_report'];
        $alerteDTO = new AlerteDTO();
        $alerteDTO->reporte_par = $this->getUser();
        $alerteDTO->date_report = new \DateTimeImmutable($date_report . 'T23:59', new \DateTimeZone('Europe/Paris'));
        $alerteReported = $this->alerteManager->reporterAlerte($alerte, $alerteDTO);

        if($alerteReported){
            return $this->json($alerteReported, 200, [], ['groups' => 'alerte_client']);
        }else{
            return $this->json(["error" => "une erreur est survenue lors de l'enregistrement de la date de report"], 500);
        }

    }


    /**
     * Compte le nombre d'alertes non traitées et non masquées depuis un an.
     * 
     * 
     */
     
    #[Route('/api/count/alertes', name: 'app_count_alertes')]
    public function countAlertes(): Response
    {
        $countArray = $this->alerteRepository->findAllAlertesSinceOneYear();
        $count = count($countArray);
        return $this->json( $count, 200, []);
    }

    /**
     * Récupère toutes les alertes depuis un an.
     * non traitées et non masquées.
     *
     * @return Response Retourne la liste des alertes depuis un an au format JSON.
     */
    #[Route('/api/getAllAlertesForOneYear', name: 'app_get_all_alertes_since_one_year')]
    public function getAllAlertesSinceOneYear(): Response
    {
        $listeAlertes = $this->alerteRepository->findAllAlertesSinceOneYear();
    
        return $this->json( $listeAlertes, 200, [], ['groups' => 'allAlertes']);
    }


}
