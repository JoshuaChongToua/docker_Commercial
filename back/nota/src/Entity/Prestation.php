<?php

namespace App\Entity;

use App\Repository\PrestationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: PrestationRepository::class), Index(columns: ['nb_credits']), Index(columns: ['prix_ht']), Index(columns: ['libelle']), Index(columns: ['type'])]
class Prestation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['all_factures', 'nru_prestations','prochain_prelev','liste_pack_credits',"last_facture_abonnement", 'factures_impayees','info_pieces_urbanisme'])]
    private ?int $id = null;

    #[Groups(['all_factures', 'nru_prestations','prochain_prelev','last_facture_only','liste_pack_credits','new_achats', 'factures_impayees'])]
    #[ORM\Column(nullable: true)]
    private ?int $nb_credits = null;

    #[Groups(['all_factures', 'nru_prestations','prochain_prelev','last_facture_only','liste_pack_credits', 'factures_impayees'])]
    #[ORM\Column]
    private ?float $prixHT = null;

    #[Groups(['all_factures', 'nru_prestations', 'data_pour_contrat','liste_pack_credits', 'factures_impayees'])]
    #[ORM\Column(length: 123)]
    private ?string $libelle = null;

    /**
     * @var Collection<int, Facture>
     */
    #[ORM\OneToMany(targetEntity: Facture::class, mappedBy: 'prestation', orphanRemoval: true)]
    private Collection $factures;

    #[Groups(['new_achats', 'factures_impayees'])]
    #[ORM\Column(length: 100)]
    private ?string $type = null;

    #[ORM\OneToOne(mappedBy: 'prestation', cascade: ['persist', 'remove'])]
    private ?PiecesUrbanisme $piecesUrbanisme = null;

    public function __construct()
    {
        $this->factures = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNbCredits(): ?int
    {
        return $this->nb_credits;
    }

    public function setNbCredits(?int $nb_credits): static
    {
        $this->nb_credits = $nb_credits;

        return $this;
    }

    public function getPrixHT(): ?float
    {
        return $this->prixHT;
    }

    public function setPrixHT(float $prixHT): static
    {
        $this->prixHT = $prixHT;

        return $this;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): static
    {
        $this->libelle = $libelle;

        return $this;
    }

    /**
     * @return Collection<int, Facture>
     */
    public function getFactures(): Collection
    {
        return $this->factures;
    }

    public function addFacture(Facture $facture): static
    {
        if (!$this->factures->contains($facture)) {
            $this->factures->add($facture);
            $facture->setPrestation($this);
        }

        return $this;
    }

    public function removeFacture(Facture $facture): static
    {
        if ($this->factures->removeElement($facture)) {
            // set the owning side to null (unless already changed)
            if ($facture->getPrestation() === $this) {
                $facture->setPrestation(null);
            }
        }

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

    public function getPiecesUrbanisme(): ?PiecesUrbanisme
    {
        return $this->piecesUrbanisme;
    }

    public function setPiecesUrbanisme(PiecesUrbanisme $piecesUrbanisme): static
    {
        // set the owning side of the relation if necessary
        if ($piecesUrbanisme->getPrestation() !== $this) {
            $piecesUrbanisme->setPrestation($this);
        }

        $this->piecesUrbanisme = $piecesUrbanisme;

        return $this;
    }
}
