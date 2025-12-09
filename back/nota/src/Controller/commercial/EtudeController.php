<?php

namespace App\Controller\commercial;

use App\Entity\Etude;
use App\Manager\EtudeManager;
use App\Repository\FormeJuridiqueRepository;
use App\Repository\UserRepository;
use App\Service\EmailingService;
use App\Service\Tools;
use App\Repository\EtudeRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class EtudeController extends AbstractController
{
    public function __construct(
        private readonly Tools           $tools,
        private EtudeRepository          $etudeRepository,
        private NormalizerInterface      $normalizer,
        private readonly EmailingService $emailingService,
        private UserRepository           $userRepository,
        private EtudeManager             $etudeManager,
    )
    {
    }

    #[Route('/commercial/getInfosClient/{id}', name: 'app_commercial_get_infos_etude', methods: ['GET'])]
    public function getInfosClient(Etude $etude): Response
    {
        $superAdmin = $this->tools->getSuperAdminOfEtude($etude);

        return $this->json(['etude' => $etude, 'admin' => $superAdmin], 200, [], ['groups' => 'commercial_fiche_client']);

    }


    #[Route('/commercial/getInfosAllClientOfThisEtude/{id}', name: 'app_commercial_get_infos_all_client', methods: ['GET'])]
    public function getInfosAllClientOfThisEtude(Etude $etude): Response
    {
        $usersOfEtude = $etude->getUsers();
        return $this->json(['etude' => $etude, 'usersOfEtude' => $usersOfEtude], 200, [], ['groups' => 'commercial_fiche_client']);
    }

    #[Route('/commercial/sendMailPriseRendezVous', name: 'app_send_mail_prise-rendes_vous', methods: ['post'])]
    public function sendMailPriseRendezVous(Request $request, UserRepository $userRepository): Response
    {
        $data = json_decode($request->getContent(), true);
        $users = [];
        foreach ($data['emailClient'] as $user) {
            $userData = $userRepository->findOneBy(['email' => $user]) ?? $user;
            $users[] = $userData;
        }
        $this->emailingService->sendMailPriseRendezVous($users, $data);

        return $this->json(['rdv' => $data], 200, []);
    }


    #[Route('/commercial/getInfosContactEtude/{id}', name: 'app_commercial_get_infos_contact_etude_rdv_alertes')]
    public function getInfosContactEtude(Etude $etude): Response
    {
        $email = $this->tools->getSuperAdminOfEtude($etude)->getEmail();

        $result = [
            'societe' => $etude->getSociete(),
            'telephone' => $etude->getTelephone(),
            'mail' => $email
        ];

        return $this->json($result, 200, [], ['groups' => 'commercial_rdv_alertes']);
    }


    #[Route('/commercial/clients/recents', name: 'api_clients_recents', methods: ['GET'])]
    public function getRecentClients(): Response
    {

        $etudes = $this->etudeRepository->findNewEtudes();

        $data = array_map(function ($etude) {
            return [
                ...$this->normalizer->normalize($etude, null, ['groups' => 'new_etude']),
                'plateforme' => 'NOT',
            ];
        }, $etudes);

        return $this->json($data);
    }

    #[Route('/commercial/count/clients/recents', name: 'api_clients_count_recents', methods: ['GET'])]
    public function getCountRecentClients(): Response
    {
        $countArray = $this->etudeRepository->findAllCountNewEtudes();
        $count = count($countArray);
        return $this->json($count, 200, []);
    }


    #[Route('/commercial/clients/periode-essai', name: 'api_clients_periode_essai', methods: ['GET'])]
    public function getClientsPeriodeEssai(): Response
    {

        $etudes = $this->etudeRepository->findEtudesPE();

        $data = array_map(function ($etude) {
            return [
                ...$this->normalizer->normalize($etude, null, ['groups' => 'periode_essai']),
                'plateforme' => 'NOT',
            ];
        }, $etudes);

        return $this->json($data);
    }

    #[Route('/commercial/count/clients/periode-essai', name: 'api_clients_count_periode_essai', methods: ['GET'])]
    public function getCountClientsPeriodeEssai(): Response
    {

        $countEtudes = $this->etudeRepository->findCountEtudesPE();
        return $this->json($countEtudes, 200, []);
    }


    #[Route('/commercial/clients/fin-de-pack', name: 'api_clients_fin_pack', methods: ['GET'])]
    public function getClientsFinPAck(): Response
    {

        $etudes = $this->etudeRepository->findEtudesFinPack();

        $data = array_map(function ($etude) {
            return [
                ...$this->normalizer->normalize($etude, null, ['groups' => 'fin_de_pack']),
                'plateforme' => 'NOT',
            ];
        }, $etudes);

        return $this->json($data);
    }

    #[Route('/commercial/count/finPack', name: 'api_clients_fin_pack_count', methods: ['GET'])]
    public function getCountClientsFinPack(): Response
    {
        $countArray = $this->etudeRepository->findCountEtudesFinPack();
        $count = count($countArray);
        return $this->json($count, 200, []);
    }


    #[Route('/commercial/getAllEtudes', name: 'api_get_all_etudes', methods: ['GET'])]
    public function getAllEtudes(): Response
    {
        $etudes = $this->etudeRepository->findAll();
        $listEtudes = [];
        foreach ($etudes as $etude) {
            $listEtudes[$etude->getId()] = $etude->getSociete();
        }
        return $this->json($listEtudes, 200, []);
    }

    #[Route('/commercial/getAllEtudesByDepartement', name: 'api_get_all_etudes_by_departement')]
    public function getAllEtudesByDepartement(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        $etudes = $this->etudeRepository->findByDepartements($data);

        return $this->json($etudes, 200, [], ['groups' => 'for_alerte_accueil']);
    }

    #[Route('/commercial/getAllEtudesForExport', name: 'api_get_all_etudes_for_export', methods: ['GET'])]
    public function getAllEtudesForExport(): Response
    {
        $etudes = $this->etudeRepository->findAll();
        $result = [];

        foreach ($etudes as $etude) {
            $superAdmin = $this->tools->getSuperAdminOfEtude($etude);

            $result[] = [
                'id' => $etude->getId(),
                'societe' => $etude->getSociete(),
                'adresse' => $etude->getAdresse(),
                'cp' => $etude->getCp(),
                'ville' => $etude->getVille(),
                'responsable' => $superAdmin ? strtoupper($superAdmin->getNom()) . ' ' . $superAdmin->getPrenom() : null,
                'siren' => $etude->getSiren(),
            ];
        }

        return $this->json($result, 200);
    }


    #[Route('/commercial/checkCrpcen', name: 'app_commercial_check_crpcen', methods: ['POST'])]
    public function checkCrpcen(Request $request): Response
    {
        $crpcen = $request->request->get('crpcen');

        $alreadyExist = $this->etudeRepository->findOneBy(['crpcen' => $crpcen]);

        if ($alreadyExist) {
            return new Response(1);
        } else {
            return new Response(0);
        }
    }

    #[Route('/commercial/checkEmail', name: 'app_commercial_check_email', methods: ['POST'])]
    public function checkEmail(Request $request): Response
    {
        $email = $request->request->get('email');
        $alreadyExist = $this->userRepository->findOneBy(['email' => $email]);

        if ($alreadyExist) {
            return new Response(1);
        } else {
            return new Response(0);
        }
    }

    #[Route('/commercial/getStatistiques/clients', name: 'get_statistiques_clients', methods: ['GET'])]
    public function getStatistiquesClients(): JsonResponse
    {
        $clients = $this->etudeRepository->findStatsClientAndEssai();
        $result = [
            'today' => $clients['today'],
            'yesterday' => $clients['yesterday'],
            'week' => $clients['week'],
            'lastWeek' => $clients['lastWeek'],
            'month' => $clients['month'],
            'lastMonth' => $clients['lastMonth'],
            'year' => $clients['year'],
            'lastYear' => $clients['lastYear'],
        ];

        return $this->json($result, 200, []);
    }

    #[Route('/commercial/getStatistiques/essais', name: 'get_statistiques_essai', methods: ['GET'])]
    public function getStatistiquesEssais(): JsonResponse
    {
        $clients = $this->etudeRepository->findStatsClientAndEssai(true);
        $result = [
            'today' => $clients['today'],
            'yesterday' => $clients['yesterday'],
            'week' => $clients['week'],
            'lastWeek' => $clients['lastWeek'],
            'month' => $clients['month'],
            'lastMonth' => $clients['lastMonth'],
            'endIn2Days' => $clients['endIn2Days'],
        ];

        return $this->json($result, 200, []);
    }

    #[Route('/commercial/getSearch/clients', name: 'get_search_clients', methods: ['POST'])]
    public function getSearchClients(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $echecs = $this->etudeRepository->findSearch($data['period']);
        $data = array_map(function ($echec) {
            return [
                ...$this->normalizer->normalize($echec, null, ['groups' => 'new_etude']),
                'plateforme' => 'NOT',
            ];
        }, $echecs);

        return $this->json($data, 200);
    }

    #[Route('/commercial/getSearch/essais', name: 'get_search_essais', methods: ['POST'])]
    public function getSearchEssais(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $echecs = $this->etudeRepository->findSearch($data['period'], true);
        $data = array_map(function ($echec) {
            return [
                ...$this->normalizer->normalize($echec, null, ['groups' => 'periode_essai']),
                'plateforme' => 'NOT',
            ];
        }, $echecs);

        return $this->json($data, 200);
    }


    #[Route('/commercial/getListeFormeJuridique', name: 'app_commercial_get_liste_formes_juridiques', methods: ['GET'])]
    public function getListeFormeJuridique(Request $request, FormeJuridiqueRepository $formeJuridiqueRepository): Response
    {
        return $this->json($formeJuridiqueRepository->findAll(), 200, [], ["groups" => "liste_fj"]);
    }

    #[Route('/commercial/prospect-to-client', name: 'app_commercial_prospect_to_client', methods: ['POST'])]
    public function prospectToClient(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        if (!$data) {
            return $this->json(["error" => true, "message" => "les donnees sont vides"]);
        }

        $response = $this->etudeManager->transformToClient($data);
        return $this->json($response);
    }

    #[Route('/commercial/getEtudeIdByCrpcen', name: 'app_get_etude_id_by_crpcen')]
    public function getEtudeIdByCrpcen(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $etude = $this->etudeRepository->findOneBy(['crpcen' => $data['crpcen']]);
        return $this->json($etude, 200, [], ['groups' => 'etude_id']);
    }


}


