<?php

namespace App\Entity;

use App\Repository\NotificationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: NotificationRepository::class), Index(columns: ['etat']), Index(columns: ['created_at']), Index(columns: ['expired_at']), Index(columns: ['lu']), Index(columns: ['channel']), Index(columns: ['target'])]
class Notification
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['all_notifications', 'conversation_by_user'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups('all_notifications', 'testNotifications')]
    private ?int $etat = null;

    #[ORM\Column]
    #[Groups('all_notifications')]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column]
    #[Groups('all_notifications')]
    private ?\DateTimeImmutable $expired_at = null;

    #[ORM\ManyToOne(inversedBy: 'notifications')]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups('all_notifications')]
    private ?Erp $erp = null;

    #[ORM\ManyToOne(inversedBy: 'notifications')]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups('all_notifications')]
    private ?Urbanisme $urbanisme = null;

    #[ORM\ManyToOne(inversedBy: 'notifications')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups('all_notifications')]
    private ?TypeNotification $type_notification = null;

    #[ORM\Column]
    #[Groups(['all_notifications', 'conversation_by_user'])]
    private ?bool $lu = null;

    #[ORM\ManyToOne(inversedBy: 'notifications')]
    #[Groups('all_notifications')]
    private ?User $user = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups('all_notifications')]
    private ?string $contenu = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups('all_notifications')]
    private ?string $sujet = null;

    #[ORM\Column(length: 255)]
    private ?string $channel = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $target = null;

    #[ORM\ManyToOne(inversedBy: 'notifications')]
    #[Groups('all_notifications')]
    private ?Conversation $conversation = null;

    public function __construct() {}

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

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(\DateTimeImmutable $created_at): static
    {
        $this->created_at = $created_at;

        return $this;
    }

    public function getExpiredAt(): ?\DateTimeImmutable
    {
        return $this->expired_at;
    }

    public function setExpiredAt(\DateTimeImmutable $expired_at): static
    {
        $this->expired_at = $expired_at;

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

    public function getTypeNotification(): ?TypeNotification
    {
        return $this->type_notification;
    }

    public function setTypeNotification(?TypeNotification $type_notification): static
    {
        $this->type_notification = $type_notification;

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

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getContenu(): ?string
    {
        return $this->contenu;
    }

    public function setContenu(?string $contenu): static
    {
        $this->contenu = $contenu;

        return $this;
    }

    public function getSujet(): ?string
    {
        return $this->sujet;
    }

    public function setSujet(?string $sujet): static
    {
        $this->sujet = $sujet;

        return $this;
    }

    public function getChannel(): ?string
    {
        return $this->channel;
    }

    public function setChannel(string $channel): static
    {
        $this->channel = $channel;

        return $this;
    }

    public function getTarget(): ?string
    {
        return $this->target;
    }

    public function setTarget(?string $target): static
    {
        $this->target = $target;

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
}
