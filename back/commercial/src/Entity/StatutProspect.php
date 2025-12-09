<?php

namespace App\Entity;

use App\Repository\StatutProspectRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: StatutProspectRepository::class), Index(columns: ['nom'])]
class StatutProspect
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['info_prospect', 'liste_statuts', 'info_suivi_statut_prospect'])]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Groups(['info_prospect', 'liste_statuts', 'info_suivi_statut_prospect'])]
    private ?string $nom = null;

    /**
     * @var Collection<int, Prospect>
     */
    #[ORM\OneToMany(targetEntity: Prospect::class, mappedBy: 'statut')]
    private Collection $prospects;

    /**
     * @var Collection<int, SuiviStatutProspect>
     */
    #[ORM\OneToMany(targetEntity: SuiviStatutProspect::class, mappedBy: 'statut_prospect', orphanRemoval: true)]
    private Collection $suiviStatutProspects;

    public function __construct()
    {
        $this->prospects = new ArrayCollection();
        $this->suiviStatutProspects = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * @return Collection<int, Prospect>
     */
    public function getProspects(): Collection
    {
        return $this->prospects;
    }

    public function addProspect(Prospect $prospect): static
    {
        if (!$this->prospects->contains($prospect)) {
            $this->prospects->add($prospect);
            $prospect->setStatut($this);
        }

        return $this;
    }

    public function removeProspect(Prospect $prospect): static
    {
        if ($this->prospects->removeElement($prospect)) {
            // set the owning side to null (unless already changed)
            if ($prospect->getStatut() === $this) {
                $prospect->setStatut(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, SuiviStatutProspect>
     */
    public function getSuiviStatutProspects(): Collection
    {
        return $this->suiviStatutProspects;
    }

    public function addSuiviStatutProspect(SuiviStatutProspect $suiviStatutProspect): static
    {
        if (!$this->suiviStatutProspects->contains($suiviStatutProspect)) {
            $this->suiviStatutProspects->add($suiviStatutProspect);
            $suiviStatutProspect->setStatutProspect($this);
        }

        return $this;
    }

    public function removeSuiviStatutProspect(SuiviStatutProspect $suiviStatutProspect): static
    {
        if ($this->suiviStatutProspects->removeElement($suiviStatutProspect)) {
            // set the owning side to null (unless already changed)
            if ($suiviStatutProspect->getStatutProspect() === $this) {
                $suiviStatutProspect->setStatutProspect(null);
            }
        }

        return $this;
    }
}
