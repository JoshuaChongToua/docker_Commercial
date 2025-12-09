<?php

namespace App\Entity;

use App\Repository\SuiviCreditRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: SuiviCreditRepository::class), Index(columns: ['nb_credit']), Index(columns: ['libelle']), Index(columns: ['created_at'])]
class SuiviCredit
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['users_erp'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['users_erp', 'getHistoriqueCredits'])]
    private ?int $nb_credit = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['getHistoriqueCredits'])]
    private ?string $libelle = null;

    #[ORM\Column]
    #[Groups(['users_erp', 'getHistoriqueCredits'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\ManyToOne(inversedBy: 'suiviCredits')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Etude $etude = null;

    #[ORM\ManyToOne(inversedBy: 'suiviCredits')]
    private ?Erp $erp = null;

    #[ORM\ManyToOne(inversedBy: 'suiviCredits')]
    #[ORM\JoinColumn(nullable: false)]
    private ?TypeCredit $type_credit = null;

    public function getId(): ?int
    {
        return $this->id;
    }
    
    public function getNbCredit(): ?int
    {
        return $this->nb_credit;
    }

    public function setNbCredit(int $nb_credit): static
    {
        $this->nb_credit = $nb_credit;

        return $this;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(?string $libelle): static
    {
        $this->libelle = $libelle;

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

    public function getErp(): ?Erp
    {
        return $this->erp;
    }

    public function setErp(?Erp $erp): static
    {
        $this->erp = $erp;

        return $this;
    }

    public function getTypeCredit(): ?TypeCredit
    {
        return $this->type_credit;
    }

    public function setTypeCredit(?TypeCredit $type_credit): static
    {
        $this->type_credit = $type_credit;

        return $this;
    }
}
