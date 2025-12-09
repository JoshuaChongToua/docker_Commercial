<?php

namespace App\Entity;

use App\Repository\GroupeEtudeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: GroupeEtudeRepository::class), Index(columns: ['date_entree']), Index(columns: ['date_sortie'])]
class GroupeEtude
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['infos_etude'])]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $date_entree = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $date_sortie = null;

    #[ORM\ManyToOne(inversedBy: 'groupeEtudes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Groupe $groupe = null;

    #[ORM\OneToMany(targetEntity: Etude::class, mappedBy: 'groupe_etude')]
    private Collection $etudes;

    #[ORM\OneToOne(mappedBy: 'groupe_etude', cascade: ['persist', 'remove'])]
    private ?Credit $credit = null;

    public function __construct()
    {
        $this->etudes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateEntree(): ?\DateTimeImmutable
    {
        return $this->date_entree;
    }

    public function setDateEntree(\DateTimeImmutable $date_entree): static
    {
        $this->date_entree = $date_entree;

        return $this;
    }

    public function getDateSortie(): ?\DateTimeImmutable
    {
        return $this->date_sortie;
    }

    public function setDateSortie(\DateTimeImmutable $date_sortie): static
    {
        $this->date_sortie = $date_sortie;

        return $this;
    }

    public function getGroupe(): ?Groupe
    {
        return $this->groupe;
    }

    public function setGroupe(?Groupe $groupe): static
    {
        $this->groupe = $groupe;

        return $this;
    }

    /**
     * @return Collection<int, Etude>
     */
    public function getEtudes(): Collection
    {
        return $this->etudes;
    }

    public function addEtude(Etude $etude): static
    {
        if (!$this->etudes->contains($etude)) {
            $this->etudes->add($etude);
            $etude->setGroupeEtude($this);
        }

        return $this;
    }

    public function removeEtude(Etude $etude): static
    {
        if ($this->etudes->removeElement($etude)) {
            // set the owning side to null (unless already changed)
            if ($etude->getGroupeEtude() === $this) {
                $etude->setGroupeEtude(null);
            }
        }

        return $this;
    }

    public function getCredit(): ?Credit
    {
        return $this->credit;
    }

    public function setCredit(?Credit $credit): static
    {
        // unset the owning side of the relation if necessary
        if ($credit === null && $this->credit !== null) {
            $this->credit->setGroupeEtude(null);
        }

        // set the owning side of the relation if necessary
        if ($credit !== null && $credit->getGroupeEtude() !== $this) {
            $credit->setGroupeEtude($this);
        }

        $this->credit = $credit;

        return $this;
    }
}
