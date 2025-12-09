<?php

namespace App\Entity;

use App\Repository\OffreRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: OffreRepository::class), Index(columns: ['nb_credit']), Index(columns: ['prix_ht']), Index(columns: ['duree_engagement']), Index(columns: ['debut_abo']), Index(columns: ['created_at']), Index(columns: ['expired_at']), Index(columns: ['type']), Index(columns: ['offre_nationale']), Index(columns: ['etat'])]
class Offre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['all_factures','infos_etude', 'nru_prestations','prochain_prelev','offres_etude','last_facture_abonnement'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['all_factures','nru_prestations', 'data_pour_contrat','prochain_prelev','last_facture_only', 'offres_etude'])]
    private ?int $nbCredit = null;

    #[ORM\Column]
    #[Groups(['all_factures','nru_prestations','prochain_prelev','last_facture_only', 'offres_etude'])]
    private ?float $prixHT = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['all_factures','nru_prestations'])]
    private ?int $dureeEngagement = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['all_factures','nru_prestations'])]
    private ?\DateTimeImmutable $debutAbo = null;

    #[ORM\Column]
    #[Groups(['all_factures','nru_prestations','offres_etude'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column]
    #[Groups(['all_factures','nru_prestations', 'offres_etude'])]
    private ?\DateTimeImmutable $expired_at = null;

    #[ORM\ManyToOne(inversedBy: 'offres')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Etude $etude = null;

    /**
     * @var Collection<int, Facture>
     */
    #[ORM\OneToMany(targetEntity: Facture::class, mappedBy: 'offre')]
    private Collection $facture;

    #[ORM\Column(length: 10)]
    #[Groups(['all_factures','nru_prestations','offres_etude'])]
    private ?string $type = null;

    #[ORM\Column]
    #[Groups(['all_factures','nru_prestations', 'offres_etude'])]
    private ?bool $offre_nationale = null;

    #[ORM\Column(options: ['comment' => '0: annulée, 1: active'])]
    private ?int $etat = null;

    public function __construct()
    {
        $this->facture = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNbCredit(): ?int
    {
        return $this->nbCredit;
    }

    public function setNbCredit(int $nbCredit): static
    {
        $this->nbCredit = $nbCredit;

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

    public function getDureeEngagement(): ?int
    {
        return $this->dureeEngagement;
    }

    public function setDureeEngagement(?int $dureeEngagement): static
    {
        $this->dureeEngagement = $dureeEngagement;

        return $this;
    }

    public function getDebutAbo(): ?\DateTimeImmutable
    {
        return $this->debutAbo;
    }

    public function setDebutAbo(?\DateTimeImmutable $debutAbo): static
    {
        $this->debutAbo = $debutAbo;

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

    public function getExpiredAt(): ?\DateTimeImmutable
    {
        return $this->expired_at;
    }

    public function setExpiredAt(\DateTimeImmutable $expired_at): static
    {
        $this->expired_at = $expired_at;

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

    /**
     * @return Collection<int, Facture>
     */
    public function getFacture(): Collection
    {
        return $this->facture;
    }

    public function addFacture(Facture $facture): static
    {
        if (!$this->facture->contains($facture)) {
            $this->facture->add($facture);
            $facture->setOffre($this);
        }

        return $this;
    }

    public function removeFacture(Facture $facture): static
    {
        if ($this->facture->removeElement($facture)) {
            // set the owning side to null (unless already changed)
            if ($facture->getOffre() === $this) {
                $facture->setOffre(null);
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

    public function isOffreNationale(): ?bool
    {
        return $this->offre_nationale;
    }

    public function setOffreNationale(bool $offre_nationale): static
    {
        $this->offre_nationale = $offre_nationale;

        return $this;
    }

    public function getEtat(): ?int
    {
        return $this->etat;
    }

    public function setEtat(int $etat): static
    {
        $this->etat = $etat;

        return $this;
    }
}
