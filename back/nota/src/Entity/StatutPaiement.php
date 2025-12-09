<?php

namespace App\Entity;

use App\Repository\StatutPaiementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: StatutPaiementRepository::class), Index(columns: ['statut']), Index(columns: ['created_at']), Index(columns: ['prix_ht']), Index(columns: ['type']), Index(columns: ['moyen_paiement']), Index(columns: ['iban']), Index(columns: ['bic']), Index(columns: ['titulaire_compte'])]
class StatutPaiement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['last_10_erp', 'last_10_urbanisme', 'all_erp', 'all_urbanisme', 'infos_etude', 'data_pour_contrat', 'prochain_prelev','last_10_factures_urba','echec_paiement'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['last_10_erp', 'last_10_urbanisme', 'all_erp', 'all_urbanisme', 'data_pour_contrat','echec_paiement'])]
    private ?int $statut = null;

    #[ORM\Column]
    #[Groups(['echec_paiement'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\ManyToOne(inversedBy: 'statutPaiements')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['echec_paiement'])]
    private ?Etude $etude = null;

    #[ORM\Column]
    private ?float $prix_ht = null;

    #[ORM\Column(length: 15)]
    private ?string $type = null;

    #[ORM\Column(length: 15)]
    #[Groups(['data_pour_contrat','abo_actif','prochain_prelev'])]
    private ?string $moyen_paiement = null;

    #[ORM\Column(length: 30, nullable: true)]
    #[Assert\Iban(
        message: 'This is not a valid International Bank Account Number (IBAN).',
    )]
    #[Groups(['data_pour_contrat','abo_actif','export_factures'])]
    private ?string $iban = null;

    #[ORM\Column(length: 15, nullable: true)]
    #[Groups(['data_pour_contrat','abo_actif','export_factures'])]
    private ?string $bic = null;

    /**
     * @var Collection<int, Facture>
     */
    #[ORM\OneToMany(targetEntity: Facture::class, mappedBy: 'statut_paiement')]
    private Collection $factures;

    #[ORM\ManyToOne(inversedBy: 'statutPaiements')]
    #[Groups(['data_pour_contrat'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column(length: 123, nullable: true)]
    #[Groups(['data_pour_contrat','abo_actif'])]
    private ?string $titulaire_compte = null;

    #[ORM\OneToOne(mappedBy: 'statut_paiement', cascade: ['persist', 'remove'])]
    private ?Abonnement $abonnement = null;

    public function __construct()
    {
        $this->factures = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStatut(): ?int
    {
        return $this->statut;
    }

    public function setStatut(int $statut): static
    {
        $this->statut = $statut;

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

    public function getEtude(): ?Etude
    {
        return $this->etude;
    }

    public function setEtude(?Etude $etude): static
    {
        $this->etude = $etude;

        return $this;
    }

    public function getPrixHt(): ?float
    {
        return $this->prix_ht;
    }

    public function setPrixHt(float $prix_ht): static
    {
        $this->prix_ht = $prix_ht;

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

    public function getMoyenPaiement(): ?string
    {
        return $this->moyen_paiement;
    }

    public function setMoyenPaiement(string $moyen_paiement): static
    {
        $this->moyen_paiement = $moyen_paiement;

        return $this;
    }

    public function getIban(): ?string
    {
        return $this->iban;
    }

    public function setIban(?string $iban): static
    {
        $this->iban = $iban;

        return $this;
    }

    public function getBic(): ?string
    {
        return $this->bic;
    }

    public function setBic(?string $bic): static
    {
        $this->bic = $bic;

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
            $facture->setStatutPaiement($this);
        }

        return $this;
    }

    public function removeFacture(Facture $facture): static
    {
        if ($this->factures->removeElement($facture)) {
            // set the owning side to null (unless already changed)
            if ($facture->getStatutPaiement() === $this) {
                $facture->setStatutPaiement(null);
            }
        }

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

    public function getTitulaireCompte(): ?string
    {
        return $this->titulaire_compte;
    }

    public function setTitulaireCompte(?string $titulaire_compte): static
    {
        $this->titulaire_compte = $titulaire_compte;

        return $this;
    }

    public function getAbonnement(): ?Abonnement
    {
        return $this->abonnement;
    }

    public function setAbonnement(Abonnement $abonnement): static
    {
        // set the owning side of the relation if necessary
        if ($abonnement->getStatutPaiement() !== $this) {
            $abonnement->setStatutPaiement($this);
        }

        $this->abonnement = $abonnement;

        return $this;
    }
}
