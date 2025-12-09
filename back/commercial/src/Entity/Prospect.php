<?php

namespace App\Entity;

use App\Repository\ProspectRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: ProspectRepository::class), Index(columns: ['societe']), Index(columns: ['nom_dirigeant']), Index(columns: ['prenom_dirigeant']), Index(columns: ['adresse']), Index(columns: ['cp']), Index(columns: ['ville']), Index(columns: ['siren']), Index(columns: ['telephone']), Index(columns: ['email']), Index(columns: ['created_at']), Index(columns: ['deleted_at'])]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
class Prospect
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['info_prospect', 'alerte_client', 'allAlertes', 'agenda_events', 'rendez-vous_client', 'allRendezVous', 'agenda_events', 'commentaire_client', 'allCommentaires'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['info_prospect','alerte_client', 'allAlertes', 'agenda_events', 'rendez-vous_client', 'allRendezVous', 'agenda_events','commentaire_client', 'allCommentaires'])]

    private ?string $societe = null;

    #[ORM\Column(length: 123)]
    #[Groups(['info_prospect'])]
    private ?string $nom_dirigeant = null;

    #[ORM\Column(length: 123)]
    #[Groups(['info_prospect'])]
    private ?string $prenom_dirigeant = null;

    #[ORM\Column(length: 255)]
    #[Groups(['info_prospect'])]
    private ?string $adresse = null;

    #[ORM\Column(length: 5)]
    #[Groups(['info_prospect'])]
    private ?string $cp = null;

    #[ORM\Column(length: 123)]
    #[Groups(['info_prospect'])]
    private ?string $ville = null;

    #[ORM\Column(length: 10, nullable: true)]
    #[Groups(['info_prospect'])]
    private ?string $siren = null;

    #[ORM\Column(length: 20)]
    #[Groups(['info_prospect'])]
    private ?string $telephone = null;

    #[ORM\Column(length: 123)]
    #[Groups(['info_prospect'])]
    private ?string $email = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['info_prospect'])]
    private ?string $informations_complementaires = null;

    #[ORM\Column]
    #[Groups(['info_prospect'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $deleted_at = null;

    #[ORM\ManyToOne(inversedBy: 'prospects')]
    #[Groups(['info_prospect'])]
    private ?Activite $activite = null;

    #[ORM\ManyToOne(inversedBy: 'prospects')]
    #[Groups(['info_prospect'])]
    private ?Plateforme $plateforme = null;

    #[ORM\ManyToOne(inversedBy: 'prospects')]
    #[Groups(['info_prospect'])]
    private ?StatutProspect $statut = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['info_prospect'])]
    private ?string $crpcen = null;

    /**
     * @var Collection<int, SuiviStatutProspect>
     */
    #[ORM\OneToMany(targetEntity: SuiviStatutProspect::class, mappedBy: 'prospect', orphanRemoval: true)]
    #[Groups(['info_prospect', 'info_suivi_statut_prospect'])]
    private Collection $suiviStatutProspects;

    #[ORM\Column(options: ['default' => false])]
    #[Groups(['info_prospect'])]
    private ?bool $masque = null;

    /**
     * @var Collection<int, Alerte>
     */
    #[ORM\OneToMany(targetEntity: Alerte::class, mappedBy: 'prospect')]
    private Collection $alertes;

    /**
     * @var Collection<int, RendezVous>
     */
    #[ORM\OneToMany(targetEntity: RendezVous::class, mappedBy: 'prospect')]
    private Collection $rendezVouses;

    /**
     * @var Collection<int, Commentaire>
     */
    #[ORM\OneToMany(targetEntity: Commentaire::class, mappedBy: 'prospect')]
    private Collection $commentaires;

    #[ORM\Column(nullable: true)]
    #[Groups(['info_prospect'])]
    private ?int $logiciel_id = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['info_prospect'])]
    private ?int $civilite = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['info_prospect'])]
    private ?bool $devenu_client = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['info_prospect'])]
    private ?int $forme_juridique = null;

    public function __construct()
    {
        $this->suiviStatutProspects = new ArrayCollection();
        $this->masque = false;
        $this->alertes = new ArrayCollection();
        $this->rendezVouses = new ArrayCollection();
        $this->commentaires = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSociete(): ?string
    {
        return $this->societe;
    }

    public function setSociete(string $societe): static
    {
        $this->societe = $societe;

        return $this;
    }

    public function getNomDirigeant(): ?string
    {
        return $this->nom_dirigeant;
    }

    public function setNomDirigeant(string $nom_dirigeant): static
    {
        $this->nom_dirigeant = $nom_dirigeant;

        return $this;
    }

    public function getPrenomDirigeant(): ?string
    {
        return $this->prenom_dirigeant;
    }

    public function setPrenomDirigeant(string $prenom_dirigeant): static
    {
        $this->prenom_dirigeant = $prenom_dirigeant;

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

    public function getSiren(): ?string
    {
        return $this->siren;
    }

    public function setSiren(string $siren): static
    {
        $this->siren = $siren;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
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

    public function getInformationsComplementaires(): ?string
    {
        return $this->informations_complementaires;
    }

    public function setInformationsComplementaires(?string $informations_complementaires): static
    {
        $this->informations_complementaires = $informations_complementaires;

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

    public function getDeletedAt(): ?\DateTimeImmutable
    {
        return $this->deleted_at;
    }

    public function setDeletedAt(?\DateTimeImmutable $deleted_at): static
    {
        $this->deleted_at = $deleted_at;

        return $this;
    }

    public function getActivite(): ?Activite
    {
        return $this->activite;
    }

    public function setActivite(?Activite $activite): static
    {
        $this->activite = $activite;

        return $this;
    }

    public function getPlateforme(): ?Plateforme
    {
        return $this->plateforme;
    }

    public function setPlateforme(?Plateforme $plateforme): static
    {
        $this->plateforme = $plateforme;

        return $this;
    }

    public function getStatut(): ?StatutProspect
    {
        return $this->statut;
    }

    public function setStatut(?StatutProspect $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getCrpcen(): ?string
    {
        return $this->crpcen;
    }

    public function setCrpcen(?string $crpcen): static
    {
        $this->crpcen = $crpcen;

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
            $suiviStatutProspect->setProspect($this);
        }

        return $this;
    }

    public function removeSuiviStatutProspect(SuiviStatutProspect $suiviStatutProspect): static
    {
        if ($this->suiviStatutProspects->removeElement($suiviStatutProspect)) {
            // set the owning side to null (unless already changed)
            if ($suiviStatutProspect->getProspect() === $this) {
                $suiviStatutProspect->setProspect(null);
            }
        }

        return $this;
    }

    public function isMasque(): ?bool
    {
        return $this->masque;
    }

    public function setMasque(bool $masque): static
    {
        $this->masque = $masque;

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
            $alerte->setProspect($this);
        }

        return $this;
    }

    public function removeAlerte(Alerte $alerte): static
    {
        if ($this->alertes->removeElement($alerte)) {
            // set the owning side to null (unless already changed)
            if ($alerte->getProspect() === $this) {
                $alerte->setProspect(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, RendezVous>
     */
    public function getRendezVouses(): Collection
    {
        return $this->rendezVouses;
    }

    public function addRendezVouse(RendezVous $rendezVouse): static
    {
        if (!$this->rendezVouses->contains($rendezVouse)) {
            $this->rendezVouses->add($rendezVouse);
            $rendezVouse->setProspect($this);
        }

        return $this;
    }

    public function removeRendezVouse(RendezVous $rendezVouse): static
    {
        if ($this->rendezVouses->removeElement($rendezVouse)) {
            // set the owning side to null (unless already changed)
            if ($rendezVouse->getProspect() === $this) {
                $rendezVouse->setProspect(null);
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
            $commentaire->setProspect($this);
        }

        return $this;
    }

    public function removeCommentaire(Commentaire $commentaire): static
    {
        if ($this->commentaires->removeElement($commentaire)) {
            // set the owning side to null (unless already changed)
            if ($commentaire->getProspect() === $this) {
                $commentaire->setProspect(null);
            }
        }

        return $this;
    }

    public function getLogicielId(): ?int
    {
        return $this->logiciel_id;
    }

    public function setLogicielId(?int $logiciel_id): static
    {
        $this->logiciel_id = $logiciel_id;

        return $this;
    }

    public function getCivilite(): ?int
    {
        return $this->civilite;
    }

    public function setCivilite(?int $civilite): static
    {
        $this->civilite = $civilite;

        return $this;
    }

    public function isDevenuClient(): ?bool
    {
        return $this->devenu_client;
    }

    public function setDevenuClient(?bool $devenu_client): static
    {
        $this->devenu_client = $devenu_client;

        return $this;
    }

    public function getFormeJuridique(): ?int
    {
        return $this->forme_juridique;
    }

    public function setFormeJuridique(?int $forme_juridique): static
    {
        $this->forme_juridique = $forme_juridique;

        return $this;
    }
}
