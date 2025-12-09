<?php

namespace App\Entity;

use App\Repository\UrbanismeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: UrbanismeRepository::class), Index(columns: ['type']), Index(columns: ['etat']), Index(columns: ['cle']), Index(columns: ['created_at']), Index(columns: ['generated_at']), Index(columns: ['reference_dossier']), Index(columns: ['vendeur']), Index(columns: ['acquereur']), Index(columns: ['adresse']), Index(columns: ['cp']), Index(columns: ['ville'])]
class Urbanisme
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'all_notifications', 'all_factures', 'data_pour_attestation_tacite', 'passerelle'])]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'last_10_factures_urba', 'data_pour_attestation_tacite', 'all_factures', 'passerelle'])]
    #[ORM\Column]
    private ?int $type = null;

    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'data_pour_attestation_tacite', 'passerelle'])]
    #[ORM\Column]
    private ?int $etat = null;

    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'data_pour_attestation_tacite', 'passerelle'])]
    #[ORM\Column(length: 123)]
    private ?string $cle = null;

    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures', 'data_pour_attestation_tacite', 'passerelle'])]
    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'passerelle', 'data_pour_attestation_tacite'])]
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $generated_at = null;

    #[ORM\ManyToOne(inversedBy: 'urbanismes')]
    #[Groups(['last_10_urbanisme', 'all_factures', 'data_pour_attestation_tacite', 'all_urbanisme', 'passerelle'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[Groups(['all_urbanisme', 'urba', 'passerelle'])]
    #[ORM\ManyToOne(inversedBy: 'urbanismes')]
    private ?Facture $facture = null;

    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures', 'passerelle'])]
    #[ORM\ManyToOne(inversedBy: 'urbanisme')]
    private ?PackUrba $packUrba = null;

    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures'])]
    #[ORM\OneToOne(mappedBy: 'urbanisme', cascade: ['persist', 'remove'])]
    private ?CommandeGenapi $commandeGenapi = null;

    #[ORM\OneToMany(targetEntity: Notification::class, mappedBy: 'urbanisme', orphanRemoval: true)]
    private Collection $notifications;

    #[ORM\Column(length: 123, nullable: true)]
    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures', 'data_pour_attestation_tacite', 'passerelle', 'infos_etude'])]
    private ?string $reference_dossier = null;

    #[ORM\Column(length: 123)]
    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures', 'passerelle'])]
    private ?string $vendeur = null;

    #[ORM\Column(length: 123, nullable: true)]
    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures', 'passerelle'])]
    private ?string $acquereur = null;

    #[ORM\Column(length: 255)]
    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures', 'data_pour_attestation_tacite', 'infos_etude'])]
    private ?string $adresse = null;

    #[ORM\Column(length: 123)]
    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures', 'data_pour_attestation_tacite', 'infos_etude'])]
    private ?string $cp = null;

    #[ORM\Column(length: 123)]
    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures', 'data_pour_attestation_tacite', 'infos_etude'])]
    private ?string $ville = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $commentaire = null;

    #[ORM\ManyToOne(inversedBy: 'urbanismes')]
    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'data_pour_attestation_tacite', 'passerelle'])]
    private ?Etude $etude = null;

    #[ORM\OneToOne(mappedBy: 'urbanisme', cascade: ['persist', 'remove'])]
    #[Groups(['last_10_urbanisme', 'all_urbanisme', 'urba', 'all_factures', 'data_pour_attestation_tacite'])]
    private ?Passerelle $passerelle = null;

    public function __construct()
    {
        $this->notifications = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getType(): ?int
    {
        return $this->type;
    }

    public function setType(int $type): static
    {
        $this->type = $type;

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

    public function getCle(): ?string
    {
        return $this->cle;
    }

    public function setCle(string $cle): static
    {
        $this->cle = $cle;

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

    public function getGeneratedAt(): ?\DateTimeImmutable
    {
        return $this->generated_at;
    }

    public function setGeneratedAt(?\DateTimeImmutable $generated_at): static
    {
        $this->generated_at = $generated_at;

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

    public function getFacture(): ?Facture
    {
        return $this->facture;
    }

    public function setFacture(?Facture $facture): static
    {
        $this->facture = $facture;

        return $this;
    }

    public function getPackUrba(): ?PackUrba
    {
        return $this->packUrba;
    }

    public function setPackUrba(?PackUrba $packUrba): static
    {
        $this->packUrba = $packUrba;

        return $this;
    }

    public function getCommandeGenapi(): ?CommandeGenapi
    {
        return $this->commandeGenapi;
    }

    public function setCommandeGenapi(?CommandeGenapi $commandeGenapi): static
    {
        // unset the owning side of the relation if necessary
        if ($commandeGenapi === null && $this->commandeGenapi !== null) {
            $this->commandeGenapi->setUrbanisme(null);
        }

        // set the owning side of the relation if necessary
        if ($commandeGenapi !== null && $commandeGenapi->getUrbanisme() !== $this) {
            $commandeGenapi->setUrbanisme($this);
        }

        $this->commandeGenapi = $commandeGenapi;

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
            $notification->setUrbanisme($this);
        }

        return $this;
    }

    public function removeNotification(Notification $notification): static
    {
        if ($this->notifications->removeElement($notification)) {
            // set the owning side to null (unless already changed)
            if ($notification->getUrbanisme() === $this) {
                $notification->setUrbanisme(null);
            }
        }

        return $this;
    }

    public function getReferenceDossier(): ?string
    {
        return $this->reference_dossier;
    }

    public function setReferenceDossier(?string $reference_dossier): static
    {
        $this->reference_dossier = $reference_dossier;

        return $this;
    }

    public function getVendeur(): ?string
    {
        return $this->vendeur;
    }

    public function setVendeur(string $vendeur): static
    {
        $this->vendeur = $vendeur;

        return $this;
    }

    public function getAcquereur(): ?string
    {
        return $this->acquereur;
    }

    public function setAcquereur(?string $acquereur): static
    {
        $this->acquereur = $acquereur;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getCp(): ?string
    {
        return $this->cp;
    }

    public function setCp(string $cp): static
    {
        $this->cp = $cp;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(string $ville): static
    {
        $this->ville = $ville;

        return $this;
    }

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(?string $commentaire): static
    {
        $this->commentaire = $commentaire;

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

    public function getPasserelle(): ?Passerelle
    {
        return $this->passerelle;
    }

    public function setPasserelle(?Passerelle $passerelle): static
    {
        // unset the owning side of the relation if necessary
        if ($passerelle === null && $this->passerelle !== null) {
            $this->passerelle->setUrbanisme(null);
        }

        // set the owning side of the relation if necessary
        if ($passerelle !== null && $passerelle->getUrbanisme() !== $this) {
            $passerelle->setUrbanisme($this);
        }

        $this->passerelle = $passerelle;

        return $this;
    }
}
