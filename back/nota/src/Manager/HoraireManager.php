<?php

namespace App\Manager;

use App\Dto\EtudeUpdateDto;
use App\Dto\HoraireUpdateDto;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Proxies\__CG__\App\Entity\Horaire;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class HoraireManager
{

    private $em;
    private $validator;


    public function __construct(EntityManagerInterface $em, ValidatorInterface $validator)
    {
        $this->em = $em;
        $this->validator = $validator;
    }

    /**
     * Gère les erreurs de validation en extrayant les messages d'erreur.
     *
     * @param array $errors Liste des erreurs de validation.
     * @return array|null Retourne un tableau de messages d'erreur ou null si aucune erreur.
     */
    private function handleValidationErrors($errors)
    {
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }
            return  $errorMessages;
        }
        return null;
    }

    /**
     * Met à jour les horaires pour l'utilisateur spécifié.
     *
     * Valide les données fournies dans le DTO HoraireUpdateDto. En cas d'erreurs
     * de validation, retourne ces erreurs. Sinon, met à jour les horaires de
     * l'étude associée à l'utilisateur, persiste les modifications et retourne
     * une confirmation de succès. Si une exception survient pendant l'opération,
     * retourne un message d'erreur.
     *
     * @param User $user L'utilisateur pour lequel les horaires doivent être mis à jour.
     * @param HoraireUpdateDto $horaireUpdateDto DTO contenant les nouvelles informations de mise à jour des horaires.
     *
     * @return array Résultat de la mise à jour, contenant soit une clé 'success' en cas de succès,
     *               soit une clé 'error' en cas d'échec.
     */
    public function updateHoraires($user, HoraireUpdateDto $horaireUpdateDto)
    {
        $errors = $this->validator->validate($horaireUpdateDto);
        $validationResult = $this->handleValidationErrors($errors);

        if ($validationResult) {
            return $validationResult;
        }

        try {
            $etude = $user->getEtude();
            $etude->setHoraires($horaireUpdateDto->horaires);
            $this->em->flush();
            return ['success' => 1];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
}
