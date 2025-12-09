<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Représente un Data Transfer Object (DTO) pour les informations de l'étude.
 *
 * Cette classe contient les informations relatives à l'adresse et aux contacts
 * d'une étude. Les validations sont appliquées via des annotations pour garantir
 * l'intégrité des données.
 */
class EtudeAddressDTO
{
    #[Assert\NotBlank(message: "Le nom de l'étude ne doit pas être vide.")]
    public $societe;

    #[Assert\NotBlank(message: "Le téléphone ne doit pas être vide.")]
    #[Assert\Regex(
        pattern: "/^\+?[0-9]{10,15}$/",
        message: "Le numéro de téléphone n'est pas valide."
    )]
    public $telephone;

    #[Assert\NotBlank(message: "L'adresse de l'étude ne doit pas être vide.")]
    public $adresse;

    #[Assert\NotBlank(message: "La ville de l'étude ne doit pas être vide.")]
    public $ville;

    #[Assert\NotBlank(message: "Le code postale de l'étude ne doit pas être vide.")]
    public $cp;
}
