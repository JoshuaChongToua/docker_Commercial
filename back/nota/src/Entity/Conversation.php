<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Repository\ConversationRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ConversationRepository::class), Index(columns: ['titre']), Index(columns: ['lu']), Index(columns: ['created_at']), Index(columns: ['commercial']), Index(columns: ['updated_at']), Index(columns: ['lu_by_commercial'])]
class Conversation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['conversation_by_user', 'all_notifications'])]
    private ?int $id = null;

    #[Groups(['conversation_by_user', 'all_notifications'])]
    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[Groups(['conversation_by_user', 'all_notifications'])]
    #[ORM\Column]
    private ?bool $lu = false;

    #[Groups(['conversation_by_user', 'all_notifications'])]
    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[Groups(['conversation_by_user', 'all_notifications'])]
    #[ORM\Column]
    #[ORM\JoinColumn(nullable: true)]
    private ?int $commercial = null;

    #[Groups(['conversation_by_user', 'all_notifications'])]
    #[ORM\ManyToOne(inversedBy: 'conversations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[Groups(['conversation_by_user', 'all_notifications'])]
    #[ORM\ManyToOne(inversedBy: 'conversations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Service $service = null;

    #[Groups(['conversation_by_user', 'all_notifications'])]
    #[ORM\OneToMany(targetEntity: Message::class, mappedBy: 'conversation', orphanRemoval: true)]
    private Collection $messages;

    #[Groups('conversation_by_user')]
    #[ORM\OneToMany(targetEntity: Notification::class, mappedBy: 'conversation')]
    private Collection $notifications;

    #[Groups(['conversation_by_user', 'all_notifications'])]
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updated_at = null;

    #[Groups(['conversation_by_user', 'all_notifications'])]
    #[ORM\Column]
    private ?bool $luByCommercial = null;

    public function __construct()
    {
        $this->messages = new ArrayCollection();
        $this->notifications = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function isLu(): ?bool
    {
        return $this->lu;
    }

    public function setLu(bool $lu): static
    {
        $this->lu = $lu;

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

    public function getCommercial(): ?int
    {
        return $this->commercial;
    }

    public function setCommercial(int $commercial): static
    {
        $this->commercial = $commercial;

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

    public function getService(): ?Service
    {
        return $this->service;
    }

    public function setService(?Service $service): static
    {
        $this->service = $service;

        return $this;
    }

    /**
     * @return Collection<int, Message>
     */
    public function getMessages(): Collection
    {
        return $this->messages;
    }

    public function addMessage(Message $message): static
    {
        if (!$this->messages->contains($message)) {
            $this->messages->add($message);
            $message->setConversation($this);
        }

        return $this;
    }

    public function removeMessage(Message $message): static
    {
        if ($this->messages->removeElement($message)) {
            // set the owning side to null (unless already changed)
            if ($message->getConversation() === $this) {
                $message->setConversation(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Notification>
     */
    public function getNotifications(): Collection
    {
        return $this->notifications;
    }

    public function addNotification(Notification $notification): static
    {
        if (!$this->notifications->contains($notification)) {
            $this->notifications->add($notification);
            $notification->setConversation($this);
        }

        return $this;
    }

    public function removeNotification(Notification $notification): static
    {
        if ($this->notifications->removeElement($notification)) {
            // set the owning side to null (unless already changed)
            if ($notification->getConversation() === $this) {
                $notification->setConversation(null);
            }
        }

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updated_at;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updated_at): static
    {
        $this->updated_at = $updated_at;

        return $this;
    }

    public function isLuByCommercial(): ?bool
    {
        return $this->luByCommercial;
    }

    public function setLuByCommercial(bool $luByCommercial): static
    {
        $this->luByCommercial = $luByCommercial;

        return $this;
    }
}
