<?php

namespace App\Entity;

use App\Repository\FactureRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: FactureRepository::class), Index(columns: ['numero']), Index(columns: ['moyen_paiement']), Index(columns: ['paye']), Index(columns: ['montant_ht']), Index(columns: ['montant_ttc']), Index(columns: ['export_sage']), Index(columns: ['created_at']), Index(columns: ['type']), Index(columns: ['etat']), Index(columns: ['notification_fin_pack']), Index(columns: ['depassement']), Index(columns: ['consommation']), Index(columns: ['date_echeance'])]
class Facture
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['infos_etude', 'all_factures', 'all_avoirs', 'commercial_fiche_client', 'data_pour_contrat', 'data_pour_bon_commande', 'last_10_factures_erp', 'last_10_factures_urba', 'last_facture_only', "last_facture_abonnement", 'all_urbanisme', 'urba', 'export_factures', 'factures_impayees', 'recherche_factures', 'factures_attente_paiements'])]
    private ?int $id = null;

    #[ORM\Column(length: 123)]
    #[Groups(['infos_etude', 'all_factures', 'commercial_fiche_client', 'all_avoirs', 'data_pour_bon_commande', 'last_10_factures_erp', 'last_10_factures_urba', 'all_urbanisme', 'urba', 'export_factures', 'factures_impayees', 'recherche_factures', 'factures_attente_paiements'])]
    private ?string $numero = null;

    #[ORM\Column(length: 123)]
    #[Groups(['infos_etude', 'all_factures', 'data_pour_contrat', 'data_pour_bon_commande', 'last_10_factures_erp', 'last_10_factures_urba', 'new_achats', 'export_factures', 'factures_impayees', 'recherche_factures', 'factures_attente_paiements'])]
    private ?string $moyen_paiement = null;

    #[ORM\Column]
    #[Groups(['infos_etude', 'all_factures', 'data_pour_contrat', 'data_pour_bon_commande', 'last_10_factures_erp', 'last_10_factures_urba', 'factures_impayees', 'recherche_factures', 'factures_attente_paiements'])]
    private ?bool $paye = null;

    #[ORM\Column]
    #[Groups(['infos_etude', 'all_factures', 'data_pour_contrat', 'data_pour_bon_commande', 'last_10_factures_erp', 'last_10_factures_urba', 'all_urbanisme', 'urba', 'new_achats', 'export_factures', 'factures_impayees', 'recherche_factures', 'factures_attente_paiements'])]
    private ?float $montantHT = null;

    #[ORM\Column]
    #[Groups(['infos_etude', 'all_factures', 'data_pour_contrat', 'data_pour_bon_commande', 'last_10_factures_erp', 'last_10_factures_urba', 'all_urbanisme', 'urba', 'new_achats', 'export_factures', 'factures_impayees', 'recherche_factures', 'factures_attente_paiements'])]
    private ?float $montantTTC = null;

    #[ORM\Column]
    #[Groups(['all_factures', 'all_urbanisme', 'urba', 'export_factures', 'factures_impayees'])]
    private ?bool $export_sage = null;

    #[ORM\Column]
    #[Groups(['infos_etude', 'all_factures', 'commercial_fiche_client', 'data_pour_bon_commande', 'last_10_factures_erp', 'last_10_factures_urba', 'all_urbanisme', 'urba', 'fin_de_pack', 'new_achats', 'export_factures', 'factures_impayees', 'recherche_avancee_etude', 'recherche_factures', 'factures_attente_paiements'])]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column(length: 123)]
    #[Groups(['infos_etude', 'all_factures', 'commercial_fiche_client', 'data_pour_bon_commande', 'last_10_factures_erp', 'last_10_factures_urba', 'all_urbanisme', 'urba', 'new_achats', "last_facture_abonnement", "export_factures", 'factures_impayees', 'recherche_avancee_etude', 'factures_attente_paiements'])]
    private ?string $type = null;

    #[ORM\ManyToOne(inversedBy: 'factures')]
    #[Groups(['all_factures', 'export_factures', 'commercial_fiche_client', 'factures_impayees', 'recherche_factures'])]
    private ?Abonnement $abonnement = null;

    #[ORM\OneToMany(targetEntity: Urbanisme::class, mappedBy: 'facture')]
    #[Groups(['all_factures', 'last_10_factures_urba', 'infos_etude'])]
    private Collection $urbanismes;

    #[ORM\OneToOne(mappedBy: 'facture', cascade: ['persist', 'remove'])]
    #[Groups(['all_factures', 'recherche_factures', 'factures_attente_paiements'])]
    private ?Avoir $avoir = null;

    #[ORM\ManyToMany(targetEntity: RecapitulatifImpayes::class, mappedBy: 'facture')]
    #[Groups(['factures_impayees', 'all_factures', 'factures_attente_paiements'])]
    private Collection $recapitulatifImpayes;

    #[ORM\OneToOne(mappedBy: 'facture', cascade: ['persist', 'remove'])]
    private ?PackUrba $packUrba = null;

    #[Groups(['all_factures', 'data_pour_bon_commande', 'last_10_factures_erp', 'last_10_factures_urba', 'all_urbanisme', 'urba', 'new_achats', 'export_factures', 'factures_impayees', 'recherche_factures', 'factures_attente_paiements'])]
    #[ORM\ManyToOne(inversedBy: 'factures')]
    private ?Etude $etude = null;

    #[Groups(['infos_etude', 'all_factures', 'data_pour_contrat', 'last_10_factures_erp', 'last_10_factures_urba', 'export_factures'])]
    #[ORM\ManyToOne(inversedBy: 'factures')]
    private ?StatutPaiement $statut_paiement = null;

    #[Groups(['infos_etude', 'all_factures', 'factures_impayees', 'recherche_factures', 'factures_attente_paiements'])]
    #[ORM\Column]
    private ?int $etat = null;

    #[ORM\ManyToOne(inversedBy: 'factures')]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['all_factures', 'last_facture_only', "last_facture_abonnement", 'new_achats', 'factures_impayees'])]
    private ?Prestation $prestation = null;

    #[ORM\ManyToOne(inversedBy: 'facture')]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['all_factures', 'last_facture_only', "last_facture_abonnement"])]
    private ?Offre $offre = null;

    #[Groups(['all_factures', 'prochain_prelev', 'last_facture_only'])]
    #[ORM\Column(nullable: true)]
    private ?bool $notification_fin_pack = null;

    #[Groups(['all_factures', 'prochain_prelev', 'last_facture_only', 'recherche_factures'])]
    #[ORM\Column(nullable: true)]
    private ?int $depassement = null;

    #[Groups(['all_factures', 'prochain_prelev', 'last_facture_only'])]
    #[ORM\Column(nullable: true)]
    private ?int $consommation = null;

    #[ORM\Column]
    #[Groups(['export_factures', 'factures_impayees'])]
    private ?\DateTimeImmutable $date_echeance = null;

    public function __construct()
    {
        $this->urbanismes = new ArrayCollection();
        $this->recapitulatifImpayes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumero(): ?string
    {
        return $this->numero;
    }

    public function setNumero(string $numero): static
    {
        $this->numero = $numero;

        return $this;
    }

    public function getMoyenPaiement(): ?string
    {
        return $this->moyen_paiement;
    }

    public function setMoyenPaiement(string $moyen_paiement): static
    {
        $this->moyen_paiement = $moyen_paiement;

        return $this;
    }

    public function isPaye(): ?bool
    {
        return $this->paye;
    }

    public function setPaye(bool $paye): static
    {
        $this->paye = $paye;

        return $this;
    }

    public function getMontantHT(): ?float
    {
        return $this->montantHT;
    }

    public function setMontantHT(float $montantHT): static
    {
        $this->montantHT = $montantHT;

        return $this;
    }

    public function getMontantTTC(): ?float
    {
        return $this->montantTTC;
    }

    public function setMontantTTC(float $montantTTC): static
    {
        $this->montantTTC = $montantTTC;

        return $this;
    }

    public function isExportSage(): ?bool
    {
        return $this->export_sage;
    }

    public function setExportSage(bool $export_sage): static
    {
        $this->export_sage = $export_sage;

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

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getAbonnement(): ?Abonnement
    {
        return $this->abonnement;
    }

    public function setAbonnement(?Abonnement $abonnement): static
    {
        $this->abonnement = $abonnement;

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
            $urbanisme->setFacture($this);
        }

        return $this;
    }

    public function removeUrbanisme(Urbanisme $urbanisme): static
    {
        if ($this->urbanismes->removeElement($urbanisme)) {
            // set the owning side to null (unless already changed)
            if ($urbanisme->getFacture() === $this) {
                $urbanisme->setFacture(null);
            }
        }

        return $this;
    }

    public function getAvoir(): ?Avoir
    {
        return $this->avoir;
    }

    public function setAvoir(Avoir $avoir): static
    {
        // set the owning side of the relation if necessary
        if ($avoir->getFacture() !== $this) {
            $avoir->setFacture($this);
        }

        $this->avoir = $avoir;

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
            $recapitulatifImpaye->addFacture($this);
        }

        return $this;
    }

    public function removeRecapitulatifImpaye(RecapitulatifImpayes $recapitulatifImpaye): static
    {
        if ($this->recapitulatifImpayes->removeElement($recapitulatifImpaye)) {
            $recapitulatifImpaye->removeFacture($this);
        }

        return $this;
    }

    public function getPackUrba(): ?PackUrba
    {
        return $this->packUrba;
    }

    public function setPackUrba(?PackUrba $packUrba): static
    {
        // unset the owning side of the relation if necessary
        if ($packUrba === null && $this->packUrba !== null) {
            $this->packUrba->setFacture(null);
        }

        // set the owning side of the relation if necessary
        if ($packUrba !== null && $packUrba->getFacture() !== $this) {
            $packUrba->setFacture($this);
        }

        $this->packUrba = $packUrba;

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

    public function getStatutPaiement(): ?StatutPaiement
    {
        return $this->statut_paiement;
    }

    public function setStatutPaiement(?StatutPaiement $statut_paiement): static
    {
        $this->statut_paiement = $statut_paiement;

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

    public function getPrestation(): ?Prestation
    {
        return $this->prestation;
    }

    public function setPrestation(?Prestation $prestation): static
    {
        $this->prestation = $prestation;

        return $this;
    }

    public function getOffre(): ?Offre
    {
        return $this->offre;
    }

    public function setOffre(?Offre $offre): static
    {
        $this->offre = $offre;

        return $this;
    }

    public function isNotificationFinPack(): ?bool
    {
        return $this->notification_fin_pack;
    }

    public function setNotificationFinPack(?bool $notification_fin_pack): static
    {
        $this->notification_fin_pack = $notification_fin_pack;

        return $this;
    }

    public function getDepassement(): ?int
    {
        return $this->depassement;
    }

    public function setDepassement(?int $depassement): static
    {
        $this->depassement = $depassement;

        return $this;
    }

    public function getConsommation(): ?int
    {
        return $this->consommation;
    }

    public function setConsommation(?int $consommation): static
    {
        $this->consommation = $consommation;

        return $this;
    }

    public function getDateEcheance(): ?\DateTimeImmutable
    {
        return $this->date_echeance;
    }

    public function setDateEcheance(\DateTimeImmutable $date_echeance): static
    {
        $this->date_echeance = $date_echeance;

        return $this;
    }
}
