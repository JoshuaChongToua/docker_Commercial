<?php

namespace App\Entity;

use App\Repository\ImportProspectRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: ImportProspectRepository::class)]
class ImportProspect
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["info_historique_importation"])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(["info_historique_importation"])]
    private ?int $nb_prospect = null;

    #[ORM\ManyToOne(inversedBy: 'importProspects')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(["info_historique_importation"])]
    private ?User $user = null;

    #[ORM\Column]
    #[Groups(["info_historique_importation"])]
    private ?\DateTimeImmutable $created_at = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNbProspect(): ?int
    {
        return $this->nb_prospect;
    }

    public function setNbProspect(int $nb_prospect): static
    {
        $this->nb_prospect = $nb_prospect;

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
