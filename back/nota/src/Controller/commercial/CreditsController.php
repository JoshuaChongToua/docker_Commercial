<?php

namespace App\Controller\commercial;

use App\Entity\Etude;
use App\Entity\SuiviCredit;
use App\Repository\SuiviCreditRepository;
use App\Repository\TypeCreditRepository;
use App\Service\Tools;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CreditsController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em, private Tools $tools, private TypeCreditRepository $typeCreditRepo, private SuiviCreditRepository $suiviCreditRepo) {}

    #[Route('/commercial/getSolde/{id}', name: 'app_commercial_get_solde_etude')]
    public function getSoldeEtude(Etude $etude): Response
    {
        return $this->json($etude->getCredit(), 200, [], ['groups' => ['commercial_get_solde']]);
    }

    #[Route('/commercial/reset-credits/{id}', name: 'app_commercial_reset_credits')]
    public function resetCredits(Etude $etude): Response
    {
        try {
            $etude->getCredit()->setSolde(0);
            $suiviCredit = new SuiviCredit();
            $suiviCredit
                ->setEtude($etude)
                ->setLibelle('remise à 0 depuis commercial')
                ->setTypeCredit($this->typeCreditRepo->findOneBy(["libelle" => "remise_a_zero"]))
                ->setNbCredit(abs($etude->getCredit()->getSolde()))
                ->setCreatedAt(new \DateTimeImmutable())
                ->setErp(null)
            ;
            $this->em->persist($suiviCredit);
            $this->em->flush();
            return $this->json(['success' => true], 200);
        } catch (Exception $e) {
            return $this->json($e->getMessage());
        }
    }

    #[Route('/commercial/offrir-credits/{id}', name: 'app_commercial_offrir_credits')]
    public function offrirCredits(Etude $etude, Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
//        return $this->json($data);
        try {
            $suiviCredit = new SuiviCredit();
            $suiviCredit
                ->setEtude($etude)
                ->setLibelle($data['type_offre'])
                ->setTypeCredit($this->typeCreditRepo->findOneBy(["libelle" => "offerts"]))
                ->setNbCredit(intval($data['quantite_credits']))
                ->setCreatedAt(new \DateTimeImmutable())
                ->setErp(null)
            ;

            $newSolde = $etude->getCredit()->getSolde() + intval($data['quantite_credits']);
            $etude->getCredit()->setSolde($newSolde);
//            $etude->getCredit()->setSoldeDernierAchat($newSolde);

            $this->em->persist($suiviCredit);
            $this->em->flush();
            return $this->json(['message' => 'crédits ajoutés au compte étude' ,'success' => true], 200);
        } catch (Exception $e) {
            return $this->json($e->getMessage());
        }
    }

    #[Route('/commercial/getHistoriqueCreditsAjoutes/{id}', name: 'app_commercial_get_historique_credits_ajoutes')]
    public function getHistoriqueCreditsAjoutes(Etude $etude): Response
    {
        $typeCreditsConcernes = [];
        $typeCreditsConcernes[] = $this->typeCreditRepo->findOneBy(["libelle" => "offerts"])->getId();
        $typeCreditsConcernes[] = $this->typeCreditRepo->findOneBy(["libelle" => "periode_essai"])->getId();

        $histoCreditsOfferts = $this->suiviCreditRepo->findBy([
            'etude' => $etude->getId(),
            'type_credit' => $typeCreditsConcernes
        ],
        [
            'id' => 'DESC',
        ]);
        return $this->json($histoCreditsOfferts, 200, [], ['groups' => ['getHistoriqueCredits']]);
    }

    #[Route('/commercial/getInfosDernierRechargementCredits/pack/{id}', name: 'app_commercial_get_infos_dernier_rechargement_credits_pack')]
    public function getInfosDernierRechargementCreditsPack(Etude $etude): Response
    {

            return $this->json('ok');
    }

    #[Route('/commercial/getInfosDernierRechargementCredits/abonnement/{id}', name: 'app_commercial_get_infos_dernier_rechargement_credits_abonnement')]
    public function getInfosDernierRechargementCreditsAbonnement(Etude $etude): Response
    {

        return $this->json('ok');
    }

}
