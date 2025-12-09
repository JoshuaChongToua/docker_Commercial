<?php

namespace App\Controller\commercial;


use App\Repository\StatutPaiementRepository;
use App\Service\Tools;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class StatutPaiementController extends AbstractController
{
    public function __construct(private readonly Tools $tools, private NormalizerInterface $normalizer, private StatutPaiementRepository $statutPaiementRepository)
    {
    }

    #[Route('/commercial/echecPaiement', name: 'app_commercial_echec_paiement')]
    public function echecPaiement(StatutPaiementRepository $statutRepo): Response
    {
        $paiementsEnEchec = $statutRepo->findEchecsPaiementEtude();
        $data = array_map(function ($paiementsEnEchec) {
            return [
                ...$this->normalizer->normalize($paiementsEnEchec, null, ['groups' => 'echec_paiement']),
                'plateforme' => 'NOT',
            ];
        }, $paiementsEnEchec);
        return $this->json($data);
    }

    #[Route('/commercial/count/echecPaiement', name: 'app_commercial_count_echec_paiement')]
    public function countEchecPaiement(StatutPaiementRepository $statutRepo): Response
    {
        $countArray = $statutRepo->findAllEchecsPaiement();
        $count = count($countArray);
        return $this->json($count, 200, []);
    }

    #[Route('/commercial/getStatistiques/echecs', name: 'get_statistiques_echecs', methods: ['GET'])]
    public function getStatistiquesClients(): JsonResponse
    {
        $clients = $this->statutPaiementRepository->findStatsEchecs();
        $result = [
            'today' => $clients['today'],
            'week' => $clients['week'],
            'month' => $clients['month'],
            'year' => $clients['year'],
        ];

        return $this->json($result, 200, []);
    }

    #[Route('/commercial/getSearch/echecs', name: 'get_search_echecs', methods: ['POST'])]
    public function getSearchAchats(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $echecs = $this->statutPaiementRepository->findSearch($data['period']);
        $data = array_map(function ($echec) {
            return [
                ...$this->normalizer->normalize($echec, null, ['groups' => 'echec_paiement']),
                'plateforme' => 'NOT',
            ];
        }, $echecs);

        return $this->json($data, 200);
    }


}
