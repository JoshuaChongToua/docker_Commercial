<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\MessageRepository;
use DateTimeImmutable;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: MessageRepository::class), Index(columns: ['created_at']), Index(columns: ['auteur'])]
class Message
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['conversation_by_user', 'all_notifications'])]
    private ?int $id = null;

    #[Groups(['conversation_by_user', 'all_notifications'])]
    #[ORM\Column(type: Types::TEXT)]
    private ?string $contenu = null;

    #[ORM\Column]
    #[Groups(['conversation_by_user', 'all_notifications'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\ManyToOne(inversedBy: 'messages')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Conversation $conversation = null;

    #[ORM\Column]
    #[Groups(['conversation_by_user', 'all_notifications'])]
    private ?bool $auteur = null;

    /**
     * @var Collection<int, PieceJointe>
     */
    #[Groups(['conversation_by_user'])]
    #[ORM\OneToMany(targetEntity: PieceJointe::class, mappedBy: 'message')]
    private Collection $piece_jointes;

    public function __construct()
    {
        $this->piece_jointes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContenu(): ?string
    {
        return $this->contenu;
    }

    public function setContenu(string $contenu): static
    {
        $this->contenu = $contenu;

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

    public function getConversation(): ?Conversation
    {
        return $this->conversation;
    }

    public function setConversation(?Conversation $conversation): static
    {
        $this->conversation = $conversation;

        return $this;
    }

    public function isAuteur(): ?bool
    {
        return $this->auteur;
    }

    public function setAuteur(bool $auteur): static
    {
        $this->auteur = $auteur;

        return $this;
    }

    /**
     * @return Collection<int, PieceJointe>
     */
    public function getPieceJointes(): Collection
    {
        return $this->piece_jointes;
    }

    public function addPieceJointe(PieceJointe $pieceJointe): static
    {
        if (!$this->piece_jointes->contains($pieceJointe)) {
            $this->piece_jointes->add($pieceJointe);
            $pieceJointe->setMessage($this);
        }

        return $this;
    }

    public function removePieceJointe(PieceJointe $pieceJointe): static
    {
        if ($this->piece_jointes->removeElement($pieceJointe)) {
            // set the owning side to null (unless already changed)
            if ($pieceJointe->getMessage() === $this) {
                $pieceJointe->setMessage(null);
            }
        }

        return $this;
    }
}
