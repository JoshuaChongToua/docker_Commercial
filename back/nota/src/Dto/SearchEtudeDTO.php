<?php

namespace App\Dto;

use App\Entity\Etude;
use App\Entity\User;
use phpDocumentor\Reflection\Types\Boolean;
use Symfony\Component\Serializer\Attribute\Groups;

/**
 * Classe représentant un DTO pour la recherche d'une étude.
 *
 * Fournit les données nécessaires pour le contexte "commercial_fiche_client",
 * incluant les informations de l'étude, le super admin, les crédits et l'abonnement.
 */
class SearchEtudeDTO
{
    #[Groups(['commercial_fiche_client'])]
    public Etude $etude;
    #[Groups(['commercial_fiche_client'])]
    public ?User $superAdmin;

    #[Groups(['commercial_fiche_client'])]
    public mixed $credits;

    #[Groups(['commercial_fiche_client'])]
    public mixed $abonnement;

    #[Groups(['commercial_fiche_client'])]
    public const PLATEFORME = 'NOT';

    #[Groups(['commercial_fiche_client'])]
    public const TYPE = 'client';
    #[Groups(['commercial_fiche_client'])]
    public bool $aDejaEffectueUnAchat;

    public function __construct(
        Etude $e,
        ?User $sA,
        mixed $c,
        mixed $a,
        bool $dejaAcheteAboOuPack

    ) {
        $this->etude = $e;
        $this->superAdmin = $sA;
        $this->credits = $c;
        $this->abonnement = $a;
        $this->aDejaEffectueUnAchat = $dejaAcheteAboOuPack;
    }

    #[Groups(['commercial_fiche_client'])]
    public function getPlateforme(): string
    {
        return self::PLATEFORME;
    }

    #[Groups(['commercial_fiche_client'])]
    public function getType(): string
    {
        return self::TYPE;
    }
}
