<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: UserRepository::class), Index(columns: ['password']), Index(columns: ['nom']), Index(columns: ['prenom']), Index(columns: ['email_communication']), Index(columns: ['password_passerelle']), Index(columns: ['telephone_1']), Index(columns: ['created_at'])]
#[ORM\Table(name: '`user`')]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[Groups(['info_user', 'last_10_erp', 'last_10_urbanisme',  'notif_user', 'testNotifications', 'users_etude', 'all_erp', 'infos_etude', 'data_pour_contrat', 'commercial_fiche_client', 'commercial_gestion_user_etude', 'conversation_by_user','data_pour_bon_commande','data_pour_attestation_tacite','users_erp','data_for_justificatifs_erp','all_urbanisme', 'infos_pour_outils','all_notifications', 'recherche_avancee', 'recherche_avancee_etude'])]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(['info_user', 'last_10_erp', 'last_10_urbanisme', 'recherche_avancee', 'testNotifications', 'users_etude', 'data_pour_contrat', 'all_factures','all_avoirs', 'commercial_fiche_client', 'commercial_gestion_user_etude', 'conversation_by_user','data_pour_bon_commande','data_pour_attestation_tacite','users_erp','data_for_justificatifs_erp','new_etude','periode_essai', 'infos_pour_outils'])]
    #[ORM\Column(length: 180)]
    private ?string $email = null;

    /**
     * @var list<string> The user roles
     */
    #[Groups(['info_user', 'users_etude', 'all_factures', 'recherche_avancee', 'all_avoirs', 'commercial_fiche_client', 'commercial_gestion_user_etude', 'conversation_by_user','data_pour_bon_commande','echec_paiement', 'recherche_avancee_etude'])]
    #[ORM\Column(type: 'json')]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[Groups(['info_user', 'new_etude','periode_essai', 'recherche_avancee','fin_de_pack','users_etude', 'data_pour_contrat', 'testNotifications', 'commercial_fiche_client', 'commercial_gestion_user_etude','data_pour_bon_commande','data_pour_attestation_tacite','data_for_justificatifs_erp','fin_de_pack','echec_paiement','export_factures', 'recherche_avancee_etude', 'infos_pour_outils'])]
    #[ORM\Column(length: 123)]
    private ?string $nom = null;

    #[Groups(['info_user', 'new_etude','periode_essai', 'recherche_avancee','fin_de_pack','users_etude', 'data_pour_contrat', 'commercial_fiche_client', 'commercial_gestion_user_etude', 'conversation_by_user','data_pour_bon_commande','data_pour_attestation_tacite','data_for_justificatifs_erp','fin_de_pack','echec_paiement','export_factures', 'recherche_avancee_etude', 'infos_pour_outils'])]
    #[ORM\Column(length: 123)]
    private ?string $prenom = null;

    #[Groups(['info_user', 'commercial_fiche_client', 'commercial_gestion_user_etude', 'conversation_by_user','data_pour_attestation_tacite','data_for_justificatifs_erp'])]
    #[ORM\Column]
    private ?int $civilite = null;

    #[Groups(['info_user', 'users_etude','data_pour_bon_commande','data_pour_attestation_tacite','data_for_justificatifs_erp'])]
    #[ORM\Column(length: 123, nullable: true)]
    private ?string $email_communication = null;

    #[Groups('info_user')]
    #[ORM\Column(length: 123, nullable: true)]
    private ?string $password_passerelle = null;

    #[Groups(['info_user', 'users_etude', 'data_pour_contrat', 'commercial_fiche_client', 'commercial_gestion_user_etude','data_pour_attestation_tacite'])]
    #[ORM\Column(length: 123, nullable: true)]
    private ?string $telephone_1 = null;

    #[Groups(['info_user', 'users_etude', 'data_pour_contrat', 'commercial_fiche_client', 'commercial_gestion_user_etude'])]
    #[ORM\Column(length: 123, nullable: true)]
    private ?string $telephone_2 = null;

    #[Groups(['info_user', 'commercial_fiche_client', 'commercial_gestion_user_etude'])]
    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[Groups(['info_user', 'users_etude', 'commercial_fiche_client', 'commercial_gestion_user_etude', 'all_factures', 'all_avoirs'])]
    #[ORM\OneToOne(inversedBy: 'userId', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?ParametresCompte $parametres_compte = null;

    #[Groups('info_user')]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $token_active_account = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $token_reset_password = null;

    #[ORM\OneToMany(targetEntity: Erp::class, mappedBy: 'user', orphanRemoval: true)]
    #[Groups(['users_erp'])]
    private Collection $erps;

    #[ORM\OneToMany(targetEntity: Urbanisme::class, mappedBy: 'user')]
    private Collection $urbanismes;

    #[ORM\OneToMany(targetEntity: PreferenceNotification::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $preferenceNotifications;

    #[ORM\OneToMany(targetEntity: Conversation::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $conversations;

    #[ORM\OneToMany(targetEntity: Notification::class, mappedBy: 'user')]
    private Collection $notifications;

    #[Groups(['info_user', 'conversation_by_user', 'infos_pour_outils', 'recherche_avancee', 'infos_pour_outils'])]
    #[ORM\ManyToOne(inversedBy: 'users')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Etude $etude = null;

    /**
     * @var Collection<int, StatutPaiement>
     */
    #[ORM\OneToMany(targetEntity: StatutPaiement::class, mappedBy: 'user')]
    private Collection $statutPaiements;

    /**
     * @var Collection<int, ContratUrbanisme>
     */
    #[ORM\OneToMany(targetEntity: ContratUrbanisme::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $contratUrbanismes;

    /**
     * @var Collection<int, RecapitulatifImpayes>
     */
    #[ORM\OneToMany(targetEntity: RecapitulatifImpayes::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $recapitulatifImpayes;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $password_updated_at = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['info_user'])]
    private ?int $tenant_id = null;

    public function __construct()
    {
        $this->erps = new ArrayCollection();
        $this->urbanismes = new ArrayCollection();
        $this->preferenceNotifications = new ArrayCollection();
        $this->conversations = new ArrayCollection();
        $this->notifications = new ArrayCollection();
        $this->statutPaiements = new ArrayCollection();
        $this->contratUrbanismes = new ArrayCollection();
        $this->recapitulatifImpayes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     *
     * @return list<string>
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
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

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getCivilite(): ?int
    {
        return $this->civilite;
    }

    public function setCivilite(int $civilite): static
    {
        $this->civilite = $civilite;

        return $this;
    }

    public function getEmailCommunication(): ?string
    {
        return $this->email_communication;
    }

    public function setEmailCommunication(?string $email_communication): static
    {
        $this->email_communication = $email_communication;

        return $this;
    }

    public function getPasswordPasserelle(): ?string
    {
        return $this->password_passerelle;
    }

    public function setPasswordPasserelle(?string $password_passerelle): static
    {
        $this->password_passerelle = $password_passerelle;

        return $this;
    }

    public function getTelephone1(): ?string
    {
        return $this->telephone_1;
    }

    public function setTelephone1(?string $telephone_1): static
    {
        $this->telephone_1 = $telephone_1;

        return $this;
    }

    public function getTelephone2(): ?string
    {
        return $this->telephone_2;
    }

    public function setTelephone2(?string $telephone_2): static
    {
        $this->telephone_2 = $telephone_2;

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

    public function getParametresCompte(): ?ParametresCompte
    {
        return $this->parametres_compte;
    }

    public function setParametresCompte(ParametresCompte $parametres_compte): static
    {
        $this->parametres_compte = $parametres_compte;

        return $this;
    }

    public function getTokenActiveAccount(): ?string
    {
        return $this->token_active_account;
    }

    public function setTokenActiveAccount(?string $token_active_account): static
    {
        $this->token_active_account = $token_active_account;

        return $this;
    }

    public function getTokenResetPassword(): ?string
    {
        return $this->token_reset_password;
    }

    public function setTokenResetPassword(?string $token_reset_password): static
    {
        $this->token_reset_password = $token_reset_password;

        return $this;
    }

    /**
     * @return Collection<int, Erp>
     */
    public function getErps(): Collection
    {
        return $this->erps;
    }

    public function addErp(Erp $Erp): static
    {
        if (!$this->erps->contains($Erp)) {
            $this->erps->add($Erp);
            $Erp->setUser($this);
        }

        return $this;
    }

    public function removeErp(Erp $Erp): static
    {
        if ($this->erps->removeElement($Erp)) {
            // set the owning side to null (unless already changed)
            if ($Erp->getUser() === $this) {
                $Erp->setUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Urbanisme>
     */
    public function getUrbanismes(): Collection
    {
        return $this->urbanismes;
    }

    public function addUrbanisme(Urbanisme $urbanisme): static
    {
        if (!$this->urbanismes->contains($urbanisme)) {
            $this->urbanismes->add($urbanisme);
            $urbanisme->setUser($this);
        }

        return $this;
    }

    public function removeUrbanisme(Urbanisme $urbanisme): static
    {
        if ($this->urbanismes->removeElement($urbanisme)) {
            // set the owning side to null (unless already changed)
            if ($urbanisme->getUser() === $this) {
                $urbanisme->setUser(null);
            }
        }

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
            $preferenceNotification->setUser($this);
        }

        return $this;
    }

    public function removePreferenceNotification(PreferenceNotification $preferenceNotification): static
    {
        if ($this->preferenceNotifications->removeElement($preferenceNotification)) {
            // set the owning side to null (unless already changed)
            if ($preferenceNotification->getUser() === $this) {
                $preferenceNotification->setUser(null);
            }
        }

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
            $conversation->setUser($this);
        }

        return $this;
    }

    public function removeConversation(Conversation $conversation): static
    {
        if ($this->conversations->removeElement($conversation)) {
            // set the owning side to null (unless already changed)
            if ($conversation->getUser() === $this) {
                $conversation->setUser(null);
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
            $notification->setUser($this);
        }

        return $this;
    }

    public function removeNotification(Notification $notification): static
    {
        if ($this->notifications->removeElement($notification)) {
            // set the owning side to null (unless already changed)
            if ($notification->getUser() === $this) {
                $notification->setUser(null);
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
     * @return Collection<int, StatutPaiement>
     */
    public function getStatutPaiements(): Collection
    {
        return $this->statutPaiements;
    }

    public function addStatutPaiement(StatutPaiement $statutPaiement): static
    {
        if (!$this->statutPaiements->contains($statutPaiement)) {
            $this->statutPaiements->add($statutPaiement);
            $statutPaiement->setUser($this);
        }

        return $this;
    }

    public function removeStatutPaiement(StatutPaiement $statutPaiement): static
    {
        if ($this->statutPaiements->removeElement($statutPaiement)) {
            // set the owning side to null (unless already changed)
            if ($statutPaiement->getUser() === $this) {
                $statutPaiement->setUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ContratUrbanisme>
     */
    public function getContratUrbanismes(): Collection
    {
        return $this->contratUrbanismes;
    }

    public function addContratUrbanisme(ContratUrbanisme $contratUrbanisme): static
    {
        if (!$this->contratUrbanismes->contains($contratUrbanisme)) {
            $this->contratUrbanismes->add($contratUrbanisme);
            $contratUrbanisme->setUser($this);
        }

        return $this;
    }

    public function removeContratUrbanisme(ContratUrbanisme $contratUrbanisme): static
    {
        if ($this->contratUrbanismes->removeElement($contratUrbanisme)) {
            // set the owning side to null (unless already changed)
            if ($contratUrbanisme->getUser() === $this) {
                $contratUrbanisme->setUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, RecapitulatifImpayes>
     */
    public function getRecapitulatifImpayes(): Collection
    {
        return $this->recapitulatifImpayes;
    }

    public function addRecapitulatifImpaye(RecapitulatifImpayes $recapitulatifImpaye): static
    {
        if (!$this->recapitulatifImpayes->contains($recapitulatifImpaye)) {
            $this->recapitulatifImpayes->add($recapitulatifImpaye);
            $recapitulatifImpaye->setUser($this);
        }

        return $this;
    }

    public function removeRecapitulatifImpaye(RecapitulatifImpayes $recapitulatifImpaye): static
    {
        if ($this->recapitulatifImpayes->removeElement($recapitulatifImpaye)) {
            // set the owning side to null (unless already changed)
            if ($recapitulatifImpaye->getUser() === $this) {
                $recapitulatifImpaye->setUser(null);
            }
        }

        return $this;
    }

    public function getPasswordUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->password_updated_at;
    }

    public function setPasswordUpdatedAt(?\DateTimeImmutable $password_updated_at): static
    {
        $this->password_updated_at = $password_updated_at;

        return $this;
    }

    public function getTenantId(): ?int
    {
        return $this->tenant_id;
    }

    public function setTenantId(?int $tenant_id): static
    {
        $this->tenant_id = $tenant_id;

        return $this;
    }
}
