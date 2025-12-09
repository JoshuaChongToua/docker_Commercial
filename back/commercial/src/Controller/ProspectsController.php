<?php

namespace App\Controller;

use App\Dto\ProspectDTO;
use App\Entity\Prospect;
use App\Entity\StatutProspect;
use App\Entity\SuiviStatutProspect;
use App\Manager\ProspectManager;
use App\Repository\ActiviteRepository;
use App\Repository\ImportProspectRepository;
use App\Repository\PlateformeRepository;
use App\Repository\ProspectRepository;
use App\Repository\StatutProspectRepository;
use App\Repository\SuiviStatutProspectRepository;
use Doctrine\ORM\EntityManagerInterface;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ProspectsController extends AbstractController
{
    private $urlApiNRU;

    public function __construct(
        private ActiviteRepository       $activiteRepository,
        private StatutProspectRepository $statutProspectRepository,
        private ProspectRepository       $prospectRepository,
        private PlateformeRepository     $plateformeRepository,
        private ProspectManager          $prospectManager,
        private ValidatorInterface       $validator,
        private HttpClientInterface      $httpClient,
        private EntityManagerInterface   $em,
    )
    {
        if ($_ENV['APP_ENV'] === 'dev') {
            $this->urlApiNRU = $_ENV['API_NOTA_RISQUES'];
        } else {
            $this->urlApiNRU = $_ENV['API_NOTA_RISQUES_PROD'];
        }
    }


    #[Route('/api/getInfosProspect/{id}', name: 'app_get_infos_prospect')]
    public function getInfosProspect(Prospect $prospect): Response
    {
        return $this->json($prospect, Response::HTTP_OK, [], ['groups' => 'info_prospect']);
    }

    //statut 1 : Non qualifies
    //statut 2 : A contacter
    //statut 3 : Contactés
    //statut 4 : Rdv Fixe
    //statut 5 : A recontacter
    //statut 6 : Pas intéressés
    //statut 7 : Importés
    #[Route('/api/getAllProspectsByStatus/{id}', name: 'app_get_prospects_by_status')]
    public function getAllProspectsByStatus(StatutProspect $statutProspect): Response
    {
        $secteur = $this->getUser()->getDepartements();
        $tabDepartements = [];
        foreach ($secteur as $dep) {
            $tabDepartements[] = $dep->getNumero();
        }
        $result = $this->prospectRepository->findBySecteur($tabDepartements, $statutProspect->getId());
        return $this->json($result, Response::HTTP_OK, [], ['groups' => 'info_prospect']);
    }

    #[Route('/api/getCountProspectsByStatus', name: 'app_prospects_get_count_by_status')]
    public function getCountProspectsByStatus(): Response
    {
        $secteur = $this->getUser()->getDepartements();
        $tabDepartements = [];
        foreach ($secteur as $dep) {
            $tabDepartements[] = $dep->getNumero();
        }
        $result = $this->statutProspectRepository->countByStatus($tabDepartements);
        return $this->json($result, Response::HTTP_OK);
    }

    #[Route('/api/getListeStatuts', name: 'app_prospects_get_liste_status')]
    public function getListeStatuts(): Response
    {
        return $this->json($this->statutProspectRepository->findBy([], ['id' => 'ASC']), Response::HTTP_OK, [], ['groups' => 'liste_statuts']);
    }

    #[Route('/api/getListeActivites', name: 'app_prospects_get_liste_activites')]
    public function getListeActivites(): Response
    {
        return $this->json($this->activiteRepository->findAll(), Response::HTTP_OK, [], ['groups' => 'liste_activites']);
    }

    #[Route('/api/getAllPlateformes', name: 'app_prospects_get_all_plateformes')]
    public function getAllPlateformes(): Response
    {
        return $this->json($this->plateformeRepository->findAll(), Response::HTTP_OK, [], ['groups' => 'info_prospect']);
    }

    #[Route('/api/recherche-prospects', name: 'app_recherche_prospects', methods: ['POST'])]
    public function rechercheProspects(Request $request, ProspectRepository $prospectRepository): Response
    {
        $data = json_decode($request->getContent(), true);
        $prospects = $prospectRepository->findProspectsByCriteres($data);
        return $this->json($prospects, Response::HTTP_OK, [], ['groups' => 'info_prospect']);
    }

    #[Route('/api/createProspect', name: 'app_prospects_create')]
    public function createProspect(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);

        try {
            $newProspectDTO = new ProspectDTO();
            $newProspectDTO->societe = $data['societe'];
            $newProspectDTO->crpcen = $data['crpcen'] ?? null;
            $newProspectDTO->email = $data['email'];
            $newProspectDTO->telephone = $data['telephone'];
            $newProspectDTO->nom = $data['nom'] ?? null;
            $newProspectDTO->prenom = $data['prenom'] ?? null;
            $newProspectDTO->adresse = $data['adresse'];
            $newProspectDTO->cp = $data['cp'];
            $newProspectDTO->ville = $data['ville'];
            $newProspectDTO->activite = $this->activiteRepository->find($data['activite']);
            $newProspectDTO->statut = $this->statutProspectRepository->find($data['statut']);
            $newProspectDTO->plateforme = $this->plateformeRepository->find($data['plateforme']);

            if ($this->checkDoublonCrpcenClient($newProspectDTO)) {
                return $this->json(['doublon' => 'crpcen', 'message' => 'Un compte client existe deja avec ce CRPCEN'], 200);
            }
            if ($this->checkDoublonCrpcenProspect($newProspectDTO)) {
                return $this->json(['doublon' => 'crpcen', 'message' => 'Un prospect existe deja avec ce CRPCEN'], 200);
            }
            if ($this->checkDoublonEmailClientPlateformeClient($newProspectDTO)) {
                return $this->json(['doublon' => 'mail', 'message' => 'Cette adresse est deja rattachée à un client'], 200);
            }
            if ($this->prospectManager->checkDoublonEmailProspect($newProspectDTO)) {
                return $this->json(['doublon' => 'mail', 'message' => 'Cette adresse est deja rattachée à un prospect'], 200);
            }


            $errors = $this->validator->validate($newProspectDTO);

            if (count($errors) > 0) {
                return $this->json(['error' => $this->validator->validate($newProspectDTO)], Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            $result = $this->prospectManager->saveProspect($newProspectDTO, $this->getUser());

            if ($result) {
                return $this->json(['success' => true, 'message' => 'prospect crée avec succès'], Response::HTTP_CREATED, [], ['groups' => 'info_prospect']);
            } else {
                return $this->json(['error' => true, 'message' => 'une erreur est survenue lors de la création du prospect'], Response::HTTP_INTERNAL_SERVER_ERROR);
            }

        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/api/getStatutProspect/{id}', name: 'app_get_statut_prospect', methods: ['GET'])]
    public function getStatutProspect(Prospect $prospect, SuiviStatutProspectRepository $suiviStatutProspectRepository): Response
    {
        $suivi = $suiviStatutProspectRepository->findBy(['prospect' => $prospect->getId()], ['id' => 'DESC']);
        return $this->json($suivi, Response::HTTP_OK, [], ['groups' => 'info_suivi_statut_prospect']);
    }

    #[Route('/api/import-prospects/preview', name: 'app_preview_import_prospect', methods: ['POST'])]
    public function previewImportProspects(Request $request): Response
    {
        $file = $request->files->get('file');
        if (!$file) {
            return $this->json(['error' => 'No file'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
        $leFichier = new UploadedFile($file->getPathname(), $file->getFilename());

        $spreadsheet = IOFactory::load($leFichier->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);
        $data = [];
        $alphabet = range('A', 'Z');

        for ($row = 2; $row <= $highestRow; ++$row) {
            $rowData = [];
            for ($col = 1; $col <= $highestColumnIndex; ++$col) {
                $coordonnees = $alphabet[$col - 1] . $row;
                $enteteColonne = $alphabet[$col - 1] . '1';
                $cellValue = $sheet->getCell($coordonnees)->getValue();
                $rowData[$sheet->getCell($enteteColonne)->getValue()] = $cellValue;
            }
            $data[] = $rowData;
        }

        if (empty($data)) {
            return $this->json(['empty' => 'Aucune valeur dans le fichier'], Response::HTTP_OK);
        }
        return $this->json($data, Response::HTTP_OK);
    }

    #[Route('/api/import-prospects', name: 'app_import_prospect', methods: ['POST'])]
    public function importProspects(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        if (!$data) {
            return $this->json(['message' => 'aucune valeur trouvée'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
        $result = $this->prospectManager->importProspect($data, $this->getUser());

        if ($result) {
            return $this->json($result, Response::HTTP_OK);
        } else {
            return $this->json($result, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/api/historique-importation', name: 'app_historique_importation', methods: ['GET'])]
    public function getHistoriqueImportation(ImportProspectRepository $importProspectRepository): Response
    {
        return $this->json($importProspectRepository->findBy([], ['id' => 'DESC']), Response::HTTP_OK, [], ['groups' => 'info_historique_importation']);
    }

    #[Route('/api/edit-statut-prospect/{id}', name: 'app_edit_statut_prospect', methods: ['POST'])]
    public function editStatutProspect(Prospect $prospect, Request $request, StatutProspectRepository $statutProspectRepository): Response
    {
        $data = json_decode($request->getContent(), true);
        $newStatut = $statutProspectRepository->find($data);
        try {
            $prospect->setStatut($newStatut);
            $this->em->persist(
                (new SuiviStatutProspect())
                    ->setProspect($prospect)
                    ->setCreatedAt(new \DateTimeImmutable())
                    ->setUser($this->getUser())
                    ->setStatutProspect($newStatut)
            );
            $this->em->flush();
            return $this->json(["success" => true, "message" => "changement de statut réalisé avec succès"], Response::HTTP_OK);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/api/edit-infos-prospect/{id}', name: 'app_commercial_edit_infos_prospect')]
    public function editInfoProspect(Prospect $prospect, Request $request): Response
    {
        if (!$prospect) {
            return $this->json('prospect introuvable', 404);
        }
        $data = json_decode($request->getContent(), true);
        try {
            $newProspectDTO = new ProspectDTO();
            $newProspectDTO->id = $data['id'];
            $newProspectDTO->societe = $data['societe'];
            $newProspectDTO->crpcen = $data['crpcen'] ?? null;
            $newProspectDTO->siren = $data['siren'];
            $newProspectDTO->plateforme = $this->plateformeRepository->find($data['plateforme']);
            $newProspectDTO->activite = $this->activiteRepository->find($data['activite']);
            $newProspectDTO->logiciel = $data['logiciel'] ?? null;
            $newProspectDTO->civilite = $data['civilite'];
            $newProspectDTO->nom = $data['nom_dirigeant'];
            $newProspectDTO->prenom = $data['prenom_dirigeant'];
            $newProspectDTO->telephone = $data['telephone'];
            $newProspectDTO->email = $data['mail'];
            $newProspectDTO->adresse = $data['adresse'];
            $newProspectDTO->cp = $data['code_postal'];
            $newProspectDTO->ville = $data['ville'];
            $newProspectDTO->forme_juridique = $data['forme_juridique'];
            $newProspectDTO->informations_complementaires = $data['informations_complementaires'];

            if ($this->checkDoublonCrpcenClient($newProspectDTO)) {
                return $this->json(['doublon' => 'crpcen', 'message' => 'Un compte client existe deja avec ce CRPCEN'], 200);
            }
            if ($this->checkDoublonCrpcenProspect($newProspectDTO)) {
                return $this->json(['doublon' => 'crpcen', 'message' => 'Un prospect existe deja avec ce CRPCEN'], 200);
            }
            if ($this->checkDoublonEmailClientPlateformeClient($newProspectDTO)) {
                return $this->json(['doublon' => 'mail', 'message' => 'Cette adresse est deja rattachée à un client'], 200);
            }
            if ($this->prospectManager->checkDoublonEmailProspect($newProspectDTO)) {
                return $this->json(['doublon' => 'mail', 'message' => 'Cette adresse est deja rattachée à un prospect'], 200);
            }

            $result = $this->prospectManager->editInfoProspect($prospect, $newProspectDTO);

            if ($result) {
                return $this->json(['success' => true, 'message' => 'prospect modifié avec succès'], Response::HTTP_CREATED, [], ['groups' => 'info_prospect']);
            } else {
                return $this->json(['error' => true, 'message' => 'une erreur est survenue lors de la modification du prospect'], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/api/migrateAlertesCommentairesRdv/{id}', name: 'app_migration_alertes_commentaires_rdv', methods: ['POST'])]
    public function migrationAlertesCommentairesRdv(Prospect $prospect, Request $request): Response{
        $data = json_decode($request->getContent(), true);
        if(!$data){
            return $this->json(["error" => true, "message" => "les donnees sont vides"]);
        }
        $newIdEtude = $data['id_client'];
        $plateforme = $data['plateforme_client'];

        $reponse = $this->prospectManager->updateAlertesCommentairesRdv($prospect, $newIdEtude, $plateforme);

        return $this->json($reponse);
    }

    #[Route('/api/masquerProspect/{id}', name: 'app_masquer_prospect', methods: ['GET'])]
    public function masquerProspect(Prospect $prospect): Response{
        try{
            $prospect->setMasque(true);
            $this->em->flush();
            return $this->json(['success' => true]);
        }catch (\Exception $e){
            return $this->json(['error' => true, 'message' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    private function checkDoublonCrpcenClient(ProspectDTO $newProspectDTO)
    {
        //Cas de NRU --> plateforme = 1. Check si etude existe deja avec ce crpcen
        if ($newProspectDTO->plateforme->getId() == 1) {
            //check prospects
            $retour = $this->httpClient->request('POST', $this->urlApiNRU . '/commercial/checkCrpcen', ['body' => ['crpcen' => $newProspectDTO->crpcen]]);
            if ($retour->getContent() == 1) {
                return true;
            } else {
                return false;
            }
        }
    }

    private function checkDoublonCrpcenProspect(ProspectDTO $newProspectDTO)
    {
        //Cas de NRU --> plateforme = 1. Check si etude existe deja avec ce crpcen
        if ($newProspectDTO->plateforme->getId() == 1) {
            //check prospects
            $exist = $this->prospectRepository->findOneBy(['crpcen' => $newProspectDTO->crpcen]);
            if ($exist && ($exist->getId() != $newProspectDTO->id)) {
                return true;
            } else {
                return false;
            }
        }
    }

    private function checkDoublonEmailClientPlateformeClient(ProspectDTO $newProspectDTO)
    {
        if ($newProspectDTO->plateforme->getId() == 1) {
            $retour = $this->httpClient->request('POST', $this->urlApiNRU . '/commercial/checkEmail', ['body' => ['email' => $newProspectDTO->email]]);
            if ($retour->getContent() == 1) {
                return true;
            } else {
                return false;
            }
        }
    }

}
