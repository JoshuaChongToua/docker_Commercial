<?php

namespace App\Dto;

use App\Entity\Etude;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Classe AvoirDTO.
 *
 * Représente un avoir avec des validations pour les champs principaux.
 */
class AvoirDTO
{
    #[Assert\NotBlank(message: "Le numéro d'avoir ne doit pas être vide.")]
    #[Assert\Length(min: 5, max: 255)]
    #[Assert\Regex(
        pattern: "/^AVU(P)?NOT\d{4}(0[1-9]|1[0-2])-\d+$/",
        message: "Le numéro d'avoir n'est pas valide."
    )]
    public string $numero;

    #[Assert\NotBlank(message: "Le montant HT ne peut pas être vide.")]
    #[Assert\Type(type: 'float', message: "Le montant HT doit être un nombre.")]
    public float $montantHT;

    #[Assert\NotBlank(message: "Le montant TTC ne peut pas être vide.")]
    #[Assert\Type(type: 'float', message: "Le montant TTC doit être un nombre.")]
    public float $montantTTC;

    #[Assert\NotBlank(message: "La date de création ne doit pas être vide.")]
    public \DateTimeImmutable $createdAt;

    #[Assert\NotBlank(message: "Le type d'avoir ne doit pas être vide.")]
    #[Assert\Choice(choices: ["URBANISME", "PACK-URBANISME"], message: "Le type d'avoir doit être l'un des suivants : {{choices}}.")]
    public string $type;

    #[Assert\NotBlank(message: "Le montant résiduel ne peut pas être vide.")]
    #[Assert\Type(type: 'float', message: "Le montant résiduel doit être un nombre.")]
    public float $montantResiduel;

    #[Assert\NotBlank(message: "Le champ 'etude' ne doit pas être vide.")]
    public Etude $etude;

    #[Assert\NotBlank(message: "Le champ 'etat' ne doit pas être vide.")]
    public int $etat;

    #[Assert\NotBlank(message: "Le champ 'export_sage' ne doit pas être vide.")]
    public int $export_sage;
}
