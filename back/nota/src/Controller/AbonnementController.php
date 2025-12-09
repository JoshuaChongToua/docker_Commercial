<?php

namespace App\Controller;

use App\Entity\Abonnement;
use App\Repository\AbonnementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AbonnementController extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    /**
     * Récupère tous les abonnements actifs en fonction des critères définis.
     *
     * @param AbonnementRepository $abonnementRepo Repository permettant d'accéder aux données des abonnements.
     *
     * @return JsonResponse Retourne une réponse JSON contenant les abonnements actifs et leurs informations.
     */
    #[Route('/genere-facture/getAllAbonnementsActifs', name: 'app_get_abos_actifs', methods: 'GET')]
    public function getAbosActifs(AbonnementRepository $abonnementRepo)
    {
        $dateProchainPrelev = new \DateTimeImmutable('now');

        $allAbosActifs = $abonnementRepo->getAllAbonnementsActifs(['etat' => 1], $dateProchainPrelev);

        return $this->json($allAbosActifs, 200, [], ['groups' => ['prochain_prelev', "last_facture_abonnement"]]);
    }


    /**
     * Met à jour la date de la prochaine facture pour un abonnement spécifique.
     *
     * @param AbonnementRepository $abonnementRepo Le dépôt d'abonnements utilisé pour récupérer les informations.
     * @param Request $request La requête contenant les données nécessaires à la mise à jour.
     *
     * @return JsonResponse Retourne une réponse JSON indiquant si la mise à jour a réussi ou échoué.
     */
    #[Route('/update-abonnement/updateProchaineFacture', name: 'app_update_date_facture', methods: 'POST')]
    public function updateDateProchaineFacture(AbonnementRepository $abonnementRepo, Request $request): JsonResponse
    {

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return $this->json(['success' => false], 400);
        }
        $oldDate = new \DateTimeImmutable($data['oldDate']);
        $abo = $abonnementRepo->findOneBy(["id" => $data['idAbo'], "date_prochaine_facture" => $oldDate]);

        if (!$abo) {
            return $this->json(['success' => false, 'message' => "L'abonnement est introuvable!"], 404);
        }
        try {
            $dateCloture = $abo->getDateCloture();
            $dateNextMonth = new \DateTime('+1 month');
            $dateNow = new \DateTime();

            $reconductionTacite = $abo->getEtat() == 1;
            $aboFini = $dateNow->format('d-m-Y H:i') >= $dateCloture->format('d-m-Y H:i');
            $avantDerniereFacture = $dateNextMonth->format('m-Y H:i') >= $dateCloture->format('m-Y H:i');

            $query = $this->em->createQuery('UPDATE App\Entity\Abonnement a SET a.date_prochaine_facture = :prochaineFacture, a.sepa = :sepa, a.etat = :etat, a.date_cloture = :dateCloture WHERE a.id = :id AND a.date_prochaine_facture = :oldDate');

// Paramètres de base
            $query->setParameters([
                'id' => $data['idAbo'],
                'oldDate' => $oldDate,
                'etat' => $abo->getEtat(),
                'dateCloture' => $abo->getDateCloture(),
                'prochaineFacture' => new \DateTime('first day of next month midnight'),
                'sepa' => $abo->getSepa()
            ]);
// Logique conditionnelle

            if ($abo->getSepa() == 1) {
                $query->setParameter('sepa', 2);
            } elseif ($abo->getSepa() == 2 && $avantDerniereFacture && $reconductionTacite ) {
                $query->setParameter('dateCloture', $dateCloture->modify('+12 month'));
            }elseif ($abo->getSepa() == 2 && $avantDerniereFacture && !$reconductionTacite){
                $query->setParameter('sepa', 3);
                $query->setParameter('prochaineFacture', $dateCloture);
            }
            elseif ($abo->getSepa() == 3 && $aboFini && !$reconductionTacite) {
                $query->setParameter('etat', 3);
                $query->setParameter('prochaineFacture', $dateCloture);
            }

            $affectedRows = $query->execute();

            return $this->json(['success' => true, "affectedRows" => $affectedRows, 'message' => "Update réussi!"], 200);

        } catch (\Exception $e) {

            return $this->json(['success' => false, 'message' => $e->getMessage()], 400);
        }

    }

    #[Route('/genere-document/getEtatAbonnement/{id}', name: 'app_get_etat_abo', methods: 'GET')]
    public function getEtatAbo(Abonnement $abonnement)
    {
//        if ($etude->getId() != $this->getUser()->getEtude()->getId()) {
//            return $this->json('accès non autorisé',Response::HTTP_FORBIDDEN);
//        }
        return $this->json(['etat'=>$abonnement->getEtat()], 200);
    }

}
