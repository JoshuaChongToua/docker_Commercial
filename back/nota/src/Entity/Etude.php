<?php

namespace App\Entity;

use App\Repository\EtudeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: EtudeRepository::class), Index(columns: ['societe']), Index(columns: ['siren']), Index(columns: ['siret']), Index(columns: ['telephone']), Index(columns: ['adresse']), Index(columns: ['ville']), Index(columns: ['cp']), Index(columns: ['crpcen']), Index(columns: ['facturation_differente']), Index(columns: ['adresse_facturation']), Index(columns: ['ville_facturation']), Index(columns: ['cp_facturation']), Index(columns: ['tenant_id']), Index(columns: ['periode_gratuite']), Index(columns: ['created_at']), Index(columns: ['periode_gratuite_erp']), Index(columns: ['date_fin_periode_gratuite_erp']), Index(columns: ['periode_gratuite_urba']), Index(columns: ['date_fin_periode_gratuite_urba']), Index(columns: ['pack_urba_gratuit_restant'])
]
class Etude
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[Groups(['info_user', 'infos_etude', 'for_alerte_accueil', 'last_10_erp', 'all_erp', 'last_10_urbanisme', 'all_urbanisme', 'erp', 'all_factures', 'all_avoirs', 'data_pour_contrat', 'contrats_signes', 'commercial_fiche_client', 'prochain_prelev', 'commercial_gestion_user_etude', 'data_pour_bon_commande', 'conversation_by_user', 'last_10_factures_erp', 'last_10_factures_urba', 'data_pour_attestation_tacite', 'data_for_justificatifs_erp', 'new_etude', 'periode_essai', 'fin_de_pack', 'echec_paiement', 'new_achats', 'export_factures', 'factures_impayees', 'recherche_factures', 'factures_attente_paiements', 'etude_id'])]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(['info_user', 'infos_etude', 'for_alerte_accueil', 'all_factures', 'all_avoirs', 'data_pour_contrat', 'commercial_fiche_client', 'data_pour_bon_commande', 'data_pour_attestation_tacite', 'data_for_justificatifs_erp', 'new_etude', 'periode_essai', 'fin_de_pack', 'echec_paiement', 'new_achats', 'commercial_rdv_alertes', 'export_factures', 'factures_impayees', 'infos_pour_outils', 'recherche_avancee', 'recherche_avancee_etude', 'factures_attente_paiements'])]
    #[ORM\Column(length: 154)]
    private ?string $societe = null;


    #[Groups(['info_user', 'infos_etude', 'data_pour_contrat', 'all_factures', 'all_avoirs', 'commercial_fiche_client', 'data_for_justificatifs_erp', 'factures_impayees', 'infos_pour_outils'])]
    #[ORM\Column(length: 123, nullable: true)]
    private ?string $siren = null;

    #[Groups(['info_user', 'infos_etude', 'data_pour_contrat'])]
    #[ORM\Column(length: 123, nullable: true)]
    private ?string $siret = null;

    //TODO voir si toujours utile car tel1 et tel2 dans entité user (et utilisés pour l'inscription)
    #[Groups(['info_user', 'infos_etude', 'data_pour_contrat', 'commercial_fiche_client', 'data_pour_bon_commande', 'new_etude', 'periode_essai', 'echec_paiement', 'commercial_rdv_alertes', 'factures_impayees', 'infos_pour_outils'])]
    #[ORM\Column(length: 123, nullable: true)]
    private ?string $telephone = null;

    #[Groups(['info_user', 'infos_etude', 'all_factures', 'all_avoirs', 'data_pour_contrat', 'commercial_fiche_client', 'data_pour_bon_commande', 'data_pour_attestation_tacite', 'data_for_justificatifs_erp', 'new_etude', 'periode_essai', 'factures_impayees', 'infos_pour_outils'])]
    #[ORM\Column(length: 123)]
    private ?string $adresse = null;

    #[Groups(['info_user', 'infos_etude', 'all_factures', 'all_avoirs', 'data_pour_contrat', 'commercial_fiche_client', 'data_pour_bon_commande', 'data_pour_attestation_tacite', 'data_for_justificatifs_erp', 'new_etude', 'periode_essai', 'factures_impayees', 'infos_pour_outils', 'recherche_avancee_etude'])]
    #[ORM\Column(length: 123)]
    private ?string $ville = null;

    #[Groups(['info_user', 'infos_etude', 'all_factures', 'all_avoirs', 'data_pour_contrat', 'commercial_fiche_client', 'data_pour_bon_commande', 'data_pour_attestation_tacite', 'data_for_justificatifs_erp', 'new_etude', 'periode_essai', 'factures_impayees', 'infos_pour_outils', 'for_alerte_accueil', 'recherche_avancee_etude'])]
    #[ORM\Column(length: 123)]
    private ?string $cp = null;

    #[Groups(['info_user', 'infos_etude', 'all_factures', 'all_avoirs', 'commercial_fiche_client', 'factures_impayees', 'recherche_avancee', 'recherche_avancee_etude'])]
    #[ORM\Column(length: 123)]
    private ?string $crpcen = null;


    #[Groups(['infos_etude', 'all_factures', 'all_avoirs', 'commercial_fiche_client', 'new_etude', 'periode_essai', 'fin_de_pack', 'echec_paiement', 'recherche_avancee_etude'])]
    #[ORM\OneToMany(targetEntity: User::class, mappedBy: 'etude', orphanRemoval: true)]
    private Collection $users;

    #[Groups(['info_user', 'infos_etude', 'all_factures', 'all_avoirs', 'data_pour_contrat', 'commercial_fiche_client', 'data_pour_bon_commande', 'factures_impayees'])]
    #[ORM\Column]
    private ?bool $facturation_differente = null;

    #[Groups(['info_user', 'infos_etude', 'all_factures', 'all_avoirs', 'data_pour_contrat', 'commercial_fiche_client', 'data_pour_bon_commande', 'factures_impayees'])]
    #[ORM\Column(length: 123, nullable: true)]
    private ?string $adresse_facturation = null;

    #[Groups(['info_user', 'infos_etude', 'all_factures', 'all_avoirs', 'data_pour_contrat', 'commercial_fiche_client', 'data_pour_bon_commande', 'factures_impayees'])]
    #[ORM\Column(length: 123, nullable: true)]
    private ?string $ville_facturation = null;

    #[Groups(['info_user', 'infos_etude', 'all_factures', 'all_avoirs', 'data_pour_contrat', 'commercial_fiche_client', 'data_pour_bon_commande', 'factures_impayees'])]
    #[ORM\Column(length: 123, nullable: true)]
    private ?string $cp_facturation = null;

    #[Groups(['info_user', 'infos_etude'])]
    #[ORM\Column(nullable: true)]
    private ?array $horaires = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['infos_etude', 'all_factures', 'all_avoirs'])]
    private ?int $tenant_id = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $periodeGratuite = null;

    #[Groups(['info_user', 'infos_etude'])]
    #[ORM\ManyToOne(inversedBy: 'etudes')]
    #[ORM\JoinColumn(nullable: true)]
    private ?GroupeEtude $groupe_etude = null;


    #[ORM\OneToMany(targetEntity: Erp::class, mappedBy: 'etude')]
    private Collection $erps;

    #[ORM\OneToMany(targetEntity: Urbanisme::class, mappedBy: 'etude')]
    private Collection $urbanismes;

    /**
     * @var Collection<int, Facture>
     */
    #[ORM\OneToMany(targetEntity: Facture::class, mappedBy: 'etude')]
    #[Groups(['infos_etude', 'fin_de_pack', 'commercial_fiche_client'])]
    private Collection $factures;

    #[ORM\OneToOne(mappedBy: 'etude', cascade: ['persist', 'remove'])]
    #[Groups(['infos_etude', 'prochain_prelev', 'new_etude', 'periode_essai', 'fin_de_pack'])]
    private ?Credit $credit = null;

    /**
     * @var Collection<int, Abonnement>
     */
    #[ORM\OneToMany(targetEntity: Abonnement::class, mappedBy: 'etude', orphanRemoval: true)]
    #[Groups(['infos_etude', 'commercial_fiche_client'])]
    private Collection $abonnements;

    /**
     * @var Collection<int, Offre>
     */
    #[ORM\OneToMany(targetEntity: Offre::class, mappedBy: 'etude', orphanRemoval: true)]
    private Collection $offres;

    /**
     * @var Collection<int, StatutPaiement>
     */
    #[ORM\OneToMany(targetEntity: StatutPaiement::class, mappedBy: 'etude', orphanRemoval: true)]
    private Collection $statutPaiements;

    /**
     * @var Collection<int, Avoir>
     */
    #[ORM\OneToMany(targetEntity: Avoir::class, mappedBy: 'etude')]
    #[Groups('all_factures')]
    private Collection $avoirs;

    /**
     * @var Collection<int, Yousign>
     */
    #[ORM\OneToMany(targetEntity: Yousign::class, mappedBy: 'etude', orphanRemoval: true)]
    private Collection $yousigns;

    #[ORM\OneToOne(mappedBy: 'etude', cascade: ['persist', 'remove'])]
    #[Groups(['infos_etude'])]
    private ?ContratUrbanisme $contratUrbanisme = null;

    /**
     * @var Collection<int, SuiviCredit>
     */
    #[ORM\OneToMany(targetEntity: SuiviCredit::class, mappedBy: 'etude', orphanRemoval: true)]
    private Collection $suiviCredits;

    #[ORM\Column]
    #[Groups(['new_etude', 'periode_essai'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column]
    #[Groups(['info_user', 'infos_etude', 'commercial_fiche_client', 'recherche_avancee_etude'])]
    private ?bool $periode_gratuite_erp = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    #[Groups(['info_user', 'infos_etude', 'commercial_fiche_client'])]
    private ?\DateTimeInterface $date_fin_periode_gratuite_erp = null;

    #[ORM\Column()]
    #[Groups(['info_user', 'infos_etude', 'commercial_fiche_client', 'recherche_avancee_etude'])]
    private ?bool $periode_gratuite_urba = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    #[Groups(['info_user', 'infos_etude', 'commercial_fiche_client'])]
    private ?\DateTimeInterface $date_fin_periode_gratuite_urba = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['info_user', 'infos_etude'])]
    private ?int $pack_urba_gratuit_restant = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['info_user', 'infos_etude', 'commercial_fiche_client', 'commercial_rdv_alertes', 'new_etude'])]
    private ?string $informations_complementaires;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['info_user', 'infos_etude'])]
    private ?string $logo_etude = null;


    #[ORM\ManyToOne(inversedBy: 'etudes')]
    #[Groups(['commercial_fiche_client'])]
    private ?Logiciel $logiciel = null;

    #[ORM\ManyToOne(inversedBy: 'etudes')]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['info_user', 'infos_etude', 'all_factures', 'all_avoirs'])]
    private ?FormeJuridique $forme_juridique = null;

    public function getInformationsComplementaires(): ?string
    {
        return $this->informations_complementaires;
    }

    public function setInformationsComplementaires(?string $informations_complementaires): static
    {
        if (is_string($informations_complementaires) && trim($informations_complementaires) !== '') {
            $cleaned = strip_tags($informations_complementaires);
            $cleaned = preg_replace('/\s+/', ' ', $cleaned);
            $this->informations_complementaires = trim($cleaned);
        } else {
            $this->informations_complementaires = null;
        }

        return $this;
    }


    public function __construct()
    {
        $this->users = new ArrayCollection();
        $this->erps = new ArrayCollection();
        $this->urbanismes = new ArrayCollection();
        $this->factures = new ArrayCollection();
        $this->abonnements = new ArrayCollection();
        $this->offres = new ArrayCollection();
        $this->statutPaiements = new ArrayCollection();
        $this->yousigns = new ArrayCollection();
        $this->suiviCredits = new ArrayCollection();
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

    public function getSiren(): ?string
    {
        return $this->siren;
    }

    public function setSiren(string $siren): static
    {
        $this->siren = $siren;

        return $this;
    }

    public function getSiret(): ?string
    {
        return $this->siret;
    }

    public function setSiret(string $siret): static
    {
        $this->siret = $siret;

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

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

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

    public function getCp(): ?string
    {
        return $this->cp;
    }

    public function setCp(string $cp): static
    {
        $this->cp = $cp;

        return $this;
    }

    public function getCrpcen(): ?string
    {
        return $this->crpcen;
    }

    public function setCrpcen(string $crpcen): static
    {
        $this->crpcen = $crpcen;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->setEtude($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            // set the owning side to null (unless already changed)
            if ($user->getEtude() === $this) {
                $user->setEtude(null);
            }
        }

        return $this;
    }

    public function isFacturationDifferente(): ?bool
    {
        return $this->facturation_differente;
    }

    public function setFacturationDifferente(bool $facturation_differente): static
    {
        $this->facturation_differente = $facturation_differente;

        return $this;
    }

    public function getAdresseFacturation(): ?string
    {
        return $this->adresse_facturation;
    }

    public function setAdresseFacturation(?string $adresse_facturation): static
    {
        $this->adresse_facturation = $adresse_facturation;

        return $this;
    }

    public function getVilleFacturation(): ?string
    {
        return $this->ville_facturation;
    }

    public function setVilleFacturation(?string $ville_facturation): static
    {
        $this->ville_facturation = $ville_facturation;

        return $this;
    }

    public function getCpFacturation(): ?string
    {
        return $this->cp_facturation;
    }

    public function setCpFacturation(?string $cp_facturation): static
    {
        $this->cp_facturation = $cp_facturation;

        return $this;
    }

    public function getHoraires(): ?array
    {
        return $this->horaires;
    }

    public function setHoraires(?array $horaires): static
    {
        $this->horaires = $horaires;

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

    public function getPeriodeGratuite(): ?\DateTimeImmutable
    {
        return $this->periodeGratuite;
    }

    public function setPeriodeGratuite(?\DateTimeImmutable $periodeGratuite): static
    {
        $this->periodeGratuite = $periodeGratuite;

        return $this;
    }

    public function getGroupeEtude(): ?GroupeEtude
    {
        return $this->groupe_etude;
    }

    public function setGroupeEtude(?GroupeEtude $groupe_etude): static
    {
        $this->groupe_etude = $groupe_etude;

        return $this;
    }

    /**
     * @return Collection<int, Erp>
     */
    public function getErps(): Collection
    {
        return $this->erps;
    }

    public function addErp(Erp $erp): static
    {
        if (!$this->erps->contains($erp)) {
            $this->erps->add($erp);
            $erp->setEtude($this);
        }

        return $this;
    }

    public function removeErp(Erp $erp): static
    {
        if ($this->erps->removeElement($erp)) {
            // set the owning side to null (unless already changed)
            if ($erp->getEtude() === $this) {
                $erp->setEtude(null);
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
            $urbanisme->setEtude($this);
        }

        return $this;
    }

    public function removeUrbanisme(Urbanisme $urbanisme): static
    {
        if ($this->urbanismes->removeElement($urbanisme)) {
            // set the owning side to null (unless already changed)
            if ($urbanisme->getEtude() === $this) {
                $urbanisme->setEtude(null);
            }
        }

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
            $facture->setEtude($this);
        }

        return $this;
    }

    public function removeFacture(Facture $facture): static
    {
        if ($this->factures->removeElement($facture)) {
            // set the owning side to null (unless already changed)
            if ($facture->getEtude() === $this) {
                $facture->setEtude(null);
            }
        }

        return $this;
    }

    public function getCredit(): ?Credit
    {
        return $this->credit;
    }

    public function setCredit(Credit $credit): static
    {
        // set the owning side of the relation if necessary
        if ($credit->getEtude() !== $this) {
            $credit->setEtude($this);
        }

        $this->credit = $credit;

        return $this;
    }

    /**
     * @return Collection<int, Abonnement>
     */
    public function getAbonnements(): Collection
    {
        return $this->abonnements;
    }

    public function addAbonnement(Abonnement $abonnement): static
    {
        if (!$this->abonnements->contains($abonnement)) {
            $this->abonnements->add($abonnement);
            $abonnement->setEtude($this);
        }

        return $this;
    }

    public function removeAbonnement(Abonnement $abonnement): static
    {
        if ($this->abonnements->removeElement($abonnement)) {
            // set the owning side to null (unless already changed)
            if ($abonnement->getEtude() === $this) {
                $abonnement->setEtude(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Offre>
     */
    public function getOffres(): Collection
    {
        return $this->offres;
    }

    public function addOffre(Offre $offre): static
    {
        if (!$this->offres->contains($offre)) {
            $this->offres->add($offre);
            $offre->setEtude($this);
        }

        return $this;
    }

    public function removeOffre(Offre $offre): static
    {
        if ($this->offres->removeElement($offre)) {
            // set the owning side to null (unless already changed)
            if ($offre->getEtude() === $this) {
                $offre->setEtude(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Yousign>
     */
    public function getYousigns(): Collection
    {
        return $this->yousigns;
    }

    public function addYousign(Yousign $yousign): static
    {
        if (!$this->yousigns->contains($yousign)) {
            $this->yousigns->add($yousign);
            $yousign->setEtude($this);
        }

        return $this;
    }

    public function removeYousign(Yousign $yousign): static
    {
        if ($this->yousigns->removeElement($yousign)) {
            // set the owning side to null (unless already changed)
            if ($yousign->getEtude() === $this) {
                $yousign->setEtude(null);
            }
        }

        return $this;
    }

    /**
     * Get the value of statutPaiements
     */
    public function getStatutPaiements()
    {
        return $this->statutPaiements;
    }

    /**
     * Set the value of statutPaiements
     *
     * @return  self
     */
    public function setStatutPaiements($statutPaiements)
    {
        $this->statutPaiements = $statutPaiements;

        return $this;
    }

    /**
     * Get the value of avoirs
     */
    public function getAvoirs()
    {
        return $this->avoirs;
    }

    /**
     * Set the value of avoirs
     *
     * @return  self
     */
    public function setAvoirs($avoirs)
    {
        $this->avoirs = $avoirs;

        return $this;
    }

    public function getContratUrbanisme(): ?ContratUrbanisme
    {
        return $this->contratUrbanisme;
    }

    public function setContratUrbanisme(ContratUrbanisme $contratUrbanisme): static
    {
        // set the owning side of the relation if necessary
        if ($contratUrbanisme->getEtude() !== $this) {
            $contratUrbanisme->setEtude($this);
        }

        $this->contratUrbanisme = $contratUrbanisme;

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
            $suiviCredit->setEtude($this);
        }

        return $this;
    }

    public function removeSuiviCredit(SuiviCredit $suiviCredit): static
    {
        if ($this->suiviCredits->removeElement($suiviCredit)) {
            // set the owning side to null (unless already changed)
            if ($suiviCredit->getEtude() === $this) {
                $suiviCredit->setEtude(null);
            }
        }

        return $this;
    }

    public function getPeriodeGratuiteUrba(): ?bool
    {
        return $this->periode_gratuite_urba;
    }

    public function setPeriodeGratuiteUrba(?bool $periode_gratuite_urba): static
    {
        $this->periode_gratuite_urba = $periode_gratuite_urba;

        return $this;
    }

    public function getDateFinPeriodeGratuiteUrba(): ?\DateTimeInterface
    {
        return $this->date_fin_periode_gratuite_urba;
    }

    public function setDateFinPeriodeGratuiteUrba(?\DateTimeInterface $date_fin_periode_gratuite_urba): static
    {
        $this->date_fin_periode_gratuite_urba = $date_fin_periode_gratuite_urba;

        return $this;
    }

    public function getPackUrbaGratuitRestant(): ?int
    {
        return $this->pack_urba_gratuit_restant;
    }

    public function setPackUrbaGratuitRestant(?int $pack_urba_gratuit_restant): static
    {
        $this->pack_urba_gratuit_restant = $pack_urba_gratuit_restant;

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

    public function isPeriodeGratuiteErp(): ?bool
    {
        return $this->periode_gratuite_erp;
    }

    public function setPeriodeGratuiteErp(bool $periode_gratuite_erp): static
    {
        $this->periode_gratuite_erp = $periode_gratuite_erp;

        return $this;
    }

    public function getDateFinPeriodeGratuiteErp(): ?\DateTimeInterface
    {
        return $this->date_fin_periode_gratuite_erp;
    }

    public function setDateFinPeriodeGratuiteErp(?\DateTimeInterface $date_fin_periode_gratuite_erp): static
    {
        $this->date_fin_periode_gratuite_erp = $date_fin_periode_gratuite_erp;

        return $this;
    }

    /**
     * Retourne uniquement la dernière facture (tri par date décroissante).
     */
    #[Groups(['last_facture_only'])]
    public function getLastFacture(): ?Facture
    {
        if ($this->factures->isEmpty()) {
            return null;
        }

        $filteredFactures = $this->factures->filter(
            fn(Facture $facture) => $facture->getType() !== 'URBANISME'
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

    public function getLogiciel(): ?Logiciel
    {
        return $this->logiciel;
    }

    public function setLogiciel(?Logiciel $logiciel): static
    {
        $this->logiciel = $logiciel;

        return $this;
    }

    public function getLogoEtude(): ?string
    {
        return $this->logo_etude;
    }

    public function setLogoEtude(?string $logo_etude): static
    {
        $this->logo_etude = $logo_etude;

        return $this;
    }

    public function getFormeJuridique(): ?FormeJuridique
    {
        return $this->forme_juridique;
    }

    public function setFormeJuridique(?FormeJuridique $forme_juridique): static
    {
        $this->forme_juridique = $forme_juridique;

        return $this;
    }

}
