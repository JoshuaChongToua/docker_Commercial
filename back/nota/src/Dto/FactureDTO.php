<?php

namespace App\Dto;

use App\Entity\Etude;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Classe FactureDTO.
 *
 * Représente une facture avec des validations pour les champs principaux.
 */
class FactureDTO
{


    #[Assert\NotBlank(message: "Le numéro de facture ne doit pas être vide.")]
    #[Assert\Length(min: 5, max: 255)]
    #[Assert\Regex(
        pattern: "/^(FANOT|FUNOT|FUPNOT|FPNOT)\d{4}(0[1-9]|1[0-2])-\d+$/",
        message: "Le numéro de facture n'est pas valide."
    )]
    public string $numero;

    #[Assert\NotBlank(message: "Le moyen de paiement ne peux pas etre vide.")]
    #[Assert\Choice(choices: ["CB", "PRELEVEMENT", "VIREMENT"], message: "Vous devez choisir une des valeurs suivantes {{ choices }}.")]
    #[Assert\Length(min: 2, max: 255)]
    public string $moyen_paiement;

    #[Assert\NotBlank(message: "Le montantHT ne peux pas etre vide.")]
    public float $montantHT;

    #[Assert\NotBlank(message: "Le montantTTC ne peux pas etre vide.")]
    public float $montantTTC;

    #[Assert\NotBlank(message: "La date de création de la conversation ne doit pas être vide.")]
    public \DateTimeImmutable $created_at;

    #[Assert\NotBlank(message: "Le type de l'achat de la conversation ne doit pas être vide.")]
    #[Assert\Choice(choices: ["PACK", "ABONNEMENT", "URBANISME", "ABONNEMENTSP","PACKSP"], message: "Vous devez choisir une des valeurs suivantes {{choices}}.}}")]
    public string $type;

    #[Assert\NotBlank(message: "Le champ etude ne doit pas être vide.")]
    public Etude $etude;

    public bool $paye;
}
