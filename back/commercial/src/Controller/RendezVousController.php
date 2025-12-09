<?php

namespace App\Controller;

use App\Dto\RendezVousDTO;
use App\Entity\RendezVous;
use App\Manager\RendezVousManager;
use App\Repository\PlateformeRepository;
use App\Repository\ProspectRepository;
use App\Repository\RendezVousRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RendezVousController extends AbstractController
{

    public function __construct(
        private RendezVousDTO        $rendezVousDTO,
        private RendezVousManager    $rendezVousManager,
        private RendezVousRepository $rendezVousRepository,
        private EntityManagerInterface $em,
    ) {}

    /**
     * Récupère les rdv d'un client et met à jour l'état en fonction de la date
     * @param Request $request
     */
    #[Route('/api/getAllRendezVousByClient', name: 'app_rendez-vous_by_client')]
    public function getAllRendezVousByClient(Request $request, PlateformeRepository $plateformeRepository)
    {
        $data = json_decode($request->getContent(), true);
        $clientId = $data['clientId'];
        $plateformeLibelle = $data['plateforme'];
        $plateforme = $plateformeRepository->findOneBy(['libelle' => $plateformeLibelle]);

        if(!$clientId || !$plateforme){
            return $this->json(['error' => 'Des informations sont incorrectes ou manquantes', 500]);
        }
        $listRendezVous = $this->rendezVousRepository->findAllByClientFromOneYear($clientId, $plateforme->getId());
        $now = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris'));
        foreach ($listRendezVous as $rdv) {
            $dateFin = (new \DateTimeImmutable($rdv->getDateFin()->format('Y-m-d H:i'), new \DateTimeZone('Europe/Paris')));
            if ($dateFin < $now && $rdv->getEtat() === false) {
                $rdv->setEtat(true);
                $this->em->persist($rdv);
            }
        }
        $this->em->flush();
        return $this->json($listRendezVous, 200, [], ['groups' => 'allRendezVous']);
    }

    #[Route('/api/getAllRendezVousByProspect', name: 'app_rendez-vous_by_prospect')]
    public function getAllRendezVousByProspect(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $prospectId = $data['prospectId'];


        if(!$prospectId){
            return $this->json(['error' => 'Des informations sont incorrectes ou manquantes', 500]);
        }
        $listRendezVous = $this->rendezVousRepository->findAllByProspectFromOneYear($prospectId);

        $now = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris'));
        
        foreach ($listRendezVous as $rdv) {
            $dateFin = (new \DateTimeImmutable($rdv->getDateFin()->format('Y-m-d H:i'), new \DateTimeZone('Europe/Paris')));
            if ($dateFin < $now && $rdv->getEtat() === false) {
                $rdv->setEtat(true);
                $this->em->persist($rdv);
            }
        }
        $this->em->flush();
        return $this->json($listRendezVous, 200, [], ['groups' => 'allRendezVous']);
    }
    
      /**
     * Récupère les rdv d'un client et met à jour l'état en fonction de la date
     * @param Request $request
     */
    #[Route('/api/getAllRendezVousForOneYear', name: 'app_rendez-vous_since_one_year')]
    public function getAllRendezVousSinceOneYear()
    {
      $listRendezVous = $this->rendezVousRepository->findAllRendezVousAvenir();
       return $this->json($listRendezVous, 200, [], ['groups' => 'allRendezVous']);
    }

    /**
     * Récupere toute les rendez-vous d'un client à partir du mois de la date du jour
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\JsonResponse
     */
    #[Route('/api/getAllRendezVousByClientFromToday', name: 'app_rendez-vous_by_client_from_today')]
    public function getAllRendezVousByClientFromToday(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $thisMonth = new \DateTime();
        $listRendezVous = $this->rendezVousRepository->findAllByClientStartAt($data, $thisMonth);

        $month = [];
        foreach ($listRendezVous as $rendezVous) {
            $monthKey = $rendezVous->getDateDebut()->format('Y-m');
            if (!isset($month[$monthKey])) {
                $month[$monthKey] = [];
            }
            $month[$monthKey][] = $rendezVous;
        }

        return $this->json($month, 200, [], ['groups' => 'allRendezVous']);
    }

    #[Route('/api/getAllRendezVousByProspectFromToday', name: 'app_rendez-vous_by_propspect_from_today')]
    public function getAllRendezVousByProspectFromToday(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $thisMonth = new \DateTime();
        $listRendezVous = $this->rendezVousRepository->findAllByProspectStartAt($data, $thisMonth);

        $month = [];
        foreach ($listRendezVous as $rendezVous) {
            $monthKey = $rendezVous->getDateDebut()->format('Y-m');
            if (!isset($month[$monthKey])) {
                $month[$monthKey] = [];
            }
            $month[$monthKey][] = $rendezVous;
        }

        return $this->json($month, 200, [], ['groups' => 'allRendezVous']);
    }


    /**
     * Crée un rendez-vous pour un client spécifique à partir des données reçues dans la requête.
     *
     * - Récupère l'utilisateur authentifié.
     * - Décode les données JSON du corps de la requête.
     * - Récupère le client correspondant à l'ID fourni.
     * - Associe les données à un objet DTO de rendez-vous pour la création.
     * - Initialise les champs manquants comme la date (si non précisée) et la date de création.
     * - Passe les informations à un gestionnaire (manager) pour créer et sauvegarder le rendez-vous.
     *
     * @param Request $request La requête HTTP contenant les données nécessaires pour créer un rendez-vous.
     *
     * @return Response Une réponse JSON contenant les informations de l'alerte créée ou des détails spécifiques.
     */
    #[Route('/api/createRendezVous', name: 'app_create_rendez_vous')]
    public function createRendezVous(Request $request, PlateformeRepository $plateformeRepo, ProspectRepository $prospectRepository): Response
    {
        $user = $this->getUser();
        $data = json_decode($request->getContent(), true);
//        $secteur = $departementRepository->findOneBy(['numero' => $data['departement']])->getSecteurId();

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
            $this->rendezVousDTO->id_client = $data['id_client'];
        } else {
            $prospect = $prospectRepository->findOneBy(["id" => $data['id_client']]);
            $this->rendezVousDTO->prospect = $prospect;
        }
        $this->rendezVousDTO->plateforme_client_id = $plateforme;
        $this->rendezVousDTO->sujet = $data['sujet'];
        $this->rendezVousDTO->categorie = $data['categorie'];
        $this->rendezVousDTO->commentaire = $data['commentaire'];
        $this->rendezVousDTO->cree_par = $user;
        $this->rendezVousDTO->attribue_a = $data['attribue_a'];
        $this->rendezVousDTO->email_client = $data['emailClient'];
        $this->rendezVousDTO->masquer = false;
        $this->rendezVousDTO->date_debut = $data['dates']["debut"];
        $this->rendezVousDTO->date_fin = $data['dates']["fin"];
//        if ($data['date']) {
//            $this->rendezVousDTO->date = $data['date'];
//        } else {
//            $this->rendezVousDTO->date = null;
//        }

        $this->rendezVousDTO->created_at = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris'));
        $result = $this->rendezVousManager->createRendezVous($this->rendezVousDTO);

        if($result){
            return $this->json($result, 200, [], ['groups' => 'rendez-vous_client']);
        }else{
            return $this->json($result, 500);
        }
    }

    /**
     * Met à jour un rendez-vous existant dans la base de données.
     *
     * @param Request $request Données de la requête HTTP contenant les informations du rendez-vous à modifier.
     *
     * @return Response Réponse HTTP contenant le résultat de la mise à jour et les données du rendez-vous modifiée.
     */
    #[Route('/api/update/rendez-vous/{id}', name: 'app_update_rendez_vous')]
    public function updateRendezVous(RendezVous $rdvToEdit, Request $request): Response
    {
        $data = json_decode($request->getContent(), true);

        $this->rendezVousDTO->sujet = $data['sujet'];
        $this->rendezVousDTO->categorie = $data['categorie'];
        $this->rendezVousDTO->commentaire = $data['commentaire'];
        $this->rendezVousDTO->date_debut = $data['date_debut'] ?? $data['dates']['debut'];
        $this->rendezVousDTO->date_fin = $data['date_fin'] ?? $data['dates']['fin'];
        $this->rendezVousDTO->updated_at = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris'));
        $this->rendezVousDTO->masquer = $data['masquer'];
        $this->rendezVousDTO->attribue_a = $data['attribue_a'];

        $result = $this->rendezVousManager->updateRendezVous($rdvToEdit, $this->rendezVousDTO);

        if ($result) {
            return $this->json(['success' => true, $result], 200, [], ['groups' => 'rendez-vous_client']);
        } else {
            return $this->json($result, 500);
        }

    }

    /**
     * Traite un rendez-vous en mettant à jour son état.
     *
     * Cette méthode récupère un rendez-vous en fonction de son identifiant et met à jour son état.
     * Enfin, elle enregistre les modifications.
     *
     * @param Request $request La requête HTTP contenant les données du rendez-vous à traiter.
     *
     * @return Response Une réponse JSON contenant le résultat de la mise à jour du rendez-vous.
     */
    #[Route('/api/traiteRendezVous', name: 'app_traite_rendez_vous')]
    public function traiteRendezVous(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        $alerteToEdit = $this->rendezVousRepository->findOneBy(['id' => $data['id_alerte']]);
        $this->rendezVousDTO->etat = $data['etat'];
        $this->rendezVousDTO->updated_at = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris'));

        $result = $this->rendezVousManager->traiteRendezVous($alerteToEdit, $this->rendezVousDTO);

        return $this->json($result, 200, [], ['groups' => 'rendez-vous_client']);
    }

    #[Route('/api/masquerRendezVous/{id}', name: 'app_masquer_rendez_vous')]
    public function masquerRendezVous(RendezVous $rdv, Request $request): Response
    {
        try{
            $rdv->setMasquer(true);
            $this->em->flush();
            return $this->json(['success' => true], 200);
        }catch (\Exception $e){
            return $this->json(['success' => false], 500);
        }
    }

    
    #[Route('/api/count/rdv', name: 'app_count_rdv')]
    public function countAlertes(): Response
    {
        $countArray = $this->rendezVousRepository->findAllRendezVousAvenir();
        $count = count($countArray);
        return $this->json( $count, 200, []);
    }

}
