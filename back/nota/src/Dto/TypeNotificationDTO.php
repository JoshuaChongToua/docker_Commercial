<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Classe TypeNotificationDTO.
 *
 * Représente un type de notification avec des validations pour les champs principaux.
 */
class TypeNotificationDTO
{
    #[Assert\NotBlank(message: "Le nom de la notification ne doit pas être vide.")]
    public $name;

    #[Assert\Type(
        type: 'bool',
        message: "La valeur du type de notification doit être un booléen."
    )]
    public $value;
}
