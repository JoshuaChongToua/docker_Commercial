<?php

namespace App\Controller\retour;

use App\Entity\SuiviCredit;
use App\Entity\User;
use App\Events\ErpCreatedEvent;
use App\Events\UrbaCreatedEvent;
use App\Repository\CreditRepository;
use App\Repository\ErpRepository;
use App\Repository\SuiviCreditRepository;
use App\Repository\TypeCreditRepository;
use App\Service\EmailingService;
use App\Service\ErpService;
use App\Service\UrbanismeService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RetourController extends AbstractController{

    public function __construct(
        private ErpRepository $erpRepository,
        private CreditRepository $creditRepository,
        private SuiviCreditRepository $suiviCreditRepository,
        private EntityManagerInterface $em,
        private ErpService $erpService,
        private TypeCreditRepository $typeCreditRepository,
    )
    {}

    /** Finalise une demande d'urba après son retour
     *
     * @param Request $request
     * @param UrbanismeService $urbanismeService
     * @return JsonResponse|void
     */
    #[Route('/retour/finaliseUrba', name: 'app_retour_finalise_urba')]
    public function finaliseUrba(Request $request, UrbanismeService $urbanismeService)
    {
        $demandeUrba = $urbanismeService->retourUrba($request);

        if (!$demandeUrba) {
            return $this->json(['error' => true], 500);
        }
        return $this->json('success');
    }

    /**
     * Finalise une demande d'erp après son retour
     *
     * @param Request $request La requête contenant les données du retour ERP sous forme JSON.
     * @return object Retourne une réponse JSON de succès si le retour a été traité avec succès, ou rien si non traité.
     */
    #[Route('/retour/finaliseErp', name: 'app_retour_finalise_erp')]
    public function finaliseErp(Request $request)
    {
        $commandeErp = $this->erpService->retourErp($request);

        if (!$commandeErp) {
            return $this->json(['error' => true], 500);
        }
        return $this->json('success');
    }

    /**
     * Récupère les informations relatives au client importantes pour Outils
     *
     * @param User $user
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\JsonResponse
     */
    #[Route('/retour/getClient/{id}', name: 'app_retour_get_client', methods: ['GET'])]
    public function getClient(User $user): JsonResponse
    {
        return $this->json($user, 200, [], ['groups' => 'infos_pour_outils']);
    }

    /**
     * Décompte les crédits à la suite d'un erp en ligne
     *
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/retour/decompteCredit', name: 'app_retour_decompte_credit', methods: ['POST'])]
    public function decompteCredit(Request $request): JsonResponse
    {

        $erp = $this->erpRepository->findOneBy(['cle' => $request->get('cle')]);
        $credit = $this->creditRepository->findOneBy(['etude' => $erp->getEtude()]);

        if ($credit->getSolde() < 1)
        {
            return $this->json(['RESPONSE' => 0]);

        }

        $credit->setSolde($credit->getSolde() - 1);
        $this->em->persist($credit);

        $typeCredit = $this->typeCreditRepository->findOneBy(['id' => 1]);
        $suiviCredit = new SuiviCredit();
        $suiviCredit->setEtude($erp->getEtude())
            ->setErp($erp)
            ->setTypeCredit($typeCredit)
            ->setNbCredit(1)
            ->setLibelle("Décompte de crédit depuis l'API")
            ->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($suiviCredit);
        $this->em->flush();
        return $this->json(['RESPONSE' => 1]);
    }

    /**
     * Update un erp en fonction de ce qu'envoie Outils
     *
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/retour/updateTypeErp', name: 'app_retour_update_type_erp', methods: ['POST'])]
    public function updateTypeErp(Request $request): JsonResponse
    {
        $erp = $this->erpRepository->findOneBy(['cle' => $request->get('cle')]);
        if (!$erp) {
            return $this->json(['message' => 'Erp not found'], 404);
        }

        $erp->setNom($request->get('TRANSAC1'))
            ->setBeneficiaire($request->get('TRANSAC2'))
            ->setReferenceDossier($request->get('DOSSIER'))
            ->setType($request->get('MODE'));
        $this->em->persist($erp);
        $this->em->flush();

        return $this->json(['success' => true]);
    }

    /**
     * Update un erp en fonction de ce qu'envoie Outils
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/retour/problemeErp', name: 'app_retour_probleme_erp', methods: ['POST'])]
    public function problemeErp(Request $request, EmailingService $emailService) {
        $erp = $this->erpRepository->findOneBy(['cle' => $request->get('cle')]);

        $mail_sent = $emailService->sendMailProblemeErp($erp, $request->get('msg') ?? null);

        if($mail_sent){
            return $this->json(['success' => true]);
        }else{
            return $this->json(['error' => true], 500);
        }
    }
}
