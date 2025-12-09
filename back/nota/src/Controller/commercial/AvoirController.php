<?php

namespace App\Controller\commercial;

use App\Repository\AvoirRepository;
use App\Repository\TvaRepository;
use App\Service\AwsService;
use App\Service\Tools;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


class AvoirController extends AbstractController
{

    public function __construct(
        private readonly AwsService $awservice,
        private AvoirRepository $avoirRepository,
        private Tools $tools,
    ) {}


    /**
     * Contrôleur pour télécharger une facture à partir de son ID.
     *
     * Cette méthode prend en entrée une requête contenant l'ID de la facture
     * et l'ID de l'étude associée, télécharge le fichier correspondant depuis AWS
     * et renvoie le fichier si l'opération réussit, ou un message d'erreur en cas d'échec.
     *
     * @param Request $request La requête HTTP contenant les données nécessaires.
     *
     * @return Response Le fichier téléchargé ou une réponse JSON contenant un message d'erreur.
     */
    #[Route('/commercial/downloadAvoirById', name: 'app_commercial_download_avoir_by_id')]
    public function downloadAvoirById(Request $request): Response
    {
        $idAvoir = json_decode($request->getContent(), true)['avoirId'];
        $etudeId = json_decode($request->getContent(), true)['etudeId'];
        $file = $this->awservice->downloadAvoirFromAWS($etudeId, $idAvoir);
        if ($file) {
            return $file;
        } else {
            return $this->json([
                'success' => false,
                'message' => 'Erreur lors du téléchargement du fichier',
            ], 500);
        }
    }

    #[Route('/commercial/getAvoirsForExport', name: 'get_avoirs_for_export', methods: ['GET'])]
    public function getAvoirsForExport(TvaRepository $tvaRepository): JsonResponse
    {
        $avoirs = $this->avoirRepository->findBy(['export_sage' => 0]);
        $result = [];
        foreach ($avoirs as $avoir) {
            if ($avoir->getFacture()->getMoyenPaiement() === "PRELEVEMENT") {
                $moyenPaiement = "PRVT";
            } else if ($avoir->getFacture()->getMoyenPaiement() === "VIREMENT") {
                $moyenPaiement = "VIR";
            } else {
                $moyenPaiement = $avoir->getFacture()->getMoyenPaiement();
            }

            $result[] = [
                'id' => $avoir->getId(),
                'date'           => $avoir->getCreatedAt()->format('dmy'),
                'idClient'       => $avoir->getEtude()->getId(),
                'montantHT'      => $avoir->getMontantHT(),
                'montantTTC'     => $avoir->getMontantTTC(),
                'montantTva'     => round($avoir->getMontantTTC() - $avoir->getMontantHT(), 2),
                'moyenPaiement'  => $moyenPaiement,
                'numero'         => $avoir->getNumero(),
                'nPiece'         => $avoir->getNumero()
            ];
        }

        return $this->json($result, 200, []);
    }

    #[Route('/commercial/traitementAvoirsExported', name: 'traitement_avoirs_exported', methods: ['POST'])]
    public function traitementAvoirsExported(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $avoirs = json_decode($request->getContent(), true);
        foreach ($avoirs as $avoir) {
            $av = $this->avoirRepository->find($avoir['id']);
            if ($av) {
                $av->setExportSage(1);
                $entityManager->persist($av);
            }
        }

        $entityManager->flush();

        return $this->json("Traitement effectué", 200, []);

    }

}
