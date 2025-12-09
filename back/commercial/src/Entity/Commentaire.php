<?php

namespace App\Entity;

use App\Repository\CommentaireRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: CommentaireRepository::class), Index(columns: ['sujet']), Index(columns: ['categorie']), Index(columns: ['created_at']), Index(columns: ['updated_at']), Index(columns: ['masquer']), Index(columns: ['id_client'])]
class Commentaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['commentaire_client', 'allCommentaires'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['commentaire_client', 'allCommentaires'])]
    private ?string $sujet = null;

    #[ORM\Column(length: 255)]
    #[Groups(['commentaire_client', 'allCommentaires'])]
    private ?string $categorie = null;

    #[ORM\Column(type: 'text')]
    #[Groups(['commentaire_client', 'allCommentaires'])]
    private ?string $commentaire = null;

    #[ORM\ManyToOne(inversedBy: 'commentaires')]
    #[Groups(['commentaire_client', 'allCommentaires'])]
    #[ORM\JoinColumn(name: "cree_par", referencedColumnName: "id", nullable: true)]
    private ?User $cree_par = null;

    #[ORM\Column]
    #[Groups(['commentaire_client', 'allCommentaires'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column]
    #[Groups(['commentaire_client', 'allCommentaires'])]
    private ?\DateTimeImmutable $updated_at = null;

    #[ORM\Column]
    #[Groups(['commentaire_client', 'allCommentaires'])]
    private ?bool $masquer = null;

    #[ORM\ManyToOne(inversedBy: 'commentaires')]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['commentaire_client', 'allCommentaires'])]
    private ?plateforme $plateforme_client = null;

    #[ORM\Column  (nullable: true)]
    #[Groups(['commentaire_client', 'allCommentaires'])]
    private ?int $id_client = null;

    #[ORM\ManyToOne(inversedBy: 'commentaires')]
    #[Groups(['commentaire_client', 'allCommentaires'])]
    private ?Prospect $prospect = null;

    public function getId(): ?int
    {
        return $this->id;
    }


    public function getSujet(): ?string
    {
        return $this->sujet;
    }

    public function setSujet(string $sujet): static
    {
        $this->sujet = $sujet;

        return $this;
    }

    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    public function setCategorie(string $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(string $commentaire): static
    {
        $this->commentaire = $commentaire;

        return $this;
    }

    public function getCreePar(): ?User
    {
        return $this->cree_par;
    }

    public function setCreePar(?User $cree_par): static
    {
        $this->cree_par = $cree_par;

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

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updated_at;
    }

    public function setUpdatedAt(\DateTimeImmutable $updated_at): static
    {
        $this->updated_at = $updated_at;

        return $this;
    }

    public function isMasquer(): ?bool
    {
        return $this->masquer;
    }

    public function setMasquer(bool $masquer): static
    {
        $this->masquer = $masquer;

        return $this;
    }

    public function getPlateformeClient(): ?plateforme
    {
        return $this->plateforme_client;
    }

    public function setPlateformeClient(?plateforme $plateforme_client): static
    {
        $this->plateforme_client = $plateforme_client;

        return $this;
    }

    public function getIdClient(): ?int
    {
        return $this->id_client;
    }

    public function setIdClient(?int $id_client): static
    {
        $this->id_client = $id_client;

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
}
