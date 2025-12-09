<?php

namespace App\Manager;

use App\Dto\UserDTO;
use App\Entity\User;
use App\Service\Tools;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Exception;
use Psr\Log\LoggerInterface;

class UserManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private ValidatorInterface $validator,
        private UserPasswordHasherInterface $passwordHasher,
        private LoggerInterface $logger,
        private Tools $tools
    ) {}

    /**
     *
     * Met à jour les informations du compte utilisateur.
     *
     * @param User $user L'utilisateur dont les informations doivent être mises à jour.
     * @param UserDTO $userDTO Contient les nouvelles informations de l'utilisateur.
     *
     * @return array Retourne un tableau avec le résultat de l'opération, incluant les erreurs de validation ou le succès.
     *
     * @throws Exception Si une erreur se produit lors de la mise à jour de la base de données.
     */
    public function updateInfoUserAccount(User $user, UserDTO $userDTO)
    {

        $errors = $this->validator->validate($userDTO);
        $validationResult = $this->tools->handleValidationErrors($errors);
        if (!$this->passwordHasher->isPasswordValid($user, $userDTO->currentPassword)) {
            $validationResult = ['errors' => ['Le mot de passe actuel est incorrect.']];
        }elseif ($userDTO->tel_mobile === null) {
            $validationResult = ['errors' => ['Les mots de passe ne correspondent pas.']];
        }

        if ($validationResult) {
            return $validationResult;
        }

        try {
            $success_with_relog = 0;
            $user->setPrenom($userDTO->prenom);
            $user->setNom($userDTO->nom);
            $user->setTelephone2($userDTO->tel_mobile);

            if ($userDTO->newPassword) {
                $this->updatePassword($user, $userDTO->newPassword, $userDTO->confirmNewPassword);
                $success_with_relog = 1;
            }
            if ($userDTO->email) {
                $user->setEmail($userDTO->email);
                $success_with_relog = 1;
            }

            $this->em->flush();
            $this->logger->info('User account updated', ['user_id' => $user->getId()]);
            return ['success' => 1, 'success_with_relog' => $success_with_relog];
        } catch (Exception $e) {
            $this->logger->error('Error updating user account', ['user_id' => $user->getId(), 'error' => $e->getMessage()]);
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Met à jour le mot de passe de l'utilisateur.
     *
     * @param User $user L'utilisateur pour lequel le mot de passe doit être mis à jour.
     * @param string $newPassword Le nouveau mot de passe proposé.
     * @param string $confirmPassword La confirmation du nouveau mot de passe.
     *
     * @return array Retourne un tableau contenant le succès de l'opération ou une erreur si les mots de passe ne correspondent pas.
     */
    public function updatePassword($user, $newPassword, $confirmPassword)
    {
        if ($newPassword !== $confirmPassword) {
            return ['errors' => ['Les mots de passe ne correspondent pas.']];
        }
        $user->setPassword($this->passwordHasher->hashPassword($user, $newPassword));
        return ['success' => 1];
    }

    /**
     *
     * Met à jour les informations d'un utilisateur par un super administrateur.
     *
     * @param User $user L'utilisateur dont les informations doivent être mises à jour.
     * @param UserDTO $userDTO Contient les nouvelles informations et rôles de l'utilisateur.
     *
     * @return bool Retourne true si la mise à jour a été effectuée avec succès.
     *
     * @throws \Exception Si des erreurs de validation se produisent ou en cas d'erreur lors de la mise à jour de la base de données.
     */
    public function updateUserBySuperAdmin($user, UserDTO $userDTO)
    {
        $errors = $this->validator->validate($userDTO);

        $validationResult = $this->tools->handleValidationErrors($errors);

        if (!empty($validationResult)) {
            throw new \Exception(serialize($validationResult));
        }
        try {

            $user->setPrenom($userDTO->prenom);
            $user->setNom($userDTO->nom);
            $user->setEmail($userDTO->email);
            $user->setRoles($userDTO->roles);

            $this->em->flush();
            return true;
        } catch (Exception $e) {
            throw  new  \Exception("Une erreur est survenue lors de la mise à jour de l'utilisateur. Veuillez réessayer.");
        }
    }

    /**
     *
     * Désactive ou active un utilisateur en fonction du statut fourni.
     *
     * @param mixed $currentUser L'utilisateur courant effectuant l'opération.
     * @param mixed $userToDesactivate L'utilisateur à désactiver ou activer.
     * @param mixed $status Le statut indiquant si l'utilisateur doit être actif ou inactif.
     *
     * @return array Retourne un tableau contenant le succès ou l'échec de l'opération, ainsi qu'un message explicatif.
     *
     * @throws \Exception Si une erreur survient lors de la mise à jour de la base de données.
     */
    public function desactivateUser($currentUser, $userToDesactivate, $status):array
    {
        if ($userToDesactivate === null || $status === null) {
            return ['success' => false, 'message' => "Les données envoyées sont incorrectes"];
        }elseif (!$userToDesactivate) {
            return ['success' => false, 'message' => "L'utilisateur n'existe pas"];
        }

        $isAdmin = in_array('ROLE_SUPER_ADMIN', $currentUser->getRoles());
        $hasSameEtude = $currentUser->getEtude()->getId() === $userToDesactivate->getEtude()->getId();

        if (!$isAdmin || !$hasSameEtude) {
            return ["success" => false, "message" => "Vous n'avez pas l'autorisation "];
        }

        try {
            $userToDesactivate->getParametresCompte()->setActif($status);
            $this->em->flush();
            $message = "L'utilisateur a été " . ($userToDesactivate == true ? 'activé !' : 'désactivé !');
            return ['success' => true, 'message' => $message];
        } catch (\Exception $e) {
            $this->logger->error('Error desactivating user', ['user_id' => $userToDesactivate->getId(), 'error' => $e->getMessage()]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
