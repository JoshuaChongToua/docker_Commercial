<?php

namespace App\Controller\commercial;

use App\Repository\FactureRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ComptabiliteController extends AbstractController
{
    #[Route('/commercial/comptabilite/rechercherFactures', name: 'app_comptabilite_rechercher_factures')]
    public function rechercherFactures(Request $request, FactureRepository $factureRepository): Response
    {
        $data = json_decode($request->getContent());
        if ($data->plateforme == 'nru') {
            $factures = $factureRepository->findByCriteresComptabilite($data);
        }
        return $this->json($factures, 200, [],['groups' => 'all_factures']);
    }
}
