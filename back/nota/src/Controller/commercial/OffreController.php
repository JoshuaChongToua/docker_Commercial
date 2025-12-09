<?php

namespace App\Controller\commercial;

use App\Entity\Etude;
use App\Entity\Offre;
use App\Repository\OffreRepository;
use App\Service\OffreService;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class OffreController extends AbstractController
{

    public function __construct(private EntityManagerInterface $em, private readonly OffreRepository $offreRepository, private OffreService $offreService){}

    #[Route('/commercial/getOffresEtude/{id}', name: 'app_get_offres_etude', methods: ['GET'])]
    public function getOffresEtude(Etude $etude): JsonResponse
    {
        $offre_nationale = $this->offreRepository->findBy(["offre_nationale" => 1, "etat" => 1]);
        $offre_personnalisee = $this->offreRepository->findBy(["etude" => $etude->getId(), "etat" => 1, "offre_nationale" => 0], ["id" => "DESC"]);
        return $this->json(array_merge($offre_nationale, $offre_personnalisee), 200, [] ,["groups" => "offres_etude"]);
    }

    #[Route('/commercial/createOffrePersonnalisee/{id}', name: 'app_create_offre_personnalisee', methods: ['POST'])]
    public function createOffrePersonnalisee(Etude $etude, Request $request, ): JsonResponse
    {

        $data = json_decode($request->getContent(), true);
        $type = $data['type'];

        $nb_offres_en_cours = $this->offreService->checkNombreOffresEnCours($etude, $type);

        if($nb_offres_en_cours >= 3){
            return $this->json(["success" => false , "message" => "Nombre maximum d'offres en cours atteint"]);
        }

        $timezoneParis = new \DateTimeZone('Europe/Paris');

        $nb_credit = $data['quantite_credits'];
        $prix_unitaire_ht = $data['prix_unitaire_ht'];
        $date_debut_offre = (new \DateTimeImmutable($data['dates_debut_fin']['date_debut_offre']))->setTimezone($timezoneParis);
        $date_fin_offre = (new \DateTimeImmutable($data['dates_debut_fin']['date_fin_offre']))->setTimezone($timezoneParis);
        $date_debut_abonnement = $data['date_debut_abonnement'] ? (new \DateTimeImmutable($data['date_debut_abonnement']))->setTimezone($timezoneParis) :  null;
        $duree_engagement = $data['duree_engagement'] ?? null;
        $prix_ht = $prix_unitaire_ht * $nb_credit;

        try{
            $newOffre = new Offre();
            $newOffre
                ->setEtude($etude)
                ->setType($type)
                ->setNbCredit($nb_credit)
                ->setPrixHT($prix_ht)
                ->setCreatedAt($date_debut_offre)
                ->setExpiredAt($date_fin_offre)
                ->setDebutAbo($date_debut_abonnement)
                ->setDureeEngagement($duree_engagement)
                ->setOffreNationale(false)
                ->setEtat(1)
            ;

            $this->em->persist($newOffre);
            $this->em->flush();

            return $this->json(['success' => true, 'message' => 'offre créee avec succès'], 200);

        }catch (Exception $exception){
            return $this->json($exception->getMessage(), 400);
        }

    }

    #[Route('/commercial/annulerOffre/{id}', name: 'app_annuler_offre_etude', methods: ['GET'])]
    public function annulerOffre(Offre $offre): JsonResponse
    {
        try {
            $offre->setEtat(0);
            $this->em->flush();
            return $this->json(['success' => true, 'message' => 'offre annulée avec succès'], 200);
        }catch (Exception $exception){
            return $this->json(['success' => false, 'message' => $exception->getMessage()], 400);
        }

    }

}
