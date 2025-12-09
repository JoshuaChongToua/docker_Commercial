<?php

namespace App\Entity;

use App\Repository\YousignRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: YousignRepository::class), Index(columns: ['type']), Index(columns: ['signature_request_id']), Index(columns: ['etat'])]
class Yousign
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['contrats_signes'])]
    private ?int $id = null;

    #[ORM\Column(length: 10)]
    #[Groups(['contrats_signes'])]
    private ?string $type = null;

    #[ORM\Column(length: 255)]
    #[Groups(['contrats_signes'])]
    private ?string $signature_request_id = null;

    #[ORM\Column]
    #[Groups(['contrats_signes'])]
    private ?int $etat = null;

    #[ORM\ManyToOne(inversedBy: 'yousigns')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Etude $etude = null;

    #[ORM\OneToOne(inversedBy: 'yousign', cascade: ['persist', 'remove'])]
    private ?Abonnement $abonnement = null;

    #[ORM\OneToOne(inversedBy: 'yousign', cascade: ['persist', 'remove'])]
    private ?ContratUrbanisme $contrat_urbanisme = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getSignatureRequestId(): ?string
    {
        return $this->signature_request_id;
    }

    public function setSignatureRequestId(string $signature_request_id): static
    {
        $this->signature_request_id = $signature_request_id;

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

    public function getEtude(): ?Etude
    {
        return $this->etude;
    }

    public function setEtude(?Etude $etude): static
    {
        $this->etude = $etude;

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

    public function getContratUrbanisme(): ?ContratUrbanisme
    {
        return $this->contrat_urbanisme;
    }

    public function setContratUrbanisme(?ContratUrbanisme $contrat_urbanisme): static
    {
        $this->contrat_urbanisme = $contrat_urbanisme;

        return $this;
    }
}
