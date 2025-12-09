<?php

namespace App\Entity;

use App\Repository\PieceJointeRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: PieceJointeRepository::class), Index(columns: ['nom']), Index(columns: ['fichier']), Index(columns: ['extension'])]
class PieceJointe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['conversation_by_user'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['conversation_by_user'])]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]   
    #[Groups(['conversation_by_user'])]
    private ?string $fichier = null;

    #[ORM\ManyToOne(inversedBy: 'piece_jointes')]
    private ?Message $message = null;

    #[ORM\Column(length: 5, nullable: true)]
    private ?string $extension = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getFichier(): ?string
    {
        return $this->fichier;
    }

    public function setFichier(string $fichier): static
    {
        $this->fichier = $fichier;

        return $this;
    }

    public function getMessage(): ?Message
    {
        return $this->message;
    }

    public function setMessage(?Message $message): static
    {
        $this->message = $message;

        return $this;
    }

    public function getExtension(): ?string
    {
        return $this->extension;
    }

    public function setExtension(?string $extension): static
    {
        $this->extension = $extension;

        return $this;
    }
}
