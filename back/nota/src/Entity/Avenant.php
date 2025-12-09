<?php

namespace App\Entity;

use App\Repository\AvenantRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: AvenantRepository::class), Index(columns: ['iban']), Index(columns: ['bic']), Index(columns: ['created_at']), Index(columns: ['moyen_paiement'])]
class Avenant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['abo_actif','data_pour_contrat','prochain_prelev','export_factures'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['abo_actif','data_pour_contrat','prochain_prelev','export_factures'])]
    private ?string $iban = null;

    #[ORM\Column(length: 255)]
    #[Groups(['abo_actif','data_pour_contrat','prochain_prelev','export_factures'])]
    private ?string $bic = null;

    #[ORM\Column]
    #[Groups(['data_pour_contrat','prochain_prelev'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\ManyToOne(inversedBy: 'avenants')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Abonnement $abonnement = null;

    #[ORM\Column(length: 255)]
    #[Groups(['abo_actif','data_pour_contrat','prochain_prelev','export_factures'])]
    private ?string $moyen_paiement = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIban(): ?string
    {
        return $this->iban;
    }

    public function setIban(string $iban): static
    {
        $this->iban = $iban;

        return $this;
    }

    public function getBic(): ?string
    {
        return $this->bic;
    }

    public function setBic(string $bic): static
    {
        $this->bic = $bic;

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

    public function getAbonnement(): ?Abonnement
    {
        return $this->abonnement;
    }

    public function setAbonnement(?Abonnement $abonnement): static
    {
        $this->abonnement = $abonnement;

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
}
