<?php

namespace App\Entity;

use App\Repository\PlateformeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: PlateformeRepository::class), Index(columns: ['libelle'])]
class Plateforme
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['info_prospect'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['rendez-vous_client', 'allRendezVous', 'agenda_events', 'alerte_client', 'allAlertes', 'agenda_events', 'allCommentaires', 'info_prospect'])]
    private ?string $libelle = null;

    /**
     * @var Collection<int, Alerte>
     */
    #[ORM\OneToMany(targetEntity: Alerte::class, mappedBy: 'plateforme_client')]
    private Collection $alertes;

    /**
     * @var Collection<int, Commentaire>
     */
    #[ORM\OneToMany(targetEntity: Commentaire::class, mappedBy: 'plateforme_client')]
    private Collection $commentaires;

    /**
     * @var Collection<int, RendezVous>
     */
    #[ORM\OneToMany(targetEntity: RendezVous::class, mappedBy: 'plateforme_client')]
    private Collection $rendezVouses;

    /**
     * @var Collection<int, ModificationFicheClient>
     */
    #[ORM\OneToMany(targetEntity: ModificationFicheClient::class, mappedBy: 'plateforme_client')]
    private Collection $modificationFicheClients;

    /**
     * @var Collection<int, Activite>
     */
    #[ORM\OneToMany(targetEntity: Activite::class, mappedBy: 'plateforme', orphanRemoval: true)]
    private Collection $activites;

    /**
     * @var Collection<int, Prospect>
     */
    #[ORM\OneToMany(targetEntity: Prospect::class, mappedBy: 'plateforme')]
    private Collection $prospects;

    public function __construct()
    {
        $this->alertes = new ArrayCollection();
        $this->commentaires = new ArrayCollection();
        $this->rendezVouses = new ArrayCollection();
        $this->modificationFicheClients = new ArrayCollection();
        $this->activites = new ArrayCollection();
        $this->prospects = new ArrayCollection();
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
            $alerte->setPlateformeClient($this);
        }

        return $this;
    }

    public function removeAlerte(Alerte $alerte): static
    {
        if ($this->alertes->removeElement($alerte)) {
            // set the owning side to null (unless already changed)
            if ($alerte->getPlateformeClient() === $this) {
                $alerte->setPlateformeClient(null);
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
            $commentaire->setPlateformeClient($this);
        }

        return $this;
    }

    public function removeCommentaire(Commentaire $commentaire): static
    {
        if ($this->commentaires->removeElement($commentaire)) {
            // set the owning side to null (unless already changed)
            if ($commentaire->getPlateformeClient() === $this) {
                $commentaire->setPlateformeClient(null);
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
            $rendezVouse->setPlateformeClient($this);
        }

        return $this;
    }

    public function removeRendezVouse(RendezVous $rendezVouse): static
    {
        if ($this->rendezVouses->removeElement($rendezVouse)) {
            // set the owning side to null (unless already changed)
            if ($rendezVouse->getPlateformeClient() === $this) {
                $rendezVouse->setPlateformeClient(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ModificationFicheClient>
     */
    public function getModificationFicheClients(): Collection
    {
        return $this->modificationFicheClients;
    }

    public function addModificationFicheClient(ModificationFicheClient $modificationFicheClient): static
    {
        if (!$this->modificationFicheClients->contains($modificationFicheClient)) {
            $this->modificationFicheClients->add($modificationFicheClient);
            $modificationFicheClient->setPlateformeClient($this);
        }

        return $this;
    }

    public function removeModificationFicheClient(ModificationFicheClient $modificationFicheClient): static
    {
        if ($this->modificationFicheClients->removeElement($modificationFicheClient)) {
            // set the owning side to null (unless already changed)
            if ($modificationFicheClient->getPlateformeClient() === $this) {
                $modificationFicheClient->setPlateformeClient(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Activite>
     */
    public function getActivites(): Collection
    {
        return $this->activites;
    }

    public function addActivite(Activite $activite): static
    {
        if (!$this->activites->contains($activite)) {
            $this->activites->add($activite);
            $activite->setPlateforme($this);
        }

        return $this;
    }

    public function removeActivite(Activite $activite): static
    {
        if ($this->activites->removeElement($activite)) {
            // set the owning side to null (unless already changed)
            if ($activite->getPlateforme() === $this) {
                $activite->setPlateforme(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Prospect>
     */
    public function getProspects(): Collection
    {
        return $this->prospects;
    }

    public function addProspect(Prospect $prospect): static
    {
        if (!$this->prospects->contains($prospect)) {
            $this->prospects->add($prospect);
            $prospect->setPlateforme($this);
        }

        return $this;
    }

    public function removeProspect(Prospect $prospect): static
    {
        if ($this->prospects->removeElement($prospect)) {
            // set the owning side to null (unless already changed)
            if ($prospect->getPlateforme() === $this) {
                $prospect->setPlateforme(null);
            }
        }

        return $this;
    }
}
