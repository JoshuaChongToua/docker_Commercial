<?php

namespace App\Entity;

use App\Repository\ContratUrbanismeRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: ContratUrbanismeRepository::class), Index(columns: ['etat']), Index(columns: ['iban']), Index(columns: ['bic']), Index(columns: ['titulaire_compte']), Index(columns: ['created_at']), Index(columns: ['moyen_paiement']), Index(columns: ['contrat_signe'])]
class ContratUrbanisme
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['data_pour_contrat','contrats_signes','infos_etude', 'contrat_urbanisme_info'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['data_pour_contrat','contrats_signes','infos_etude', 'contrat_urbanisme_info'])]
    private ?int $etat = null;

    #[ORM\Column(length: 34, nullable: true)]
    #[Groups(['data_pour_contrat','contrats_signes', 'contrat_urbanisme_info'])]
    private ?string $iban = null;

    #[ORM\Column(length: 11, nullable: true)]
    #[Groups(['data_pour_contrat','contrats_signes', 'contrat_urbanisme_info'])]
    private ?string $bic = null;

    #[ORM\Column(length: 123, nullable: true)]
    #[Groups(['data_pour_contrat','contrats_signes', 'contrat_urbanisme_info'])]
    private ?string $titulaire_compte = null;

    #[ORM\Column]
    #[Groups(['data_pour_contrat','contrats_signes','infos_etude', 'contrat_urbanisme_info'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\OneToOne(inversedBy: 'contratUrbanisme', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['data_pour_contrat', 'contrats_signes'])]
    private ?Etude $etude = null;

    #[ORM\ManyToOne(inversedBy: 'contratUrbanismes')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['data_pour_contrat'])]
    private ?User $user = null;

    #[ORM\Column(length: 15)]
    #[Groups(['data_pour_contrat', 'contrat_urbanisme_info'])]
    private ?string $moyen_paiement = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['contrat_urbanisme_info'])]
    private ?bool $contrat_signe = null;

    #[ORM\OneToOne(mappedBy: 'contrat_urbanisme', cascade: ['persist', 'remove'])]
    #[Groups(['contrats_signes'])]
    private ?Yousign $yousign = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getTitulaireCompte(): ?string
    {
        return $this->titulaire_compte;
    }

    public function setTitulaireCompte(string $titulaire_compte): static
    {
        $this->titulaire_compte = $titulaire_compte;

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

    public function setEtude(Etude $etude): static
    {
        $this->etude = $etude;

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

    public function getMoyenPaiement(): ?string
    {
        return $this->moyen_paiement;
    }

    public function setMoyenPaiement(string $moyen_paiement): static
    {
        $this->moyen_paiement = $moyen_paiement;

        return $this;
    }

    public function isContratSigne(): ?bool
    {
        return $this->contrat_signe;
    }

    public function setContratSigne(?bool $contrat_signe): static
    {
        $this->contrat_signe = $contrat_signe;

        return $this;
    }

    public function getYousign(): ?Yousign
    {
        return $this->yousign;
    }

    public function setYousign(?Yousign $yousign): static
    {
        // unset the owning side of the relation if necessary
        if ($yousign === null && $this->yousign !== null) {
            $this->yousign->setContratUrbanisme(null);
        }

        // set the owning side of the relation if necessary
        if ($yousign !== null && $yousign->getContratUrbanisme() !== $this) {
            $yousign->setContratUrbanisme($this);
        }

        $this->yousign = $yousign;

        return $this;
    }
}

