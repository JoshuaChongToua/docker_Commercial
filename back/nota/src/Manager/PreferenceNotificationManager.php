<?php

namespace App\Manager;

use App\Dto\TypeNotificationDTO;
use App\Repository\TypeNotificationRepository;
use App\Repository\PreferenceNotificationRepository;
use App\Entity\PreferenceNotification;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Exception;

class PreferenceNotificationManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private ValidatorInterface $validator,
        private TypeNotificationRepository $typeNotifRepo,
        private PreferenceNotificationRepository $prefNotifRepo
    )
    {}

    /**
     * Gère les erreurs de validation et retourne un tableau contenant les messages d'erreur, s'il y en a.
     *
     * @param array $errors Liste des erreurs de validation.
     * @return array|null Tableau des messages d'erreur ou null s'il n'y a pas d'erreurs.
     */
    private function handleValidationErrors($errors)
    {
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }
            return ['errors' => $errorMessages];
        }
        return null;
    }

    /**
     * Met à jour le type de notification d'un utilisateur.
     *
     * Cette méthode valide les données fournies, vérifie la cohérence des préférences de notification
     * et applique les mises à jour correspondantes à la base de données.
     *
     * @param User $user L'utilisateur pour lequel le type de notification doit être mis à jour.
     * @param TypeNotificationDTO $typeNotifDTO Les données fournies contenant le type de notification et sa valeur.
     *
     * @return array Retourne un tableau contenant les erreurs de validation, un message d'erreur, ou une confirmation de succès.
     */
    public function updateTypeNotification($user, TypeNotificationDTO $typeNotifDTO)
    {

        $errors = $this->validator->validate($typeNotifDTO);
        $validationResult = $this->handleValidationErrors($errors);

        if ($validationResult) {
            return $validationResult;
        }

        try {
            $typeNotification = $this->typeNotifRepo->findOneBySlug($typeNotifDTO->name);

            if (!$typeNotification) {
                return ['errors' => ['Type de notification non trouvé.']];
            }

            // Vérification de l'existence de la préférence de notification
            $preferenceNotification = $this->prefNotifRepo->findOneBy(['user' => $user, 'type_notification' => $typeNotification]);

            if ($preferenceNotification && $typeNotifDTO->value == false) {
                $this->em->remove($preferenceNotification);
            } elseif (!$preferenceNotification && $typeNotifDTO->value == true) {
                // Si la préférence n'existe pas et que la valeur est true, on la crée
                $preferenceNotification = new PreferenceNotification();
                $preferenceNotification->setUser($user);
                $preferenceNotification->setTypeNotification($typeNotification);
                $this->em->persist($preferenceNotification);
            }

            $this->em->flush();
            return ['success' => 1];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
}
