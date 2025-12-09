<?php

namespace App\Entity;

use App\Repository\PreferenceNotificationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: PreferenceNotificationRepository::class)]
#[Groups('notif_user')]
class PreferenceNotification
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'preferenceNotifications')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'preferenceNotifications')]
    #[ORM\JoinColumn(nullable: false)]
    private ?TypeNotification $type_notification = null;

    public function __construct()
    {
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getTypeNotification(): ?TypeNotification
    {
        return $this->type_notification;
    }

    public function setTypeNotification(?TypeNotification $type_notification): static
    {
        $this->type_notification = $type_notification;

        return $this;
    }
}
