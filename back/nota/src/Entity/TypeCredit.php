<?php

namespace App\Entity;

use App\Repository\TypeCreditRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: TypeCreditRepository::class), Index(columns: ['libelle'])]
class TypeCredit
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['getHistoriqueCredits'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['getHistoriqueCredits'])]
    private ?string $libelle = null;

    /**
     * @var Collection<int, SuiviCredit>
     */
    #[ORM\OneToMany(targetEntity: SuiviCredit::class, mappedBy: 'type_credit')]
    private Collection $suiviCredits;

    public function __construct()
    {
        $this->suiviCredits = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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
     * @return Collection<int, SuiviCredit>
     */
    public function getSuiviCredits(): Collection
    {
        return $this->suiviCredits;
    }

    public function addSuiviCredit(SuiviCredit $suiviCredit): static
    {
        if (!$this->suiviCredits->contains($suiviCredit)) {
            $this->suiviCredits->add($suiviCredit);
            $suiviCredit->setTypeCredit($this);
        }

        return $this;
    }

    public function removeSuiviCredit(SuiviCredit $suiviCredit): static
    {
        if ($this->suiviCredits->removeElement($suiviCredit)) {
            // set the owning side to null (unless already changed)
            if ($suiviCredit->getTypeCredit() === $this) {
                $suiviCredit->setTypeCredit(null);
            }
        }

        return $this;
    }
}
