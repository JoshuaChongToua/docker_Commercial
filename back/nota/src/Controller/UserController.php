<?php

namespace App\Controller;

use App\Dto\PasswordDTO;
use App\Dto\UserDTO;
use App\Entity\User;
use App\Manager\UserManager;
use App\Dto\TypeNotificationDTO;
use App\Repository\UserRepository;
use App\Security\CheckRole;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use App\Manager\PreferenceNotificationManager;
use App\Repository\ParametresCompteRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\PreferenceNotificationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UserController extends AbstractController
{

    public function __construct(
        private CheckRole $checkRole,
        private PreferenceNotificationRepository $pnRepo,
        private UserRepository $ur,
        private PreferenceNotificationManager $prefNotifManager,
        private UserManager $userManager,
        private TypeNotificationDTO $typeNotifDTO,
        private UserDTO $userDTO,
        private ParametresCompteRepository $pcRepo,
        private ValidatorInterface $validator
    ) {}

    /**
     * Point d'entrée de l'API pour récupérer les informations de l'utilisateur connecté.
     *
     * @return Response Retourne les informations de l'utilisateur connecté au format JSON.
     */
    #[Route('/api/userConnected', name: 'app_user_connected')]
    public function userConnected(): Response
    {
        return $this->json($this->getUser(), 200, [], ['groups' => 'info_user']);
    }

    /**
     *
     */
    #[Route('/api/getUserPreferenceNotif', name: 'app_get_user_preference_notif')]
    public function getUserPreferenceNotif(): Response
    {

        $allNotifs = $this->pnRepo->findBy(['user' => $this->getUser()]);

        return $this->json($allNotifs, 200, [], ['groups' => 'notif_user']);
    }

    /**
     * Récupère les préférences Géorisques de l'utilisateur connecté.
     *
     * @return Response Réponse JSON contenant les données des préférences Géorisques.
     */
    #[Route('/api/getPreferenceGeorisques', name: 'app_get_user_preference_georisque')]
    public function getPreferenceGeorisques(): Response
    {

        $prefGeorisque = $this->pcRepo->findBy(['id' => $this->getUser()]);

        return $this->json($prefGeorisque, 200, [], ['groups' => 'georisque']);
    }

    /**
     * Met à jour les préférences de notification de l'utilisateur connecté.
     *
     * @param Request $request La requête contenant les données à mettre à jour.
     *
     * @return Response Retourne une réponse JSON contenant le résultat ou une erreur.
     */
    #[Route('/api/updatePreferenceNotif', name: 'app_update_preference_notif')]
    public function updatePreferenceNotif(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        $this->typeNotifDTO->name = $data['formName'] ?? null;
        $this->typeNotifDTO->value = $data['formValue'] ?? null;

        $result = $this->prefNotifManager->updateTypeNotification($this->getUser(), $this->typeNotifDTO);

        if (isset($result['errors'])) {
            return $this->json(['errors' => $result['errors']], 400);
        }

        return $this->json($result, 200);
    }

    /**
     * Met à jour la préférence "Joindre Georisques" de l'utilisateur.
     *
     * @param Request $request Requête HTTP contenant les données à mettre à jour.
     * @param EntityManagerInterface $em Gestionnaire d'entités pour la persistance des données.
     *
     * @return Response Réponse JSON avec les données mises à jour et un code de statut HTTP 200.
     */
    #[Route('/api/updatePreferenceGeorisques', name: 'app_update_preference_georisques')]
    public function updatePreferenceGeorisques(Request $request, EntityManagerInterface $em): Response
    {
        $data = json_decode($request->getContent());


        $userGeorisque = $this->getUser()->getParametresCompte()->setJoindreGeorisques($data->value);
        $em->persist($userGeorisque);
        $em->flush();

        return $this->json(
            $data,
            200
        );
    }

    #[Route('/api/updateReceptionFacturesParMail', name: 'app_update_reception_factures_par_mail')]
    public function updateReceptionFacturesParMail(Request $request, EntityManagerInterface $em): Response
    {
        $data = json_decode($request->getContent());
        $userRoles = $this->getUser()->getRoles();
        $allowedRoles = ["ROLE_SUPER_ADMIN", "ROLE_ADMIN", "ROLE_COMPTABLE"];

        if (!empty(array_intersect($userRoles, $allowedRoles))) {
            $receptionFacturesParMail = $this->getUser()->getParametresCompte()->setReceptionFactureParMail($data->value);
            $em->persist($receptionFacturesParMail);
            $em->flush();

            return $this->json($data, 200);
        }

        return $this->json("Accès refusé", 500);

    }

    #[Route('/api/updateReceptionAvoirsParMail', name: 'app_update_reception_avoirs_par_mail')]
    public function updateReceptionAvoirsParMail(Request $request, EntityManagerInterface $em): Response
    {
        $data = json_decode($request->getContent());
        $userRoles = $this->getUser()->getRoles();
        $allowedRoles = ["ROLE_SUPER_ADMIN", "ROLE_ADMIN", "ROLE_COMPTABLE"];

        if (!empty(array_intersect($userRoles, $allowedRoles))) {
            $receptionAvoirParMail = $this->getUser()->getParametresCompte()->setReceptionAvoirParMail($data->value);
            $em->persist($receptionAvoirParMail);
            $em->flush();

            return $this->json($data, 200);
        }

        return $this->json("Accès refusé", 500);

    }

    /**
     * Met à jour les informations du compte utilisateur.
     *
     * @param Request $request La requête contenant les données à mettre à jour.
     *
     * @return Response Une réponse JSON contenant soit les informations mises à jour, soit les erreurs.
     */
    #[Route('/api/updateUserAccount', name: 'app_update_user_account')]
    public function updateUserAccount(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $this->userDTO->prenom = $data['prenom_utilisateur'] ?? null;
        $this->userDTO->nom = $data['nom_utilisateur'] ?? null;
        $this->userDTO->email = $data['email']['new_email'] ?? null;
        $this->userDTO->tel_mobile = $data['tel_mobile'] ?? null;
        $this->userDTO->currentPassword = $data['password']['current_password'] ?? null;
        $this->userDTO->confirmNewPassword = $data['password']['confirm_new_password'] ?? null;
        $this->userDTO->newPassword = $data['password']['new_password'] ?? null;

        $passwordDTO = new PasswordDTO();
        $passwordDTO->password = $data['password']['new_password'] ?? null;

        if($passwordDTO->password){
            $violations = $this->validator->validate($passwordDTO);
            if(count($violations) > 0){
                return $this->json(["message" => "Mot de passe trop faible"], Response::HTTP_NOT_ACCEPTABLE);
            };
        }

        $result = $this->userManager->updateInfoUserAccount($this->getUser(), $this->userDTO);

        if (isset($result['errors'])) {
            return $this->json(['errors' => $result['errors']], 400);
        }

        return $this->json($result, 200);
    }


    /**
     * Met à jour les informations d'un utilisateur.
     *
     * Cette méthode reçoit une requête contenant les nouvelles informations de l'utilisateur,
     * récupère l'utilisateur à modifier à partir de son identifiant, puis applique les mises à jour.
     * En cas de succès, retourne une réponse JSON indiquant que les modifications ont été appliquées.
     * En cas d'erreur, capture l'exception et retourne une réponse JSON avec un message d'erreur.
     *
     * @param Request $request Requête contenant les informations mises à jour pour l'utilisateur.
     *
     * @return JsonResponse Réponse JSON indiquant le succès ou l'échec de l'opération.
     */
    #[Route('/api/updateUserInfos', name: 'app_update_user_infos', methods: ['POST'])]
    public function updateUserInfos(Request $request)
    {

        $data = json_decode($request->getContent(), true);
        $userAEditer = $this->ur->find($data['id']);
        try {
            $this->userDTO->nom = $data['nom'];
            $this->userDTO->prenom = $data['prenom'];
            $this->userDTO->email = $data['email'];
            $this->userDTO->roles = $data['roles'];
            $this->userManager->updateUserBySuperAdmin($userAEditer, $this->userDTO);

            return $this->json(['success' => true, 'message' => "Les informations ont bien été modifiées!"], 200, []);
        } catch (\Exception $e) {
            return $this->json(['success' => false, 'message' => unserialize($e->getMessage())], 500);
        }
    }


    /**
     * Désactive un utilisateur par un administrateur.
     *
     * @param Request $request La requête HTTP contenant les données pour désactiver l'utilisateur.
     *
     * @return Response Une réponse JSON contenant le résultat de l'opération de désactivation.
     */
    #[Route('/api/userDesactivatedByAdmin', name: 'app_desactivate_user', methods: ['POST'])]
    public function deactivateUser(Request $request)
    {
        $this->checkRole->checkRole(['ROLE_SUPER_ADMIN']);

        $data = json_decode($request->getContent(), true);

        $currentUser = $this->getUser();
        $userToChange = $this->ur->find($data['id']) ?? null;
        $status = $data['accountStatus'] ?? null;

        $response = $this->userManager->desactivateUser($currentUser, $userToChange, $status);

        return $this->json($response);
    }
}
