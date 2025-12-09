<?php

namespace App\Entity;

use App\Repository\ErpRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ErpRepository::class), Index(columns: ['type']), Index(columns: ['etat']), Index(columns: ['cle']), Index(columns: ['reference_dossier']), Index(columns: ['nom']), Index(columns: ['beneficiaire']), Index(columns: ['adresse']), Index(columns: ['cp']), Index(columns: ['ville']), Index(columns: ['code_insee']), Index(columns: ['date_renouvellement']), Index(columns: ['date_renouvellement_gratuit']), Index(columns: ['date_maj_prefectorale']), Index(columns: ['created_at']), Index(columns: ['generated_at']), Index(columns: ['generation_justificatif'])]

class

Erp
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['last_10_erp', 'all_erp', 'erp', 'all_notifications', 'users_erp', 'data_for_justificatifs_erp', 'passerelle'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['last_10_erp', 'all_erp', 'erp', 'users_erp', 'data_for_justificatifs_erp', 'passerelle'])]
    private ?int $type = null;

    #[ORM\Column]
    #[Groups(['last_10_erp', 'all_erp', 'erp', 'passerelle'])]
    private ?int $etat = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp', 'data_for_justificatifs_erp', 'passerelle'])]
    #[ORM\Column(length: 123)]
    private ?string $cle = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp', 'all_notifications', 'users_erp', 'data_for_justificatifs_erp', 'passerelle'])]
    #[ORM\Column(length: 123, nullable: true)]
    private ?string $reference_dossier = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp', 'data_for_justificatifs_erp', 'passerelle', 'users_erp'])]
    #[ORM\Column(length: 123)]
    private ?string $nom = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp', 'all_notifications', 'data_for_justificatifs_erp', 'passerelle', 'users_erp'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $beneficiaire = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp', 'users_erp', 'data_for_justificatifs_erp'])]
    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp', 'users_erp', 'data_for_justificatifs_erp'])]
    #[ORM\Column(length: 123)]
    private ?string $cp = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp', 'users_erp', 'data_for_justificatifs_erp'])]
    #[ORM\Column(length: 123)]
    private ?string $ville = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp'])]
    #[ORM\Column(length: 123)]
    private ?string $code_insee = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $commentaire = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp', 'passerelle'])]
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $date_renouvellement = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp', 'passerelle'])]
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $date_renouvellement_gratuit = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp', 'passerelle'])]
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $date_maj_prefectorale = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp', 'users_erp', 'data_for_justificatifs_erp', 'passerelle'])]
    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp', 'passerelle'])]
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $generated_at = null;

    #[ORM\ManyToOne(inversedBy: 'erps')]
    #[Groups(['last_10_erp', 'all_erp', 'data_for_justificatifs_erp', 'passerelle'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[Groups(['last_10_erp', 'all_erp', 'erp', 'data_for_justificatifs_erp'])]
    #[ORM\OneToOne(mappedBy: 'erp', cascade: ['persist', 'remove'])]
    private ?CommandeGenapi $commandeGenapi = null;

    #[ORM\OneToMany(targetEntity: Notification::class, mappedBy: 'erp', orphanRemoval: true)]
    private Collection $notifications;

    #[Groups(['last_10_erp', 'all_erp', 'erp', 'data_for_justificatifs_erp', 'passerelle'])]
    #[ORM\ManyToOne(inversedBy: 'erp')]
    private ?Etude $etude = null;

    /**
     * @var Collection<int, SuiviCredit>
     */
    #[Groups(['users_erp'])]
    #[ORM\OneToMany(targetEntity: SuiviCredit::class, mappedBy: 'erp')]
    private Collection $suiviCredits;

    #[ORM\Column(options: ['comment' => '0: crée, 1: en cours , 2: généré'], nullable: true)]
    #[Groups(['data_for_justificatifs_erp', 'passerelle'])]
    private ?int $generation_justificatif = null;

    #[ORM\OneToOne(mappedBy: 'erp', cascade: ['persist', 'remove'])]
    private ?Passerelle $passerelle = null;
   
    #[ORM\Column(nullable: true)]
    #[Groups(['last_10_erp', 'all_erp', 'erp'])]
    private ?bool $masque = null;


    public function __construct()
    {
        $this->notifications = new ArrayCollection();
        $this->suiviCredits = new ArrayCollection();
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

    public function getReferenceDossier(): ?string
    {
        return $this->reference_dossier;
    }

    public function setReferenceDossier(?string $reference_dossier): static
    {
        $this->reference_dossier = $reference_dossier;

        return $this;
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

    public function getBeneficiaire(): ?string
    {
        return $this->beneficiaire;
    }

    public function setBeneficiaire(?string $beneficiaire): static
    {
        $this->beneficiaire = $beneficiaire;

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

    public function getCodeInsee(): ?string
    {
        return $this->code_insee;
    }

    public function setCodeInsee(string $code_insee): static
    {
        $this->code_insee = $code_insee;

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

    public function getDateRenouvellement(): ?\DateTimeImmutable
    {
        return $this->date_renouvellement;
    }

    public function setDateRenouvellement(\DateTimeImmutable $date_renouvellement): static
    {
        $this->date_renouvellement = $date_renouvellement;

        return $this;
    }

    public function getDateRenouvellementGratuit(): ?\DateTimeImmutable
    {
        return $this->date_renouvellement_gratuit;
    }

    public function setDateRenouvellementGratuit(\DateTimeImmutable $date_renouvellement_gratuit): static
    {
        $this->date_renouvellement_gratuit = $date_renouvellement_gratuit;

        return $this;
    }

    public function getDateMajPrefectorale(): ?\DateTimeImmutable
    {
        return $this->date_maj_prefectorale;
    }

    public function setDateMajPrefectorale(\DateTimeImmutable $date_maj_prefectorale): static
    {
        $this->date_maj_prefectorale = $date_maj_prefectorale;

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

    public function getCommandeGenapi(): ?CommandeGenapi
    {
        return $this->commandeGenapi;
    }

    public function setCommandeGenapi(?CommandeGenapi $commandeGenapi): static
    {
        // unset the owning side of the relation if necessary
        if ($commandeGenapi === null && $this->commandeGenapi !== null) {
            $this->commandeGenapi->setErp(null);
        }

        // set the owning side of the relation if necessary
        if ($commandeGenapi !== null && $commandeGenapi->getErp() !== $this) {
            $commandeGenapi->setErp($this);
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
            $notification->setErp($this);
        }

        return $this;
    }

    public function removeNotification(Notification $notification): static
    {
        if ($this->notifications->removeElement($notification)) {
            // set the owning side to null (unless already changed)
            if ($notification->getErp() === $this) {
                $notification->setErp(null);
            }
        }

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

    /**
     * @return Collection<int, SuiviCredit>
     */
    public function getSuiviCredits(): Collection
    {
        return $this->suiviCredits;
    }

    public function addSuiviCredit(SuiviCredit $suiviCredit): static
    {
        if (!$this->suiviCredits->contains($suiviCredit)) {
            $this->suiviCredits->add($suiviCredit);
            $suiviCredit->setErp($this);
        }

        return $this;
    }

    public function removeSuiviCredit(SuiviCredit $suiviCredit): static
    {
        if ($this->suiviCredits->removeElement($suiviCredit)) {
            // set the owning side to null (unless already changed)
            if ($suiviCredit->getErp() === $this) {
                $suiviCredit->setErp(null);
            }
        }

        return $this;
    }

    public function getGenerationJustificatif(): ?int
    {
        return $this->generation_justificatif;
    }

    public function setGenerationJustificatif(int $generation_justificatif): static
    {
        $this->generation_justificatif = $generation_justificatif;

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
            $this->passerelle->setErp(null);
        }

        // set the owning side of the relation if necessary
        if ($passerelle !== null && $passerelle->getErp() !== $this) {
            $passerelle->setErp($this);
        }

        $this->passerelle = $passerelle;

        return $this;
    }

    public function isMasque(): ?bool
    {
        return $this->masque;
    }

    public function setMasque(?bool $masque): static
    {
        $this->masque = $masque;

        return $this;
    }

}
