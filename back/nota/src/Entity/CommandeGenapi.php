<?php

namespace App\Entity;

use App\Repository\CommandeGenapiRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: CommandeGenapiRepository::class), Index(columns: ['dossier']), Index(columns: ['created_at']), Index(columns: ['sent_at']), Index(columns: ['nom_dossier']), Index(columns: ['compte_primaire']), Index(columns: ['compte_secondaire'])]
class CommandeGenapi
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['last_10_erp', 'last_10_urbanisme', 'all_erp', 'all_urbanisme','data_for_justificatifs_erp','all_factures'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['last_10_erp', 'last_10_urbanisme', 'all_erp', 'all_urbanisme','data_for_justificatifs_erp','all_factures'])]
    private ?int $dossier = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $sent_at = null;

    #[ORM\OneToOne(inversedBy: 'commandeGenapi', cascade: ['persist', 'remove'])]
    private ?Erp $erp = null;

    #[ORM\OneToOne(inversedBy: 'commandeGenapi', cascade: ['persist', 'remove'])]
    private ?Urbanisme $urbanisme = null;

    #[ORM\Column(length: 124)]
    #[Groups(['data_for_justificatifs_erp','all_factures'])]
    private ?string $nom_dossier = null;

    #[ORM\Column(length: 124, nullable: true)]
    #[Groups(['data_for_justificatifs_erp','all_factures'])]
    private ?string $compte_primaire = null;

    #[ORM\Column(length: 124, nullable: true)]
    #[Groups(['data_for_justificatifs_erp','all_factures'])]
    private ?string $compte_secondaire = null;

    #[ORM\Column(nullable: true)]
    private ?int $id_dossier = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDossier(): ?int
    {
        return $this->dossier;
    }

    public function setDossier(int $dossier): static
    {
        $this->dossier = $dossier;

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

    public function getSentAt(): ?\DateTimeImmutable
    {
        return $this->sent_at;
    }

    public function setSentAt(?\DateTimeImmutable $sent_at): static
    {
        $this->sent_at = $sent_at;

        return $this;
    }

    public function getErp(): ?Erp
    {
        return $this->erp;
    }

    public function setErp(?Erp $erp): static
    {
        $this->erp = $erp;

        return $this;
    }

    public function getUrbanisme(): ?Urbanisme
    {
        return $this->urbanisme;
    }

    public function setUrbanisme(?Urbanisme $urbanisme): static
    {
        $this->urbanisme = $urbanisme;

        return $this;
    }

    public function getNomDossier(): ?string
    {
        return $this->nom_dossier;
    }

    public function setNomDossier(string $nom_dossier): static
    {
        $this->nom_dossier = $nom_dossier;

        return $this;
    }

    public function getComptePrimaire(): ?string
    {
        return $this->compte_primaire;
    }

    public function setComptePrimaire(?string $compte_primaire): static
    {
        $this->compte_primaire = $compte_primaire;

        return $this;
    }

    public function getCompteSecondaire(): ?string
    {
        return $this->compte_secondaire;
    }

    public function setCompteSecondaire(?string $compte_secondaire): static
    {
        $this->compte_secondaire = $compte_secondaire;

        return $this;
    }

    public function getIdDossier(): ?int
    {
        return $this->id_dossier;
    }

    public function setIdDossier(?int $id_dossier): static
    {
        $this->id_dossier = $id_dossier;

        return $this;
    }
}
