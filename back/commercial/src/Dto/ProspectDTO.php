<?php

namespace App\Dto;

use App\Entity\Activite;
use App\Entity\Plateforme;
use App\Entity\StatutProspect;
use Symfony\Component\Validator\Constraints as Assert;

class ProspectDTO
{
    public $id;

    #[Assert\NotBlank]
    #[Assert\NotNull]
    #[Assert\Type(Plateforme::class)]
    public $plateforme;

    #[Assert\NotBlank]
    #[Assert\NotNull]
    public $societe;

    public $siren;

    public $crpcen;

    #[Assert\Email]
    #[Assert\NotBlank]
    #[Assert\NotNull]
    public $email;

    #[Assert\NotBlank]
    #[Assert\NotNull]
    public $telephone;

    #[Assert\NoSuspiciousCharacters]
    #[Assert\NotNull]
    public $nom;

    #[Assert\NoSuspiciousCharacters]
    #[Assert\NotNull]
    public $prenom;

    #[Assert\NotBlank]
    #[Assert\NotNull]
    public $adresse;

    #[Assert\NotBlank]
    #[Assert\NotNull]
    public $cp;

    #[Assert\NotBlank]
    #[Assert\NotNull]
    public $ville;

    public $logiciel;

    #[Assert\Type(Activite::class)]
    public $activite;
    #[Assert\Type(StatutProspect::class)]
    public $statut;

    public $informations_complementaires;
    public $civilite;

    public $forme_juridique;

}