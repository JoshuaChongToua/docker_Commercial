<?php

namespace App\Controller;

use App\Entity\User;
use App\Manager\UserManager;
use App\Repository\UserRepository;
use App\Services\EmailingService;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Encoder\JWTEncoderInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

class UserController extends AbstractController
{
    public function __construct(private readonly UserRepository $userRepository,
                                private readonly EntityManagerInterface $em,
                                private readonly EmailingService $emailingService,
                                private readonly UserPasswordHasherInterface $passwordHasher,
                                private readonly JWTEncoderInterface $JWTTokenManager,
    ){}

    #[Route('/api/userConnected', name: 'app_user_connected')]
    public function userConnected(): Response
    {
        return $this->json($this->getUser(), 200, [], ['groups' => 'info_user']);
    }

    #[Route('/api/getAllCommerciaux', name: 'app_get_all_commerciaux')]
    public function getAllCommerciaux()
    {
        $listCommerciaux = $this->userRepository->findAll();
        return $this->json($listCommerciaux, 200, [], ['groups' => 'infos_user_with_departement']);
    }

    #[Route('/api/getAllDepartementsOfUserConnected', name: 'app_get_all_departements_of_user_connected')]
    public function getAllDepartementsOfUserConnected()
    {
        $user = $this->getUser();
        $secteur = $user->getDepartements();
        return $this->json($secteur, 200, [], ['groups' => 'infos_user_with_departement']);
    }

    #[Route('/api/bloquerDebloquerUtilisateur/{id}', name: 'app_bloquer_debloquer_utilisateur')]
    public function bloquerDebloquerUtilisateur(User $user)
    {
        try{
            $user->setCompteBloque(!$user->isCompteBloque());
            $this->em->flush();
            return $this->json(['success' => true],200);
        }catch (\Exception $e){
            return $this->json(['error' => true, 'message' => $e->getMessage()],200);
        }
    }

    #[Route('/api/creationUtilisateurCommercial', name: 'app_create_user_commercial', methods: ['POST']) ]
    public function createUtilisateurCommercial(Request $request, UserManager $userManager): Response
    {
        $newDataUser = json_decode($request->getContent(), true);
        $userCreated = $userManager->createUser($newDataUser);

        if ($userCreated) {
            return $this->handlePasswordReset($userCreated);
        }

        return $this->json([
            'error' => true,
            'message' => 'Une erreur est survenue lors de la création de l\'utilisateur'
        ], Response::HTTP_INTERNAL_SERVER_ERROR);

    }

    #[Route('/api/editUtilisateurCommercial/{id}', name: 'app_edit_user_commercial', methods: ['POST']) ]
    public function editUtilisateurCommercial(User $user, Request $request, UserManager $userManager): Response
    {
        $newDataUser = json_decode($request->getContent(), true);
        $response = $userManager->editUser($user, $newDataUser);

        if($response){
            return $this->json(['success' => true, 'id' => $user->getId()],200);
        }else{
            return $this->json(['error' => true, 'message' => 'une erreur est survenue lors de l\'édition de l\'utilisateur'],500);
        }

    }

    #[Route('/api/reset-password/{id}', name:' app_reset_password', methods: ['GET'])]
    public function resetPassword(User $user, JWTEncoderInterface $tokenInterface): JsonResponse
    {
        return $this->handlePasswordReset($user, $tokenInterface);
    }

    #[Route('/valid-new-password', name:'app_valid_new_password', methods: ['POST'])]
    public function validNewPassword(Request $request, UserRepository $userRepository, JWTTokenManagerInterface $tokenManager): Response
    {
        $data = json_decode($request->getContent(), true);

        $user = $userRepository->findOneBy(['tokenResetPassword' => $data['token']]);
        if (!$user) {
            return $this->json([
                'message' => 'Ce lien est expiré. Veuillez refaire une demande de réinitialisation.'
            ], Response::HTTP_FORBIDDEN);
        }
        try {
            $tokenExp = $tokenManager->parse($data['token'])['exp'];

            if ($tokenExp < time()) {
                return $this->json([
                    'message' => 'Ce lien est expiré. Veuillez refaire une demande de réinitialisation.'
                ], Response::HTTP_FORBIDDEN);
            }

            if ($data['newPassword'] !== $data['confirmNewPassword']) {
                return $this->json([
                    'message' => 'Les mots de passe ne correspondent pas.'
                ], Response::HTTP_BAD_REQUEST);
            }
            $user->setPassword($this->passwordHasher->hashPassword($user, $data['newPassword']));
            $user->setTokenResetPassword(null);
            $this->em->flush();

            return $this->json([
                'message' => 'Votre mot de passe a été modifié avec succès.'
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return $this->json(['message' => 'Ce lien est expiré. Veuillez refaire une demande de réinitialisation.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // La MAJ du mot de passe via la section 'Profil'

    #[Route('/api/majPasswordUtilisateur', name:'app_maj_password_utilisateur', methods: ['POST'])]
    public function majPasswordUtilisateur(Request $request){

        $user = $this->getUser();
        $data = json_decode($request->getContent(), true);

        if (!$user instanceof PasswordAuthenticatedUserInterface) {
            return $this->json(['error' => true, 'message' => 'User doit implementer PasswordAuthenticatedUserInterface.']);
        }
        if(!($this->passwordHasher->isPasswordValid($user, $data['current_password']))){
            return $this->json(['error' => true, 'message' => 'Mot de passe actuel incorrect']);
        }
        if($data['new_password'] !== $data['confirm_new_password']){
            return $this->json(['error' => true, 'message' =>'Les mots de passe ne correspondent pas']);
        }
        try{
            $user->setPassword($this->passwordHasher->hashPassword($user, $data['new_password']));
            $this->em->flush();
            return $this->json(['success' => true],200);

        }catch (\Exception $e){
            return $this->json(['error' => true, 'message' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    private function handlePasswordReset(User $user): JsonResponse
    {
        $token = $this->JWTTokenManager->encode([
            'email' => $user->getUsername(),
            'exp' => (new \DateTime('+10 minutes'))->getTimestamp()
        ]);

        $user->setTokenResetPassword($token);

        try {
            $this->em->flush();
            $this->emailingService->sendMailResetPassword($user);

            return $this->json([
                'message' => 'Un lien vous a été envoyé'
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return $this->json([
                'message' => 'Une erreur s\'est produite'
            ], Response::HTTP_FORBIDDEN);
        }
    }
}
