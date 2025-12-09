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
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: UserRepository::class), Index(columns: ['username']), Index(columns: ['password']), Index(columns: ['nom']), Index(columns: ['prenom']), Index(columns: ['compte_bloque'])]
#[ORM\Table(name: '`user`')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['info_user','infos_user_with_departement', 'allAlertes', 'allCommentaires', "allRendezVous", "liste_secteurs"])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['info_user','infos_user_with_departement', 'allAlertes', 'allCommentaires', "allRendezVous", "liste_secteurs", 'agenda_events'])]
    private ?string $username = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(length: 123)]
    #[Groups(['info_user','infos_user_with_departement', 'allAlertes', 'allCommentaires', "allRendezVous",'info_log', 'rendez-vous_client', 'allRendezVous', 'agenda_events', 'alerte_client', 'allAlertes', 'agenda_events', "liste_secteurs", "info_prospect", "info_suivi_statut_prospect", "info_historique_importation"])]
    private ?string $nom = null;

    #[ORM\Column(length: 123)]
    #[Groups(['info_user','infos_user_with_departement', 'allAlertes', 'allCommentaires', "allRendezVous",'info_log', 'rendez-vous_client', 'allRendezVous', 'agenda_events', 'alerte_client', 'allAlertes', 'agenda_events', "liste_secteurs", "info_prospect", "info_suivi_statut_prospect", "info_historique_importation"])]
    private ?string $prenom = null;

    #[ORM\Column(type: Types::JSON)]
    #[Groups(['info_user','infos_user_with_departement'])]
    private array $roles = [];

    /**
     * @var Collection<int, Alerte>
     */
    #[ORM\OneToMany(targetEntity: Alerte::class, mappedBy: 'traite_par')]
    private Collection $alertes;

    /**
     * @var Collection<int, Commentaire>
     */
    #[ORM\OneToMany(targetEntity: Commentaire::class, mappedBy: 'id_user')]
    private Collection $commentaires;

    /**
     * @var Collection<int, RendezVous>
     */
    #[ORM\OneToMany(targetEntity: RendezVous::class, mappedBy: 'id_user')]
    private Collection $rendezVous;
    

    /**
     * @var Collection<int, RendezVous>
     */
    #[ORM\OneToMany(targetEntity: RendezVous::class, mappedBy: 'attribue_a')]
    private Collection $rendez_vous_attribue_a;



    #[ORM\Column]
    #[Groups('info_user')]
    private ?bool $compte_bloque = false;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $tokenResetPassword = null;

    /**
     * @var Collection<int, Departement>
     */
    #[ORM\ManyToMany(targetEntity: Departement::class, mappedBy: 'users')]
    #[Groups(['infos_user_with_departement'])]
    private Collection $departements;

    /**
     * @var Collection<int, SuiviStatutProspect>
     */
    #[ORM\OneToMany(targetEntity: SuiviStatutProspect::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $suiviStatutProspects;

    /**
     * @var Collection<int, ImportProspect>
     */
    #[ORM\OneToMany(targetEntity: ImportProspect::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $importProspects;
    

    public function __construct()
    {
        $this->alertes = new ArrayCollection();
        $this->commentaires = new ArrayCollection();
        $this->rendezVous = new ArrayCollection();
        $this->rendez_vous_attribue_a = new ArrayCollection();
        $this->departements = new ArrayCollection();
        $this->suiviStatutProspects = new ArrayCollection();
        $this->importProspects = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserIdentifier(): string
    {
        // Retourne un identifiant unique (généralement l'email ou username)
        return $this->username; // Par exemple
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }
    
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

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

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }


    public function eraseCredentials(): void
    {
        // TODO: Implement eraseCredentials() method.
    }

    /**
     * @see UserInterface
     *
     * @return list<string>
     */
    public function getRoles(): array
    {
//        $roles[] = 'ROLE_USER';
        return $this->roles;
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
     * @return Collection<int, Alerte>
     */
    public function getAlertes(): Collection
    {
        return $this->alertes;
    }

    public function addAlerte(Alerte $alerte): static
    {
        if (!$this->alertes->contains($alerte)) {
            $this->alertes->add($alerte);
            $alerte->setTraitePar($this);
        }

        return $this;
    }

    public function removeAlerte(Alerte $alerte): static
    {
        if ($this->alertes->removeElement($alerte)) {
            // set the owning side to null (unless already changed)
            if ($alerte->getTraitePar() === $this) {
                $alerte->setTraitePar(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Commentaire>
     */
    public function getCommentaires(): Collection
    {
        return $this->commentaires;
    }

    public function addCommentaire(Commentaire $commentaire): static
    {
        if (!$this->commentaires->contains($commentaire)) {
            $this->commentaires->add($commentaire);
            $commentaire->setCreePar($this);
        }

        return $this;
    }

    public function removeCommentaire(Commentaire $commentaire): static
    {
        if ($this->commentaires->removeElement($commentaire)) {
            // set the owning side to null (unless already changed)
            if ($commentaire->getCreePar() === $this) {
                $commentaire->setCreePar(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, RendezVous>
     */
    public function getRendezVous(): Collection
    {
        return $this->rendezVous;
    }

    public function addRendezVous(RendezVous $rendezVou): static
    {
        if (!$this->rendezVous->contains($rendezVou)) {
            $this->rendezVous->add($rendezVou);
            $rendezVou->setCreePar($this);
        }

        return $this;
    }

    public function removeRendezVous(RendezVous $rendezVou): static
    {
        if ($this->rendezVous->removeElement($rendezVou)) {
            // set the owning side to null (unless already changed)
            if ($rendezVou->getCreePar() === $this) {
                $rendezVou->setCreePar(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, RendezVous>
     */
    public function getRendezVousAttribueA(): Collection
    {
        return $this->rendez_vous_attribue_a;
    }

    public function addRendezVousAttribueA(RendezVous $rendezVousAttribueA): static
    {
        if (!$this->rendez_vous_attribue_a->contains($rendezVousAttribueA)) {
            $this->rendez_vous_attribue_a->add($rendezVousAttribueA);
            $rendezVousAttribueA->setAttribueA($this);
        }

        return $this;
    }

    public function removeRendezVousAttribueA(RendezVous $rendezVousAttribueA): static
    {
        if ($this->rendez_vous_attribue_a->removeElement($rendezVousAttribueA)) {
            // set the owning side to null (unless already changed)
            if ($rendezVousAttribueA->getAttribueA() === $this) {
                $rendezVousAttribueA->setAttribueA(null);
            }
        }

        return $this;
    }

    public function isCompteBloque(): ?bool
    {
        return $this->compte_bloque;
    }

    public function setCompteBloque(bool $compte_bloque): static
    {
        $this->compte_bloque = $compte_bloque;

        return $this;
    }

    public function getTokenResetPassword(): ?string
    {
        return $this->tokenResetPassword;
    }

    public function setTokenResetPassword(?string $tokenResetPassword): static
    {
        $this->tokenResetPassword = $tokenResetPassword;

        return $this;
    }

    /**
     * @return Collection<int, Departement>
     */
    public function getDepartements(): Collection
    {
        return $this->departements;
    }

    public function addDepartement(Departement $departement): static
    {
        if (!$this->departements->contains($departement)) {
            $this->departements->add($departement);
            $departement->addUser($this);
        }

        return $this;
    }

    public function removeDepartement(Departement $departement): static
    {
        if ($this->departements->removeElement($departement)) {
            $departement->removeUser($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, SuiviStatutProspect>
     */
    public function getSuiviStatutProspects(): Collection
    {
        return $this->suiviStatutProspects;
    }

    public function addSuiviStatutProspect(SuiviStatutProspect $suiviStatutProspect): static
    {
        if (!$this->suiviStatutProspects->contains($suiviStatutProspect)) {
            $this->suiviStatutProspects->add($suiviStatutProspect);
            $suiviStatutProspect->setUser($this);
        }

        return $this;
    }

    public function removeSuiviStatutProspect(SuiviStatutProspect $suiviStatutProspect): static
    {
        if ($this->suiviStatutProspects->removeElement($suiviStatutProspect)) {
            // set the owning side to null (unless already changed)
            if ($suiviStatutProspect->getUser() === $this) {
                $suiviStatutProspect->setUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ImportProspect>
     */
    public function getImportProspects(): Collection
    {
        return $this->importProspects;
    }

    public function addImportProspect(ImportProspect $importProspect): static
    {
        if (!$this->importProspects->contains($importProspect)) {
            $this->importProspects->add($importProspect);
            $importProspect->setUser($this);
        }

        return $this;
    }

    public function removeImportProspect(ImportProspect $importProspect): static
    {
        if ($this->importProspects->removeElement($importProspect)) {
            // set the owning side to null (unless already changed)
            if ($importProspect->getUser() === $this) {
                $importProspect->setUser(null);
            }
        }

        return $this;
    }



}
