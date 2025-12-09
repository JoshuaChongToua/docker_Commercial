<?php

namespace App\Entity;

use App\Repository\ServiceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ServiceRepository::class), Index(columns: ['libelle']), Index(columns: ['slug'])]
class Service
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups('services_list')]
    private ?int $id = null;

    #[Groups(['conversation_by_user', 'services_list'])]
    #[ORM\Column(length: 255)]
    private ?string $libelle = null;

    #[Groups(['conversation_by_user', 'services_list'])]
    #[ORM\Column(length: 255)]
    private ?string $slug = null;

    #[ORM\OneToMany(targetEntity: Conversation::class, mappedBy: 'service', orphanRemoval: true)]
    private Collection $conversations;

    public function __construct()
    {
        $this->conversations = new ArrayCollection();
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
     * @return Collection<int, Conversation>
     */
    public function getConversations(): Collection
    {
        return $this->conversations;
    }

    public function addConversation(Conversation $conversation): static
    {
        if (!$this->conversations->contains($conversation)) {
            $this->conversations->add($conversation);
            $conversation->setService($this);
        }

        return $this;
    }

    public function removeConversation(Conversation $conversation): static
    {
        if ($this->conversations->removeElement($conversation)) {
            // set the owning side to null (unless already changed)
            if ($conversation->getService() === $this) {
                $conversation->setService(null);
            }
        }

        return $this;
    }


    public function getSlug()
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
