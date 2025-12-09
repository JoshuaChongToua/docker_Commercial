<?php

namespace App\Controller;

use App\Entity\Abonnement;
use App\Entity\Yousign;
use App\Repository\AbonnementRepository;
use App\Repository\ContratUrbanismeRepository;
use App\Repository\EtudeRepository;
use App\Repository\YousignRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class YousignController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em, private LoggerInterface $logger) {}

    /**
     * Ajoute une nouvelle entrée Yousign associée à une étude.
     *
     * @param Request $request La requête contenant les données à traiter.
     * @param EtudeRepository $etudeRepository Le repository pour accéder aux études.
     *
     * @return JsonResponse Réponse JSON indiquant le succès ou l'échec de l'ajout.
     *
     * Cette méthode valide si l'étude existe avant de créer une nouvelle entrée Yousign.
     * Elle enregistre ensuite les informations fournies dans la base de données.
     * En cas d'erreur, elle retourne une réponse appropriée avec un code d'erreur.
     */
    #[Route('/yousign/addYousign', name: 'app_add_yousign')]
    public function addYousign(Request $request, EtudeRepository $etudeRepository, AbonnementRepository $abonnementRepository, ContratUrbanismeRepository $contratUrbanismeRepository): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $etude = $etudeRepository->find($data['etudeId']);
        if (!$etude) {
            $this->logger->error('Etude ' . $data['etudeId'] . ' introuvable. ');
            return $this->json(['success' => false], 404);
        }
        try {
            $yousign = new Yousign();
            $yousign->setEtude($etude);
            $yousign->setType(strtoupper($data['type']));
            $yousign->setSignatureRequestId($data['signatureId']);
            $yousign->setEtat($data['etat']);

            if ($data['type'] == 'ABONNEMENT') {
                $abo = $abonnementRepository->find($data['contratId']);
                $yousign->setAbonnement($abo);
            } else {
                $contratUrba = $contratUrbanismeRepository->find($data['contratId']);
                $yousign->setContratUrbanisme($contratUrba);
            }
            $this->em->persist($yousign);
            $this->em->flush();

            return $this->json(['success' => true], 200);
        } catch (\Exception $e) {
            $this->logger->error($e->getMessage());
            return $this->json(['success' => false], 500);
        }
    }

    /**
     * Met à jour une entité Yousign existante dans la base de données.
     *
     * @param Request $request Requête HTTP contenant les données de mise à jour au format JSON.
     * @param YousignRepository $yousignRepository Repository pour accéder aux entités Yousign.
     *
     * @return JsonResponse Réponse JSON indiquant le succès ou l'échec de l'opération.
     */
    #[Route('/yousign/updateYousign', name: 'app_update_yousign')]
    public function updateYousign(Request $request, YousignRepository $yousignRepository): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $yousign = $yousignRepository->findOneBy(['signature_request_id' => $data['signatureId']]);
        if (!$yousign) {
            $this->logger->error('Yousign ' . $data['signatureId'] . ' introuvable. ');
            return $this->json(['success' => false], 404);
        }
        try {
            $yousign->setEtat($data["etat"]);
            $this->em->persist($yousign);
            $this->em->flush();

            return $this->json(['success' => true], 200);
        } catch (\Exception $e) {
            $this->logger->error($e->getMessage());
            return $this->json(['success' => false], 500);
        }
    }

    /**
     * Gère le retour d'information provenant de Yousign.
     *
     * Cette méthode traite une requête contenant des données de retour de Yousign, valide l'existence
     * des entités correspondantes (Yousign et Abonnement), et met à jour leur état en conséquence.
     *
     * @param Request $request La requête HTTP reçue contenant les données JSON de retour.
     * @param YousignRepository $yousignRepository Le dépôt pour accéder aux entités Yousign.
     * @param AbonnementRepository $abonnementRepository Le dépôt pour accéder aux entités Abonnement.
     * @param ContratUrbanismeRepository $contratUrbaRepo Le dépôt pour accéder aux entités ContratUrba.
     *
     * @return JsonResponse Une réponse JSON indiquant le succès ou l'échec du traitement.
     */
    #[Route('/yousign/retourYousign', name: 'app_retour_yousign')]
    public function retourYousign(Request $request, YousignRepository $yousignRepository, AbonnementRepository $abonnementRepository, ContratUrbanismeRepository $contratUrbaRepo): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        if (!isset($data) && empty($data)) {
            $this->logger->error('Aucune donnée récue.');
            return $this->json(['success' => false], 500);
        }
        if ($data['data']['signature_request']['external_id'] != 'NOTNEW' || $data['data']['signature_request']['status'] != 'done') {
            $this->logger->error('Accès refusé.');
            return $this->json(['success' => false], 403);
        }
        $yousign = $yousignRepository->findOneBy(['signature_request_id' => $data['data']['signature_request']['id']]);
        if (!$yousign) {
            $this->logger->error('Yousign ' . $data['data']['signature_request']['id'] . ' introuvable.');
            return $this->json(['success' => false], 404);
        }
        if ($yousign->getType() == 'URBANISME') {
            $abonnement = $contratUrbaRepo->findOneBy(['etude' => $yousign->getEtude(), 'etat' => 2, 'contrat_signe' => 0]);
        } else {
            $abonnement = $abonnementRepository->findOneBy(['etude' => $yousign->getEtude(), 'etat' => 1, 'contrat_signe' => 0]);
        }
        if (!$abonnement) {
            $this->logger->error('Abonnement introuvable.');
            return $this->json(['success' => false], 404);
        }
        try {
            $yousign->setEtat(3);
            $abonnement->setContratSigne(1);
            $abonnement->setEtat($yousign->getType() == 'URBANISME' ? 3 : 1);
            $this->em->flush();

            return $this->json(['success' => true], 200);
        } catch (\Exception $e) {
            $this->logger->error($e->getMessage());
            return $this->json(['success' => false], 500);
        }
    }
}
