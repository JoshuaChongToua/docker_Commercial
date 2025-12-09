<?php

namespace App\Entity;

use App\Repository\RendezVousRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: RendezVousRepository::class), Index(columns: ['categorie']), Index(columns: ['etat']), Index(columns: ['sujet']), Index(columns: ['created_at']), Index(columns: ['updated_at']), Index(columns: ['id_client']), Index(columns: ['masquer']), Index(columns: ['date_debut']), Index(columns: ['date_fin'])]
class RendezVous
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'rendezVous')]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    #[ORM\JoinColumn(name: "cree_par", referencedColumnName: "id", nullable: true)]
    private ?User $cree_par = null;

    #[ORM\Column(length: 255)]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    private ?string $categorie = null;

    #[ORM\Column(length: 255)]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    private ?bool $etat = null;

    #[ORM\Column(type: 'text')]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    private ?string $commentaire = null;

    #[ORM\Column(length: 255)]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    private ?string $sujet = null;

    #[ORM\Column]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    private ?\DateTimeImmutable $updated_at = null;

    #[ORM\ManyToOne(inversedBy: 'rendez_vous_attribue_a')]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    #[ORM\JoinColumn(name: "attribue_a", referencedColumnName: "id", nullable: true)]
    private ?User $attribue_a = null;

    #[ORM\Column]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    private ?array $email_client = [];

    #[ORM\ManyToOne(inversedBy: 'rendezVouses')]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    private ?plateforme $plateforme_client = null;

    #[ORM\Column  (nullable: true)]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    private ?int $id_client = null;

    #[ORM\Column]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    private ?bool $masquer = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    private ?\DateTimeInterface $date_debut = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    private ?\DateTimeInterface $date_fin = null;

    #[ORM\ManyToOne(inversedBy: 'rendezVouses')]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events'])]
    private ?Prospect $prospect = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    public function setCategorie(string $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    public function getEtat(): ?bool
    {
        return $this->etat;
    }

    public function setEtat(bool $etat): static
    {
        $this->etat = $etat;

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

    public function getSujet(): ?string
    {
        return $this->sujet;
    }

    public function setSujet(string $sujet): static
    {
        $this->sujet = $sujet;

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

    public function getAttribueA(): ?User
    {
        return $this->attribue_a;
    }

    public function setAttribueA(?User $attribue_a): static
    {
        $this->attribue_a = $attribue_a;

        return $this;
    }

    public function getEmailClient(): ?array
    {
        return $this->email_client;
    }

    public function setEmailClient(array $email_client): static
    {
        $this->email_client = $email_client;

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

    public function isMasquer(): ?bool
    {
        return $this->masquer;
    }

    public function setMasquer(bool $masquer): static
    {
        $this->masquer = $masquer;

        return $this;
    }

    public function getDateDebut(): ?\DateTimeInterface
    {
        return $this->date_debut;
    }

    public function setDateDebut(\DateTimeInterface $date_debut): static
    {
        $this->date_debut = $date_debut;

        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->date_fin;
    }

    public function setDateFin(\DateTimeInterface $date_fin): static
    {
        $this->date_fin = $date_fin;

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
