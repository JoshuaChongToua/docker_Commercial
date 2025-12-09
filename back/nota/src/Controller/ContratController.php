<?php

namespace App\Controller;

use App\Repository\AbonnementRepository;
use App\Repository\ContratUrbanismeRepository;
use App\Service\AwsService;
use App\Service\ContratService;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ContratController extends AbstractController
{
    public function __construct(private readonly ContratService $contratService, private AwsService $awservice, private LoggerInterface $logger, private ContratUrbanismeRepository $contratUrbanismeRepository, private AbonnementRepository $abonnementRepo) {}

    /**
     * Récupère tous les contrats à générer, à partir des abonnements et contrats d'urbanisme
     * dont l'état est défini à 0. Fusionne les données des deux sources et met à jour
     * l'état de chaque abonnement ou contrat dans le service correspondant.
     *
     * @param AbonnementRepository $abonnementRepository Repository pour accéder aux abonnements.
     * @param ContratUrbanismeRepository $contratUrbanismeRepository Repository pour accéder aux contrats d'urbanisme.
     *
     * @return Response Retourne une réponse JSON contenant les données des contrats à générer.
     */
    #[Route('/genere-document/getAllContrats', name: 'app_get_all_contrats')]
    public function getAllContratsAGenerer(AbonnementRepository $abonnementRepository, ContratUrbanismeRepository $contratUrbanismeRepository): Response
    {

        $abonnements = $abonnementRepository->findBy(['etat' => 0]);
        $urba = $contratUrbanismeRepository->findBy(['etat' => 0]);
        $datasForContrats = array_merge($abonnements, $urba);
        
        return $this->json($datasForContrats, 200, [], ['groups' => 'data_pour_contrat']);
    }

    //TODO:: A supp car pas utiliser, mais bien verifier avant

    /**
     * Récupère tous les abonnements à générer dont l'état est défini à 0. Met à jour
     * l'état de chaque abonnement via le service correspondant.
     *
     * @param AbonnementRepository $abonnementRepository Repository pour accéder aux abonnements.
     *
     * @return Response Retourne une réponse JSON contenant les données des abonnements à générer.
     */
    #[Route('/genere-document/getAllContratsUrba', name: 'app_get_all_contrats_urba')]
    public function getAllContratsUrbaAGenerer(AbonnementRepository $abonnementRepository): Response
    {
        $datasForContrats = $abonnementRepository->findBy(['etat' => 0]);

        return $this->json($datasForContrats, 200, [], ['groups' => 'data_pour_contrat']);
    }

    /**
     * Met à jour l'état d'un abonnement ou contrat d'urbanisme par son identifiant.
     *
     * @param Request $request Requête contenant les informations nécessaires à la mise à jour (type, idAbo, et état).
     * @param AbonnementRepository $abonnementRepository Repository pour gérer les abonnements.
     * @param ContratUrbanismeRepository $contratUrbanismeRepository Repository pour gérer les contrats d'urbanisme.
     *
     * @return Response Retourne une réponse en JSON indiquant le résultat de la mise à jour.
     */
    #[Route('/genere-document/updateEtatAboById', name: 'app_update_etat_abo')]
    public function updateEtatAboById(Request $request, AbonnementRepository $abonnementRepository, ContratUrbanismeRepository $contratUrbanismeRepository): Response
    {
        $data = json_decode($request->getContent(), true);
        if ($data['type'] == 'URBANISME') {
            $abo = $contratUrbanismeRepository->findOneBy(['id' => $data['idAbo']]);
        } else {

            $abo = $abonnementRepository->findOneBy(['id' => $data['idAbo']]);
        }
        if (!$abo) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Abonnement introuvable !',
            ], 400);
        }
        $res = $this->contratService->updateEtatAbo($abo, $data['etat']);
        if ($res) {
            return $this->json('Update réussi', 200);
        }
        return $this->json('Update fail', 500);
    }

    /**
     * Gère le téléchargement d'un contrat depuis un service AWS S3.
     *
     * Cette méthode traite une requête POST contenant des informations concernant
     * le type de contrat, l'identifiant du contrat, et l'identifiant de l'étude.
     * Elle tente de récupérer le fichier correspondant dans une ou plusieurs localisations
     * spécifiques sur AWS S3 :
     * - Si le contrat est trouvé dans le répertoire des documents signés, il est retourné.
     * - Sinon, une tentative est effectuée avec un emplacement alternatif pour les documents non signés.
     *
     * En cas d'erreur ou si le fichier n'est pas trouvé, des réponses JSON explicites sont renvoyées.
     *
     * @param Request $request Requête HTTP comportant un JSON avec les données nécessaires :
     *                         'contratType', 'contratId', et 'etudeId'.
     *
     * @return JsonResponse|bool|Response Réponse contenant soit le fichier téléchargé, soit un message d'erreur.
     */
    #[Route('/api/downloadContrat', name: 'app_download_contrat', methods: ['POST'])]
    public function downloadContrat(Request $request): JsonResponse|bool|Response
    {
        try {
            $data = json_decode($request->getContent(), true);

            // Valider les données entrantes
            if (!isset($data['contratType'], $data['contratId'], $data['etudeId'])) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Données invalides ou incomplètes.',
                ], 400);
            }

            // Construire le nom du document
            $docName = $data['contratType'] === 'abonnement'
                ? 'contrat_' . $data['contratId'] . '.pdf'
                : 'contrat_urbanisme_' . $data['contratId'] . '.pdf';


            $contrat = null;

            if ($data['contratType'] === 'abonnement') {

                $contrat =  $this->abonnementRepo->findOneBy(['id' => $data['contratId']]);
            } else {
                $contrat =  $this->contratUrbanismeRepository->findOneBy(['id' => $data['contratId']]);
            }

            if ($contrat->isContratSigne() == true) {
                // Chemin principal (documents signés)  si contrat ou abo
                $path = sprintf('contrats/etude_%d/documents_signes/%s', $data['etudeId'], $docName);
                $contratSigne = $this->awservice->getFileInAwsBucket($path, $docName);

                if ($contratSigne) {
                    return $contratSigne;
                }
            } else {

                // Chemin alternatif (non signés)
                $path = sprintf('contrats/etude_%d/%s', +$data['etudeId'], $docName);
                $contrat = $this->awservice->getFileInAwsBucket($path, $docName);

                    if ($contrat) {
                        return $contrat;
                    }
            }

            // Fichier introuvable
            return new JsonResponse([
                'success' => false,
                'message' => 'Fichier introuvable dans AWS S3.',
            ], 404);

        } catch (\Exception $e) {
            $this->logger->error('Erreur lors du téléchargement du contrat : ' . $e->getMessage());
            return new JsonResponse([
                'success' => false,
                'message' => 'Erreur interne lors du traitement de la demande.',
            ], 500);
        }
    }

    /**
     * Récupère les contrats signés en utilisant le dépôt Yousign.
     *
     * @param YousignRepository $yousignRepository Le dépôt permettant d'accéder aux données de Yousign.
     *
     * @return JsonResponse Retourne une réponse JSON contenant les contrats signés, avec un groupe de sérialisation spécifique.
     */
    #[Route('/genere-document/getContratsSignes', name: 'app_get_contrat_signes')]
    public function getContratsSignes(AbonnementRepository $abonnementRepository, ContratUrbanismeRepository $contratUrbanismeRepository): JsonResponse
    {
        $contratsAboSignes = $abonnementRepository->findContratsSignes();
        $contratsUrbaSignes = $contratUrbanismeRepository->findContratsSignes();
        $contratsSignes = array_merge($contratsAboSignes, $contratsUrbaSignes);

        return $this->json($contratsSignes, 200, [], ['groups' => 'contrats_signes']);
    }
}
