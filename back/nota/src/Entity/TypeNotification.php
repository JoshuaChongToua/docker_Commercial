<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use App\Repository\TypeNotificationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: TypeNotificationRepository::class), Index(columns: ['libelle']), Index(columns: ['slug'])]
class TypeNotification
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['all_notifications','type_notif','notif_user'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['all_notifications', 'type_notif'])]
    private ?string $libelle = null;

    #[ORM\OneToMany(targetEntity: PreferenceNotification::class, mappedBy: 'type_notification', orphanRemoval: true)]
    #[Groups(['all_notifications'])]
    private Collection $preferenceNotifications;

    #[ORM\OneToMany(targetEntity: Notification::class, mappedBy: 'type_notification', orphanRemoval: true)]
    private Collection $notifications;

    #[ORM\Column(length: 255)]
    #[Groups(['all_notifications','type_notif','notif_user'])]
    private ?string $slug = null;

    public function __construct()
    {
        $this->preferenceNotifications = new ArrayCollection();
        $this->notifications = new ArrayCollection();
    }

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

    /**
     * @return Collection<int, PreferenceNotification>
     */
    public function getPreferenceNotifications(): Collection
    {
        return $this->preferenceNotifications;
    }

    public function addPreferenceNotification(PreferenceNotification $preferenceNotification): static
    {
        if (!$this->preferenceNotifications->contains($preferenceNotification)) {
            $this->preferenceNotifications->add($preferenceNotification);
            $preferenceNotification->setTypeNotification($this);
        }

        return $this;
    }

    public function removePreferenceNotification(PreferenceNotification $preferenceNotification): static
    {
        if ($this->preferenceNotifications->removeElement($preferenceNotification)) {
            // set the owning side to null (unless already changed)
            if ($preferenceNotification->getTypeNotification() === $this) {
                $preferenceNotification->setTypeNotification(null);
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
            $notification->setTypeNotification($this);
        }

        return $this;
    }

    public function removeNotification(Notification $notification): static
    {
        if ($this->notifications->removeElement($notification)) {
            // set the owning side to null (unless already changed)
            if ($notification->getTypeNotification() === $this) {
                $notification->setTypeNotification(null);
            }
        }

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug($slug)
    {
        $this->slug = strtolower($slug);

        // Remplacer les caractères accentués par leurs équivalents non accentués
        $this->slug = iconv('UTF-8', 'ASCII//TRANSLIT', $this->slug);

        // Remplacer tout ce qui n'est pas une lettre, un chiffre ou un espace par un tiret
        $this->slug = preg_replace('/[^a-z0-9\s-]/', '', $this->slug);

        // Remplacer les espaces et les tirets multiples par un seul tiret
        $this->slug = preg_replace('/[\s-]+/', '_', $this->slug);

        // Supprimer les tirets de début et de fin
        $this->slug = trim($this->slug, '-');

        return $this;
    }
}
