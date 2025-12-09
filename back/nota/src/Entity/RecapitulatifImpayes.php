<?php

namespace App\Entity;

use App\Repository\RecapitulatifImpayesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: RecapitulatifImpayesRepository::class), Index(columns: ['created_at']), Index(columns: ['generated_at'])]
class RecapitulatifImpayes
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['data_pour_bon_commande', 'factures_impayees', 'factures_attente_paiements'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['data_pour_bon_commande', 'factures_impayees'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\ManyToMany(targetEntity: Facture::class, inversedBy: 'recapitulatifImpayes')]
    #[Groups(['data_pour_bon_commande'])]
    private Collection $facture;

    #[ORM\Column(nullable: true)]
    #[Groups(['data_pour_bon_commande', 'factures_impayees'])]
    private ?\DateTimeImmutable $generated_at = null;

    #[ORM\ManyToOne(inversedBy: 'recapitulatifImpayes')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['data_pour_bon_commande'])]
    private ?User $user = null;

    public function __construct()
    {
        $this->facture = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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
        }

        return $this;
    }

    public function removeFacture(Facture $facture): static
    {
        $this->facture->removeElement($facture);

        return $this;
    }

    public function getGeneratedAt(): ?\DateTimeImmutable
    {
        return $this->generated_at;
    }

    public function setGeneratedAt(?\DateTimeImmutable $generated_at): static
    {
        $this->generated_at = $generated_at;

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
}
