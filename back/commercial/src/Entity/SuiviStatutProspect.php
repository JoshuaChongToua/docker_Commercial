<?php

namespace App\Entity;

use App\Repository\SuiviStatutProspectRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: SuiviStatutProspectRepository::class), Index(columns: ['created_at'])]
class SuiviStatutProspect
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['info_suivi_statut_prospect'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'suiviStatutProspects')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['info_prospect', 'info_suivi_statut_prospect'])]
    private ?StatutProspect $statut_prospect = null;

    #[ORM\ManyToOne(inversedBy: 'suiviStatutProspects')]
    #[ORM\JoinColumn(nullable: false)]

    private ?Prospect $prospect = null;

    #[ORM\ManyToOne(inversedBy: 'suiviStatutProspects')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['info_prospect', 'info_suivi_statut_prospect'])]
    private ?User $user = null;

    #[ORM\Column]
    #[Groups(['info_prospect', 'info_suivi_statut_prospect'])]
    private ?\DateTimeImmutable $created_at = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStatutProspect(): ?StatutProspect
    {
        return $this->statut_prospect;
    }

    public function setStatutProspect(?StatutProspect $statut_prospect): static
    {
        $this->statut_prospect = $statut_prospect;

        return $this;
    }

    public function getProspect(): ?Prospect
    {
        return $this->prospect;
    }

    public function setProspect(?Prospect $prospect): static
    {
        $this->prospect = $prospect;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(\DateTimeImmutable $created_at): static
    {
        $this->created_at = $created_at;

        return $this;
    }
}
