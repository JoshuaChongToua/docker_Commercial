<?php

namespace App\Entity;

use App\Repository\PasserelleRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: PasserelleRepository::class), Index(columns: ['logiciel']), Index(columns: ['token']), Index(columns: ['cle']), Index(columns: ['signature_id']), Index(columns: ['signature_alias']), Index(columns: ['reference_dossier']), Index(columns: ['vendeur']), Index(columns: ['acquereur'])]
class Passerelle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['passerelle', 'last_10_erp', 'all_erp', 'erp', 'last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures','data_pour_attestation_tacite'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['passerelle', 'last_10_erp', 'all_erp', 'erp', 'last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures','data_pour_attestation_tacite'])]
    private ?string $logiciel = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['passerelle', 'last_10_erp', 'all_erp', 'erp', 'last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures','data_pour_attestation_tacite'])]
    private ?string $token = null;

    #[ORM\Column(length: 255)]
    #[Groups(['passerelle', 'last_10_erp', 'all_erp', 'erp', 'last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures','data_pour_attestation_tacite'])]
    private ?string $cle = null;

    #[ORM\OneToOne(inversedBy: 'passerelle', cascade: ['persist', 'remove'])]
    private ?Erp $erp = null;

    #[ORM\OneToOne(inversedBy: 'passerelle', cascade: ['persist', 'remove'])]
    private ?Urbanisme $urbanisme = null;

    #[ORM\Column]
    #[Groups(['passerelle', 'last_10_erp', 'all_erp', 'erp', 'last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures','data_pour_attestation_tacite'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['passerelle', 'last_10_erp', 'all_erp', 'erp', 'last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures','data_pour_attestation_tacite'])]
    private ?\DateTimeImmutable $sent_at = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['passerelle', 'last_10_erp', 'all_erp', 'erp', 'last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures','data_pour_attestation_tacite'])]
    private ?string $signature_alias = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['passerelle', 'last_10_erp', 'all_erp', 'erp', 'last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures','data_pour_attestation_tacite'])]
    private ?int $signature_id = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['passerelle', 'last_10_erp', 'all_erp', 'erp', 'last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures','data_pour_attestation_tacite'])]
    private ?string $reference_dossier = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['passerelle', 'last_10_erp', 'all_erp', 'erp', 'last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures','data_pour_attestation_tacite'])]
    private ?string $vendeur = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['passerelle', 'last_10_erp', 'all_erp', 'erp', 'last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures','data_pour_attestation_tacite'])]
    private ?string $acquereur = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['passerelle', 'last_10_erp', 'all_erp', 'erp', 'last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures','data_pour_attestation_tacite'])]
    private ?\DateTimeImmutable $facture_sent_at = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLogiciel(): ?string
    {
        return $this->logiciel;
    }

    public function setLogiciel(?string $logiciel): static
    {
        $this->logiciel = $logiciel;

        return $this;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(string $token): static
    {
        $this->token = $token;

        return $this;
    }

    public function getCle(): ?string
    {
        return $this->cle;
    }

    public function setCle(string $cle): static
    {
        $this->cle = $cle;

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

    public function getUrbanisme(): ?Urbanisme
    {
        return $this->urbanisme;
    }

    public function setUrbanisme(?Urbanisme $urbanisme): static
    {
        $this->urbanisme = $urbanisme;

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

    public function getSentAt(): ?\DateTimeImmutable
    {
        return $this->sent_at;
    }

    public function setSentAt(?\DateTimeImmutable $sent_at): static
    {
        $this->sent_at = $sent_at;

        return $this;
    }

    public function getSignatureId(): ?int
    {
        return $this->signature_id;
    }

    public function setSignatureId(?int $signature_id): static
    {
        $this->signature_id = $signature_id;

        return $this;
    }

    public function getSignatureAlias(): ?string
    {
        return $this->signature_alias;
    }

    public function setSignatureAlias(?string $signature_alias): static
    {
        $this->signature_alias = $signature_alias;

        return $this;
    }

    public function getReferenceDossier(): ?string
    {
        return $this->reference_dossier;
    }

    public function setReferenceDossier(?string $reference_dossier): static
    {
        $this->reference_dossier = $reference_dossier;

        return $this;
    }

    public function getVendeur(): ?string
    {
        return $this->vendeur;
    }

    public function setVendeur(?string $vendeur): static
    {
        $this->vendeur = $vendeur;

        return $this;
    }

    public function getAcquereur(): ?string
    {
        return $this->acquereur;
    }

    public function setAcquereur(?string $acquereur): static
    {
        $this->acquereur = $acquereur;

        return $this;
    }

    public function getFactureSentAt(): ?\DateTimeImmutable
    {
        return $this->facture_sent_at;
    }

    public function setFactureSentAt(?\DateTimeImmutable $facture_sent_at): static
    {
        $this->facture_sent_at = $facture_sent_at;

        return $this;
    }

}
