<?php

namespace App\Entity;

use App\Repository\AbonnementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: AbonnementRepository::class), Index(columns: ['contrat_signe']), Index(columns: ['etat']), Index(columns: ['duree_engagement']), Index(columns: ['nb_credits']), Index(columns: ['date_prochaine_facture']), Index(columns: ['date_cloture']), Index(columns: ['created_at']), Index(columns: ['sepa']), Index(columns: ['date_debut']), Index(columns: ['prix_ht'])]
class Abonnement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['infos_etude','all_abonnements', 'all_factures', 'data_pour_contrat', 'contrats_signes','prochain_prelev', 'abo_actif','export_factures', 'commercial_fiche_client', 'recherche_factures'])]

    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['infos_etude','all_abonnements', 'all_factures', 'data_pour_contrat','prochain_prelev', 'abo_actif'])]
    private ?bool $contrat_signe = null;

    #[ORM\Column(options: ['comment' => '0: crée, 1: généré et envoyé au client , 2: annulé, 3: terminé, 4:supprimé par un admin '])]
    #[Groups(['infos_etude','all_abonnements', 'all_factures', 'data_pour_contrat', 'contrats_signes','prochain_prelev', 'commercial_fiche_client', 'abo_actif'])]
    private ?int $etat = null; // 0 = payé, 1 = contrat_générée 2 = signé 3 = términé

    #[ORM\Column]
    #[Groups(['infos_etude','all_abonnements', 'all_factures', 'data_pour_contrat','prochain_prelev', 'commercial_fiche_client', 'abo_actif'])]
    private ?int $duree_engagement = null;

    #[ORM\Column]
    #[Groups(['infos_etude','all_abonnements', 'all_factures', 'data_pour_contrat','prochain_prelev', 'commercial_fiche_client', 'abo_actif'])]
    private ?int $nb_credits = null;

    #[ORM\Column]
    #[Groups(['all_factures','prochain_prelev', 'abo_actif'])]
    private ?\DateTimeImmutable $date_prochaine_facture = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['infos_etude','all_abonnements', 'all_factures', 'data_pour_contrat','prochain_prelev', 'commercial_fiche_client', 'abo_actif', 'recherche_avancee_etude'])]
    private ?\DateTimeImmutable $date_cloture = null;

    #[ORM\Column]
    #[Groups(['infos_etude','all_abonnements', 'all_factures', 'data_pour_contrat','prochain_prelev', 'commercial_fiche_client', 'abo_actif'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column]
    #[Groups(['data_pour_contrat', 'all_factures','prochain_prelev', 'abo_actif'])]
    private ?int $sepa = null;

    #[ORM\OneToMany(targetEntity: Facture::class, mappedBy: 'abonnement')]
    #[Groups(['data_pour_contrat','all_abonnements'])]
    private Collection $factures;

    #[ORM\OneToMany(targetEntity: Avenant::class, mappedBy: 'abonnement', orphanRemoval: true)]
    #[Groups(['all_factures', 'commercial_fiche_client'])]
    private Collection $avenants;

    #[ORM\ManyToOne(inversedBy: 'abonnements')]
    #[Groups(['all_factures', 'data_pour_contrat','prochain_prelev', 'contrats_signes'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Etude $etude = null;

    #[ORM\Column]
    #[Groups(['data_pour_contrat', 'all_factures','commercial_fiche_client', 'abo_actif'])]
    private ?\DateTimeImmutable $date_debut = null;

    #[ORM\Column]
    #[Groups(['prochain_prelev','all_factures', 'abo_actif', 'commercial_fiche_client'])]
    private ?float $prix_ht = null;

    #[ORM\OneToOne(inversedBy: 'abonnement', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['data_pour_contrat', 'all_factures','commercial_fiche_client','prochain_prelev','abo_actif'])]
    private ?StatutPaiement $statut_paiement = null;

    #[ORM\OneToOne(mappedBy: 'abonnement', cascade: ['persist', 'remove'])]
    #[Groups(['contrats_signes'])]
    private ?Yousign $yousign = null;

    public function __construct()
    {
        $this->factures = new ArrayCollection();
        $this->avenants = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function isContratSigne(): ?bool
    {
        return $this->contrat_signe;
    }

    public function setContratSigne(bool $contrat_signe): static
    {
        $this->contrat_signe = $contrat_signe;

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

    public function getDureeEngagement(): ?int
    {
        return $this->duree_engagement;
    }

    public function setDureeEngagement(int $duree_engagement): static
    {
        $this->duree_engagement = $duree_engagement;

        return $this;
    }

    public function getNbCredits(): ?int
    {
        return $this->nb_credits;
    }

    public function setNbCredits(int $nb_credits): static
    {
        $this->nb_credits = $nb_credits;

        return $this;
    }

    public function getDateProchaineFacture(): ?\DateTimeImmutable
    {
        return $this->date_prochaine_facture;
    }

    public function setDateProchaineFacture(\DateTimeImmutable $date_prochaine_facture): static
    {
        $this->date_prochaine_facture = $date_prochaine_facture;

        return $this;
    }

    public function getDateCloture(): ?\DateTimeImmutable
    {
        return $this->date_cloture;
    }

    public function setDateCloture(?\DateTimeImmutable $date_cloture): static
    {
        $this->date_cloture = $date_cloture;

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

    public function getSepa(): ?int
    {
        return $this->sepa;
    }

    public function setSepa(int $sepa): static
    {
        $this->sepa = $sepa;

        return $this;
    }

    /**
     * @return Collection<int, Facture>
     */
    public function getFactures(): Collection
    {
        return $this->factures;
    }

    public function addFacture(Facture $facture): static
    {
        if (!$this->factures->contains($facture)) {
            $this->factures->add($facture);
            $facture->setAbonnement($this);
        }

        return $this;
    }

    public function removeFacture(Facture $facture): static
    {
        if ($this->factures->removeElement($facture)) {
            // set the owning side to null (unless already changed)
            if ($facture->getAbonnement() === $this) {
                $facture->setAbonnement(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Avenant>
     */
    public function getAvenants(): Collection
    {
        return $this->avenants;
    }

    public function addAvenant(Avenant $avenant): static
    {
        if (!$this->avenants->contains($avenant)) {
            $this->avenants->add($avenant);
            $avenant->setAbonnement($this);
        }

        return $this;
    }

    public function removeAvenant(Avenant $avenant): static
    {
        if ($this->avenants->removeElement($avenant)) {
            // set the owning side to null (unless already changed)
            if ($avenant->getAbonnement() === $this) {
                $avenant->setAbonnement(null);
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

    public function getDateDebut(): ?\DateTimeImmutable
    {
        return $this->date_debut;
    }

    public function setDateDebut(\DateTimeImmutable $date_debut): static
    {
        $this->date_debut = $date_debut;

        return $this;
    }

    public function getPrixHt(): ?float
    {
        return $this->prix_ht;
    }

    public function setPrixHt(float $prix_ht): static
    {
        $this->prix_ht = $prix_ht;

        return $this;
    }

    #[Groups(['last_facture_abonnement'])]
    public function getLastFactureAbo(): ?Facture
    {
        if ($this->factures->isEmpty()) {
            return null;
        }

        $filteredFactures = $this->factures->filter(
            fn(Facture $facture) => $facture->getType() == 'ABONNEMENT'
        )->toArray();

        //  Si aucune facture valide, retourner null
        if (empty($filteredFactures)) {
            return null;
        }


        // Trier par date décroissante (la plus récente en premier)
        usort($filteredFactures, function (Facture $a, Facture $b) {
            return $b->getCreatedAt() <=> $a->getCreatedAt(); // Tri décroissant
        });

        return $filteredFactures[0]; // Retourne la dernière facture
    }

    public function getStatutPaiement(): ?StatutPaiement
    {
        return $this->statut_paiement;
    }

    public function setStatutPaiement(?StatutPaiement $statut_paiement): static
    {
        $this->statut_paiement = $statut_paiement;

        return $this;
    }

    #[Groups(['abo_actif','data_pour_contrat','prochain_prelev'])]
    public function getLastAvenant(): ?Avenant
    {
        if ($this->avenants->isEmpty()) {
            return null;
        }
        $avenants = $this->avenants->toArray();

        // Trier par date décroissante (la plus récente en premier)
        usort($avenants, function (Avenant $a, Avenant $b) {
            return $b->getCreatedAt() <=> $a->getCreatedAt(); // Tri décroissant
        });

        return $avenants[0];
    }

    public function getYousign(): ?Yousign
    {
        return $this->yousign;
    }

    public function setYousign(?Yousign $yousign): static
    {
        // unset the owning side of the relation if necessary
        if ($yousign === null && $this->yousign !== null) {
            $this->yousign->setAbonnement(null);
        }

        // set the owning side of the relation if necessary
        if ($yousign !== null && $yousign->getAbonnement() !== $this) {
            $yousign->setAbonnement($this);
        }

        $this->yousign = $yousign;

        return $this;
    }
}
