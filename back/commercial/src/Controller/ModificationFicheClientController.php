<?php

namespace App\Controller;

use App\Entity\User;
use App\Manager\ModificationFicheClientManager;
use App\Repository\ModificationFicheClientRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ModificationFicheClientController extends AbstractController
{
    public function __construct(
        private readonly ModificationFicheClientRepository $modificationFicheClientRepository,
        private readonly ModificationFicheClientManager $modificationFicheClientManager
    ) {}

    #[Route('/api/modification/fiche/client/{id}/logs', name: 'app_modification_fiche_client_list_client', methods: ['GET'])]
    public function logsListeByClient(int $id): Response
    {
        $logs =  $this->modificationFicheClientRepository->findBy(['id_client' => $id]);
        return $this->json($logs, 200, [], ['groups' => 'info_log']);
    }
    #[Route('/api/modification/fiche/client/{id}', name: 'app_modification_fiche_client', methods: ['POST'])]
    public function modifications(Request $request, User $user): Response
    {
        $result = $this->modificationFicheClientManager->ajouterModification($request, $user);

        if (isset($result['error'])) {
            return $this->json($result, Response::HTTP_BAD_REQUEST);
        }

        return $this->json($result, Response::HTTP_CREATED);
    }

}

