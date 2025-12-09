<?php

namespace App\Entity;

use App\Repository\GroupeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GroupeRepository::class)]
class Groupe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToMany(targetEntity: GroupeEtude::class, mappedBy: 'groupe', orphanRemoval: true)]
    private Collection $groupeEtudes;

    public function __construct()
    {
        $this->groupeEtudes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, GroupeEtude>
     */
    public function getGroupeEtudes(): Collection
    {
        return $this->groupeEtudes;
    }

    public function addGroupeEtude(GroupeEtude $groupeEtude): static
    {
        if (!$this->groupeEtudes->contains($groupeEtude)) {
            $this->groupeEtudes->add($groupeEtude);
            $groupeEtude->setGroupe($this);
        }

        return $this;
    }

    public function removeGroupeEtude(GroupeEtude $groupeEtude): static
    {
        if ($this->groupeEtudes->removeElement($groupeEtude)) {
            // set the owning side to null (unless already changed)
            if ($groupeEtude->getGroupe() === $this) {
                $groupeEtude->setGroupe(null);
            }
        }

        return $this;
    }
}
