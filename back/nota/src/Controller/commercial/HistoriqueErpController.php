<?php

namespace App\Controller\commercial;

use App\Entity\Erp;
use App\Entity\Etude;
use App\Service\ErpService;
use App\Service\ErpApiService;
use App\Repository\ErpRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class HistoriqueErpController extends AbstractController
{
    private ErpApiService $erpApi;
    private ErpService $erpService;
    private EntityManagerInterface $em;
    
    public function __construct(
        ErpApiService $erpApiService, 
        ErpService $erpService,
        EntityManagerInterface $em,
        ){
        $this->erpApi = $erpApiService;
        $this->erpService = $erpService;
        $this->em = $em;

    }

    #[Route('/commercial/getAllErp/{id}', name: 'app_commercial_get_histo_erp')]
    public function editInfosClient(Etude $etude): Response
    {
        if (!$etude) {
            return $this->json('etude introuvable', 404);
        }

        return $this->json($etude->getErps(), 200, [], ['groups' => 'all_erp']);
    }

    #[Route('/commercial/getErpFile', name: 'app_commercial_get_erp_file', methods: ['POST'])]
    public function getErpFile(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        $filesErp = $this->erpApi->getErpFile($data['cle']);
        if ($filesErp == null) {
            return $this->json(['message' => 'Files not found'], 404);
        } else {
            return $this->json($filesErp, 200);
        }
    }

    #[Route('/commercial/rembourserErp/{id}', name: 'app_commercial_rembourser_erp', methods: ['POST'])]
    public function rembourserErp(Erp $erp): Response
    {
        try {
            if($erp->getEtat() == 4)
            {
                return $this->json([
                    'success' => true,
                    'message' => 'Remboursement déja effectué'
                ], 200);
            }
            $this->erpService->rembourser($erp);

            return $this->json([
                'success' => true,
                'message' => 'Remboursement effectué avec succès.'
            ], 200);

        } catch (\Throwable $e) {
            return $this->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors du remboursement.',
            ], 404);
        }
    }

    #[Route('/commercial/miseAJourErp/{id}', name: 'app_commercial_mise_a_jour_erp', methods: ['POST'])]
    public function miseAJourErp(Erp $erp): Response
    {
        try {
            $this->erpService->miseAJourErp($erp);
            return $this->json([
                'success' => true,
                'message' => 'Mise à jour effectué avec succès.'
            ], 200);
        } catch (\Throwable $e) {
            return $this->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la mise à jour',
            ], 404);
        }

    }

       #[Route('/commercial/clearErp', name: 'app_commercial_clear_erp', methods: ['POST'])]
    public function clearErp(Request $request, ErpRepository $er, EntityManagerInterface $em): Response
    {

         $id = json_decode($request->getContent(), true);
        try{

        $erpAMasquer = $er->find($id);
        if (!$erpAMasquer) {
            return $this->json(['success' => 0, 'message' => 'ERP introuvable'], 404);
        }
        $erpAMasquer->setMasque(1);
        $em->flush();
 return $this->json(['success' => 1], 200);
        }catch(\Exception $exception){
 return $this->json(['success' => 0, 'message' => $exception->getMessage()], 500, );
        };

        
    }
     #[Route('/commercial/retablirErp', name: 'app_commercial_retablir_erp', methods: ['POST'])]
    public function retablirErp(Request $request, ErpRepository $er, EntityManagerInterface $em): Response
    {

         $id = json_decode($request->getContent(), true);
        try{

        $erpAMasquer = $er->find($id);
        if (!$erpAMasquer) {
            return $this->json(['success' => 0, 'message' => 'ERP introuvable'], 404);
        }
        $erpAMasquer->setMasque(0);
        $em->flush();
 return $this->json(['success' => 1], 200);
        }catch(\Exception $exception){
 return $this->json(['success' => 0, 'message' => $exception->getMessage()], 500, );
        };

        
    }

}
