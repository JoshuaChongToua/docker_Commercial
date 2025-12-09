<?php

namespace App\Entity;

use App\Repository\ModificationFicheClientRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ModificationFicheClientRepository::class), Index(columns: ['modification']), Index(columns: ['avant']), Index(columns: ['apres']), Index(columns: ['date_modif']), Index(columns: ['id_client'])]
class ModificationFicheClient
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['info_log'])]
    private ?int $id = null;

    #[ORM\Column(length: 254)]
    #[Groups(['info_log'])]
    private string $modification;

    #[ORM\Column(length: 254)]
    #[Groups(['info_log'])]
    private string $avant;

    #[ORM\Column(length: 254)]
    #[Groups(['info_log'])]
    private string $apres;

    #[ORM\Column]
    #[Groups(['info_log'])]
    private \DateTimeImmutable $dateModif;

    #[ORM\ManyToOne(targetEntity: \App\Entity\User::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['info_log'])]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'modificationFicheClients')]
    #[ORM\JoinColumn(nullable: false)]
    private ?plateforme $plateforme_client = null;

    #[ORM\Column]
    private ?int $id_client = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getModification(): string
    {
        return $this->modification;
    }

    public function setModification(string $modification): static
    {
        $this->modification = $modification;
        return $this;
    }

    public function getAvant(): string
    {
        return $this->avant;
    }

    public function setAvant(string $avant): static
    {
        $this->avant = $avant;
        return $this;
    }

    public function getApres(): string
    {
        return $this->apres;
    }

    public function setApres(string $apres): static
    {
        $this->apres = $apres;
        return $this;
    }

    public function getDateModif(): \DateTimeImmutable
    {
        return $this->dateModif;
    }

    public function setDateModif(\DateTimeImmutable $dateModif): static
    {
        $this->dateModif = $dateModif;
        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(User $user): static
    {
        $this->user = $user;
        return $this;
    }

    public function getPlateformeClient(): ?plateforme
    {
        return $this->plateforme_client;
    }

    public function setPlateformeClient(?plateforme $plateforme_client): static
    {
        $this->plateforme_client = $plateforme_client;

        return $this;
    }

    public function getIdClient(): ?int
    {
        return $this->id_client;
    }

    public function setIdClient(int $id_client): static
    {
        $this->id_client = $id_client;

        return $this;
    }
}
