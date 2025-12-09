<?php

namespace App\Controller\commercial;

use App\Entity\Etude;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class GenapiController extends AbstractController
{
    #[Route('/commercial/liaisonCompteGenapi/{id}', name: 'app_commercial_liaison_compte_genapi', methods: ['POST'])]
    public function liaisonCompteGenapi(Etude $etude, Request $request, EntityManagerInterface $em): JsonResponse
    {
        if (!$etude) {
            return $this->json('etude introuvable', 404);
        }

        try {
            $data = json_decode($request->getContent());            
            $etude->setTenantId($data->tenant_id);
            $em->flush();
              return $this->json([
                'success'=> true,
                'message' => 'le compte a bien été lié'
                ]
              );
         
          
        } catch (Exception $e) {
            return $this->json($e->getMessage());
        }
    }

    #[Route('/commercial/delierCompteGenapi/{id}', name: 'app_commercial_delier_compte_genapi', methods: ['POST'])]
    public function delierCompteGenapi(Etude $etude, Request $request, EntityManagerInterface $em): JsonResponse
    {
        if (!$etude) {
            return $this->json('etude introuvable', 404);
        }

        try {
             //TODO
        } catch (Exception $e) {
            return $this->json($e->getMessage());
        }
    }
}
