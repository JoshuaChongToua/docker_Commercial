<?php

namespace App\Entity;

use App\Entity\Prestation;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping\Index;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\PiecesUrbanismeRepository;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: PiecesUrbanismeRepository::class), Index(columns: ['libelle']), Index(columns: ['acronyme']), Index(columns: ['slug']), Index(columns: ['puht'])]
class PiecesUrbanisme
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['info_pieces_urbanisme'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['info_pieces_urbanisme'])]
    private ?string $libelle = null;

    #[ORM\Column(length: 255)]
    #[Groups(['info_pieces_urbanisme'])]
    private ?string $acronyme = null;

    #[ORM\Column(length: 255)]
    #[Groups(['info_pieces_urbanisme'])]
    private ?string $slug = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Groups(['info_pieces_urbanisme'])]
    private ?string $PUHT = null;

    #[ORM\OneToOne(inversedBy: 'piecesUrbanisme', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['info_pieces_urbanisme'])]
    private ?Prestation $prestation = null;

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

    public function getAcronyme(): ?string
    {
        return $this->acronyme;
    }

    public function setAcronyme(string $acronyme): static
    {
        $this->acronyme = $acronyme;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }

    public function getPUHT(): ?string
    {
        return $this->PUHT;
    }

    public function setPUHT(string $PUHT): static
    {
        $this->PUHT = $PUHT;

        return $this;
    }

    public function getPrestation(): ?Prestation
    {
        return $this->prestation;
    }

    public function setPrestation(Prestation $prestation): static
    {
        $this->prestation = $prestation;

        return $this;
    }
}
