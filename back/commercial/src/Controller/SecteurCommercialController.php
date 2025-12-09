<?php

namespace App\Controller;


use App\Entity\User;
use App\Repository\DepartementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class SecteurCommercialController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em)
    {}

    #[Route('/api/listeSecteurs', name: 'app_secteur_commercial')]
    public function getSecteurs( DepartementRepository $departementRepository): JsonResponse
    {
        $liste = $departementRepository->findAll();
        return $this->json($liste, 200, [], ['groups' => ['liste_secteurs']]);
    }

    #[Route('/api/attributionDepartements/{id}', name: 'app_attribution_departements')]
    public function attributionDepartements(User $user, Request $request, DepartementRepository $departementRepository): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        try{
            foreach ($data as $num_dep => $value){
                if ($value){
                    $user->addDepartement($departementRepository->findOneBy(['numero' => $num_dep]));
                }else{
                    $user->removeDepartement($departementRepository->findOneBy(['numero' => $num_dep]));
                }
            }
            $this->em->flush();
            return $this->json(['success' => 'enregistrement correctement effectué'], 200);
        }catch (\Exception $e){
            return $this->json(['error' => $e->getMessage()], 500);
        }

    }

    #[Route('/api/getSecteurConnectedUser', name: 'app_get_secteur_connected_user', methods: ['GET'])]
    public function getSecteurConnectedUser(): JsonResponse
    {
        return $this->json($this->getUser(), 200, [], ['groups' => 'infos_user_with_departement']);
    }

    #[Route('/api/getListeDepartements', name: 'app_get_liste_departements', methods: ['GET'])]
    public function getListeDepartements(DepartementRepository $departementRepository): JsonResponse
    {
        $liste = $departementRepository->findAll();
        return $this->json($liste, 200, [], ['groups' => ['liste_departements']]);
    }






}
