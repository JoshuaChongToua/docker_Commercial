<?php

namespace App\Entity;

use App\Repository\PackUrbaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: PackUrbaRepository::class), Index(columns: ['etat'])]
class PackUrba
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures'])]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToMany(targetEntity: Urbanisme::class, mappedBy: 'packUrba')]
    private Collection $urbanisme;

    #[ORM\OneToOne(inversedBy: 'packUrba', cascade: ['persist', 'remove'])]
    private ?Facture $facture = null;

    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures'])]
    #[ORM\Column]
    private ?int $etat = null;

    public function __construct()
    {
        $this->urbanisme = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, Urbanisme>
     */
    public function getUrbanisme(): Collection
    {
        return $this->urbanisme;
    }

    public function addUrbanisme(Urbanisme $urbanisme): static
    {
        if (!$this->urbanisme->contains($urbanisme)) {
            $this->urbanisme->add($urbanisme);
            $urbanisme->setPackUrba($this);
        }

        return $this;
    }

    public function removeUrbanisme(Urbanisme $urbanisme): static
    {
        if ($this->urbanisme->removeElement($urbanisme)) {
            // set the owning side to null (unless already changed)
            if ($urbanisme->getPackUrba() === $this) {
                $urbanisme->setPackUrba(null);
            }
        }

        return $this;
    }

    public function getFacture(): ?Facture
    {
        return $this->facture;
    }

    public function setFacture(?Facture $facture): static
    {
        $this->facture = $facture;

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
