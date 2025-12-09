<?php

namespace App\Entity;

use App\Repository\AvoirRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: AvoirRepository::class), Index(columns: ['numero']), Index(columns: ['montant_ht']), Index(columns: ['montant_ttc']), Index(columns: ['export_sage']), Index(columns: ['created_at']), Index(columns: ['type']), Index(columns: ['montant_residuel']), Index(columns: ['etat'])]
class Avoir
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[Groups(['avoir_etude','all_urbanisme', 'urba', 'all_factures', 'all_avoirs', 'recherche_factures', 'factures_attente_paiements'])]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 123)]
    #[Groups(['avoir_etude','all_urbanisme', 'urba', 'all_factures', 'all_avoirs', 'recherche_factures'])]
    private ?string $numero = null;

    #[ORM\Column]
    #[Groups(['avoir_etude','all_urbanisme', 'urba', 'all_factures', 'all_avoirs', 'recherche_factures'])]
    private ?float $montantHT = null;

    #[ORM\Column]
    #[Groups(['avoir_etude','all_urbanisme', 'urba', 'all_factures', 'all_avoirs', 'recherche_factures'])]
    private ?float $montantTTC = null;

    #[ORM\Column]
    private ?bool $export_sage = null;

    #[ORM\Column]
    #[Groups(['avoir_etude','all_urbanisme', 'urba', 'all_factures', 'all_avoirs', 'recherche_factures'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\OneToOne(inversedBy: 'avoir', cascade: ['persist', 'remove'])]
    #[Groups(['all_avoirs'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Facture $facture = null;

    #[ORM\Column(length: 20)]
    #[Groups(['avoir_etude','all_urbanisme', 'urba', 'all_factures', 'all_avoirs'])]
    private ?string $type = null;

    #[ORM\ManyToOne(inversedBy: 'avoirs')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups('all_avoirs')]
    private ?Etude $etude = null;

    #[ORM\Column]
    #[Groups(['avoir_etude','all_urbanisme', 'urba', 'all_factures', 'all_avoirs'])]
    private ?float $montant_residuel = null;

    #[ORM\Column]
    #[Groups(['avoir_etude','all_urbanisme', 'urba', 'all_factures', 'all_avoirs', 'recherche_factures'])]
    private ?int $etat = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumero(): ?string
    {
        return $this->numero;
    }

    public function setNumero(string $numero): static
    {
        $this->numero = $numero;

        return $this;
    }

    public function getMontantHT(): ?float
    {
        return $this->montantHT;
    }

    public function setMontantHT(float $montantHT): static
    {
        $this->montantHT = $montantHT;

        return $this;
    }

    public function getMontantTTC(): ?float
    {
        return $this->montantTTC;
    }

    public function setMontantTTC(float $montantTTC): static
    {
        $this->montantTTC = $montantTTC;

        return $this;
    }

    public function isExportSage(): ?bool
    {
        return $this->export_sage;
    }

    public function setExportSage(bool $export_sage): static
    {
        $this->export_sage = $export_sage;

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

    public function getFacture(): ?Facture
    {
        return $this->facture;
    }

    public function setFacture(Facture $facture): static
    {
        $this->facture = $facture;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getEtude(): ?Etude
    {
        return $this->etude;
    }

    public function setEtude(?Etude $etude): static
    {
        $this->etude = $etude;

        return $this;
    }

    public function getMontantResiduel(): ?float
    {
        return $this->montant_residuel;
    }

    public function setMontantResiduel(float $montant_residuel): static
    {
        $this->montant_residuel = $montant_residuel;

        return $this;
    }

    public function getEtat(): ?int
    {
        return $this->etat;
    }

    public function setEtat(?int $etat): static
    {
        $this->etat = $etat;

        return $this;
    }

}
