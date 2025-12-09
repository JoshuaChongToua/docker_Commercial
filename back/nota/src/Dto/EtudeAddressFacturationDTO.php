<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Classe représentant les informations de facturation pour une étude.
 *
 * Cette classe contient les propriétés nécessaires pour stocker les données d'adresse de facturation,
 * telles que l'adresse, la ville, le code postal ainsi qu'un indicateur pour déterminer si l'adresse
 * de facturation diffère de l'adresse principale.
 */
class EtudeAddressFacturationDTO
{
    #[Assert\Type(
        type: 'bool',
        message: "La valeur de facturation_different doit être un booléen."
    )]
    public $facturation_differente;

    public $adresse_facturation;

    public $ville_facturation;

    public $cp_facturation;
}
