<?php

namespace App\Entity;

use App\Repository\AlerteRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: AlerteRepository::class), Index(columns: ['id_client']), Index(columns: ['categorie']), Index(columns: ['etat']), Index(columns: ['sujet']), Index(columns: ['created_at']), Index(columns: ['updated_at']), Index(columns: ['masquer']), Index(columns: ['date_debut']), Index(columns: ['date_report'])]
class Alerte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    private ?string $categorie = null;

    #[ORM\Column(length: 255)]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    private ?bool $etat = null;

    #[ORM\Column(type: 'text')]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    private ?string $commentaire = null;

    #[ORM\ManyToOne(inversedBy: 'alertes')]
    #[ORM\JoinColumn(name: "traite_par", referencedColumnName: "id", nullable: true)]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    private ?User $traite_par = null;

    #[ORM\ManyToOne(inversedBy: 'alertes')]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    #[ORM\JoinColumn(name: "cree_par", referencedColumnName: "id", nullable: true)]
    private ?User $cree_par = null;

    #[ORM\Column(length: 255)]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    private ?string $sujet = null;

    #[ORM\Column]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    private ?\DateTimeImmutable $updated_at = null;

    #[ORM\Column]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    private ?bool $masquer = null;

    #[ORM\ManyToOne(inversedBy: 'alertes')]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    private ?Plateforme $plateforme_client = null;

    #[ORM\Column (nullable: true)]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    private ?int $id_client = null;

    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $date_debut = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    private ?\DateTimeImmutable $date_report = null;

    #[ORM\ManyToOne]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    private ?User $reporte_par = null;

    #[ORM\ManyToOne(inversedBy: 'alertes')]
    #[Groups(['alerte_client', 'allAlertes', 'agenda_events'])]
    private ?Prospect $prospect = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getTraitePar(): ?User
    {
        return $this->traite_par;
    }

    public function setTraitePar(?User $traite_par): static
    {
        $this->traite_par = $traite_par;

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

    public function isMasquer(): ?bool
    {
        return $this->masquer;
    }

    public function setMasquer(bool $masquer): static
    {
        $this->masquer = $masquer;

        return $this;
    }

    public function getPlateformeClient(): ?Plateforme
    {
        return $this->plateforme_client;
    }

    public function setPlateformeClient(?Plateforme $plateforme_client): static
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

    public function getDateDebut(): ?\DateTimeInterface
    {
        return $this->date_debut;
    }

    public function setDateDebut(\DateTimeInterface $date_debut): static
    {
        $this->date_debut = $date_debut;

        return $this;
    }

    public function getDateReport(): ?\DateTimeImmutable
    {
        return $this->date_report;
    }

    public function setDateReport(?\DateTimeImmutable $date_report): static
    {
        $this->date_report = $date_report;

        return $this;
    }

    public function getReportePar(): ?User
    {
        return $this->reporte_par;
    }

    public function setReportePar(?User $reporte_par): static
    {
        $this->reporte_par = $reporte_par;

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
