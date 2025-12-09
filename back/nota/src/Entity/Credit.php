<?php

namespace App\Entity;

use App\Repository\CreditRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: CreditRepository::class), Index(columns: ['offert']), Index(columns: ['solde']), Index(columns: ['solde_dernier_achat'])]
class Credit
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['infos_etude','prochain_prelev','commercial_get_solde'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['infos_etude','prochain_prelev', 'commercial_fiche_client'])]
    private ?int $offert = null;

    #[ORM\Column]
    #[Groups(['infos_etude','prochain_prelev', 'commercial_fiche_client', 'commercial_get_solde','new_etude','periode_essai', 'fin_de_pack'])]
    private ?int $solde = null;

    #[ORM\Column]
    #[Groups(['infos_etude','prochain_prelev', 'commercial_fiche_client', 'commercial_get_solde','new_etude','periode_essai','fin_de_pack'])]
    private ?int $solde_dernier_achat = null;

    #[ORM\OneToOne(inversedBy: 'credit', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Etude $etude = null;

    #[ORM\OneToOne(inversedBy: 'credit', cascade: ['persist', 'remove'])]
    private ?GroupeEtude $groupe_etude = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function isOffert(): ?int
    {
        return $this->offert;
    }

    public function setOffert(int $offert): static
    {
        $this->offert = $offert;

        return $this;
    }

    public function getSolde(): ?int
    {
        return $this->solde;
    }

    public function setSolde(int $solde): static
    {
        $this->solde = $solde;

        return $this;
    }

    public function getSoldeDernierAchat(): ?int
    {
        return $this->solde_dernier_achat;
    }

    public function setSoldeDernierAchat(int $solde_dernier_achat): static
    {
        $this->solde_dernier_achat = $solde_dernier_achat;

        return $this;
    }

    public function getEtude(): ?Etude
    {
        return $this->etude;
    }

    public function setEtude(Etude $etude): static
    {
        $this->etude = $etude;

        return $this;
    }

    public function getGroupeEtude(): ?GroupeEtude
    {
        return $this->groupe_etude;
    }

    public function setGroupeEtude(?GroupeEtude $groupe_etude): static
    {
        $this->groupe_etude = $groupe_etude;

        return $this;
    }
}
