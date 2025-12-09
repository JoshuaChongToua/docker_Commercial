<?php

namespace App\Controller;

use App\Dto\CommentaireDTO;
use App\Entity\Commentaire;
use App\Manager\CommentaireManager;
use App\Repository\CommentaireRepository;
use App\Repository\PlateformeRepository;
use App\Repository\ProspectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CommentaireController extends AbstractController
{
    public function __construct(
        private CommentaireDTO $commentaireDTO,
        private CommentaireManager $commentaireManager,
        private CommentaireRepository $commentaireRepository,
        private EntityManagerInterface $em,
    ) {}

    /**
     * Point d'entrée pour afficher la page des commentaires.
     *
     * @return Response Retourne le rendu de la vue 'commentaire/index.html.twig'.
     */
    #[Route('/commentaire', name: 'app_commentaire')]
    public function index(): Response
    {
        return $this->render('commentaire/index.html.twig', [
            'controller_name' => 'CommentaireController',
        ]);
    }


    /**
     * Récupère tous les commentaires, triés par ID de manière décroissante.
     *
     * Cette méthode utilise le repository Commentaire pour récupérer la liste complete
     * des commentaires enregistrés en base de données, puis retourne une réponse JSON
     * contenant ces commentaires avec les groupes de sérialisation spécifiés.
     *
     * @return Response Réponse JSON contenant la liste des commentaires.
     */
    #[Route('/api/getAllCommentaires', name: 'app_commentaire')]
    public function getAllCommentaires(): Response
    {
        $listCommentaires = $this->commentaireRepository->findAllOrderedByIdDesc();
        return $this->json($listCommentaires, 200, [], ['groups' => 'allCommentaires']);
    }

    #[Route('/api/getAllCommentairesSinceOneYear', name: 'app_get_all_commentaires_since_one_year')]
    public function getAllCommentairesSinceOneYear(): Response
    {
        $listCommentaires = $this->commentaireRepository->findAllFromOneYear();
        return $this->json($listCommentaires, 200, [], ['groups' => 'allCommentaires']);
    }

    /**
     * Récupère tous les commentaires associés à un client, triés par ID de manière décroissante.
     *
     * Cette méthode lit les données JSON du corps de la requête, récupère les commentaires correspondants
     * via le repository Commentaire et retourne une réponse JSON contenant ces commentaires.
     *
     * @param Request $request Objet représentant la requête HTTP reçue.
     *
     * @return Response Réponse JSON contenant les commentaires, avec les groupes de sérialisation spécifiés.
     */
    #[Route('/api/getAllCommentairesByClient', name: 'app_commentaires_by_client')]
    public function getAllCommentairesByClient(Request $request, PlateformeRepository $plateformeRepository ): Response
    {
        $data = json_decode($request->getContent(), true);
        $clientId = $data['clientId'];
        $plateformeLibelle = $data['plateforme'];
        $plateforme = $plateformeRepository->findOneBy(['libelle' => $plateformeLibelle]);

        if(!$clientId || !$plateforme){
            return $this->json(['error' => 'Des informations sont incorrectes ou manquantes', 500]);
        }

        $listCommentaires = $this->commentaireRepository->findAllByClientFromOneYear($clientId, $plateforme->getId());
        return $this->json($listCommentaires, 200, [], ['groups' => 'allCommentaires']);
    }

    #[Route('/api/getAllCommentairesByProspect', name: 'app_commentaires_by_prospect')]
    public function getAllCommentairesByProspect(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        $prospectId = $data['prospectId'];

        if(!$prospectId){
            return $this->json(['error' => 'Des informations sont incorrectes ou manquantes', 500]);
        }

        $listCommentaires = $this->commentaireRepository->findAllByProspectFromOneYear($prospectId);
        return $this->json($listCommentaires, 200, [], ['groups' => 'allCommentaires']);
    }

    /**
     * Point d'entrée API pour créer un commentaire.
     *
     * @param Request $request Requête contenant les données du commentaire à créer.
     *
     * @return Response Retourne une réponse JSON contenant le résultat de la création du commentaire.
     */
    #[Route('/api/createCommentaire', name: 'app_create_commentaire')]
    public function createCommentaire(Request $request, PlateformeRepository $plateformeRepo, ProspectRepository $prospectRepository): Response
    {
        $user = $this->getUser();
        $data = json_decode($request->getContent(), true);

        switch ($data['plateforme']) {
            case 'NOT':
                $plateforme = $plateformeRepo->findOneBy(["libelle" => 'NOT']);
                break;
            case 'EP':
                $plateforme = $plateformeRepo->findOneBy(["libelle" => 'EP']);
                break;
            case 'NR':
                $plateforme = $plateformeRepo->findOneBy(["libelle" => 'NR']);
                break;
            default:
                $plateforme = $plateformeRepo->findOneBy(["libelle" => 'NOT']);
        }

        if ($data['type'] === "client") {
            $this->commentaireDTO->id_client = $data['id_client'];
        } else {
            $prospect = $prospectRepository->findOneBy(["id" => $data['id_client']]);
            $this->commentaireDTO->prospect = $prospect;
        }
        $this->commentaireDTO->plateforme_client_id = $plateforme;
        $this->commentaireDTO->sujet = $data['sujet'];
        $this->commentaireDTO->categorie = $data['categorie'];
        $this->commentaireDTO->commentaire = $data['commentaire'];
        $this->commentaireDTO->cree_par = $user;
        $this->commentaireDTO->created_at = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris'));
        $this->commentaireDTO->masquer = false;

        $result = $this->commentaireManager->createCommentaire($this->commentaireDTO);

        if($result){
            return $this->json($result, 200, [], ['groups' => 'commentaire_client']);
        }else{
            return $this->json($result, 500);
        }
    }


    /**
     * Met à jour un commentaire existant avec de nouvelles informations fournies dans la requête.
     *
     * Cette méthode lit les données JSON du corps de la requête, récupère le commentaire correspondant
     * via le repository Commentaire, met à jour ses propriétés avec les données fournies,
     * puis utilise le manager pour enregistrer les modifications. Une réponse JSON est renvoyée
     * avec les groupes de sérialisation spécifiés.
     *
     * @param Request $request Objet représentant la requête HTTP reçue.
     *
     * @return Response Réponse JSON contenant les informations mises à jour du commentaire.
     */
    #[Route('/api/update/commentaire/{id}', name: 'app_update_commentaire')]
    public function updateCommentaire(Commentaire $commentaireToEdit, Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        $this->commentaireDTO->sujet = $data['sujet'];
        $this->commentaireDTO->categorie = $data['categorie'];
        $this->commentaireDTO->commentaire = $data['commentaire'];
        $this->commentaireDTO->updated_at = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris'));

        $result = $this->commentaireManager->updateCommentaire($commentaireToEdit, $this->commentaireDTO);
        if($result){
            return $this->json(['success' => true, $result], 200, [], ['groups' => 'commentaire_client']);
        }else{
            return $this->json($result, 500);
        }
    }


    /**
     * Modifie l'état de visibilité d'un commentaire.
     *
     * Cette méthode lit les données JSON du corps de la requête, récupère le commentaire associé via le repository
     * Commentaire, met à jour l'état de masquage via un Data Transfer Object (DTO) et invoque le manager pour appliquer
     * la modification. Retourne une réponse JSON contenant le résultat de l'opération.
     *
     * @param Request $request Objet représentant la requête HTTP reçue.
     *
     * @return Response Réponse JSON contenant le résultat de l'opération, avec les groupes de sérialisation spécifiés.
     */
    #[Route('/api/masquerCommentaire/{id}', name: 'app_masquer_commentaire')]
    public function masquerCommentaire(Commentaire $commentaire): Response
    {
        try{
            $commentaire->setMasquer(true);
            $this->em->flush();
            return $this->json(['success' => true], 200);
        }catch (\Exception $e){
            return $this->json(['success' => false], 500);
        }
    }
}
