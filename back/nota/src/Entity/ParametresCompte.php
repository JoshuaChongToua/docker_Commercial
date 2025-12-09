<?php

namespace App\Entity;

use App\Repository\ParametresCompteRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ParametresCompteRepository::class), Index(columns: ['compte_valide']), Index(columns: ['compte_bloque']), Index(columns: ['accord_reception_mail']), Index(columns: ['accord_reception_news']), Index(columns: ['derniere_connexion']), Index(columns: ['derniere_connexion_ip']), Index(columns: ['ip_compte']), Index(columns: ['logo_compte']), Index(columns: ['affiche_logo']), Index(columns: ['acceptation_cgv']), Index(columns: ['acceptation_cgu']), Index(columns: ['doublon_crpcen']), Index(columns: ['actif']), Index(columns: ['joindre_georisques'])]
class ParametresCompte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(['info_user', 'commercial_fiche_client', 'commercial_gestion_user_etude'])]
    #[ORM\Column(nullable: true)]
    private ?bool $compte_valide = null;

    #[Groups(['info_user', 'commercial_fiche_client', 'commercial_gestion_user_etude'])]
    #[ORM\Column(nullable: true)]
    private ?bool $compte_bloque = null;

    #[Groups('info_user')]
    #[ORM\Column(nullable: true)]
    private ?bool $accord_reception_mail = null;

    #[Groups('info_user')]
    #[ORM\Column(nullable: true)]
    private ?bool $accord_reception_news = null;

    #[Groups('info_user')]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $derniere_connexion = null;

    #[Groups(['info_user', 'commercial_fiche_client'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $derniere_connexion_ip = null;

    #[Groups(['info_user', 'commercial_fiche_client'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ip_compte = null;

    //TODO probablement à supprimer
    #[Groups('info_user')]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $logo_compte = null;

    //TODO probablement à supprimer
    #[Groups('info_user')]
    #[ORM\Column(nullable: true)]
    private ?bool $affiche_logo = null;

    #[Groups('info_user')]
    #[ORM\Column(nullable: true)]
    private ?bool $acceptation_cgv = null;

    #[Groups('info_user')]
    #[ORM\Column(nullable: true)]
    private ?bool $acceptation_cgu = null;

    #[ORM\OneToOne(mappedBy: 'parametres_compte', cascade: ['persist', 'remove'])]
    private ?User $userId = null;

    #[Groups('info_user')]
    #[ORM\Column(nullable: true)]
    private ?bool $doublon_crpcen = null;

    #[Groups(['info_user', 'commercial_fiche_client', 'users_etude'])]
    #[ORM\Column(options: ['default' => 1])]
    private ?bool $actif = null;


    #[Groups(['info_user', 'georisque'])]
    #[ORM\Column(options: ['default' => 1])]
    private ?bool $joindre_georisques = null;

    #[ORM\Column(nullable: true)]
    private ?int $nb_tentatives_connexion = null;

    #[Groups(['info_user', 'all_factures'])]
    #[ORM\Column(nullable: true)]
    private ?bool $reception_facture_par_mail = null;
    #[Groups(['info_user', 'all_avoirs'])]
    #[ORM\Column(nullable: true)]
    private ?bool $reception_avoir_par_mail = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function isCompteValide(): ?bool
    {
        return $this->compte_valide;
    }

    public function setCompteValide(?bool $compte_valide): static
    {
        $this->compte_valide = $compte_valide;

        return $this;
    }

    public function isCompteBloque(): ?bool
    {
        return $this->compte_bloque;
    }

    public function setCompteBloque(?bool $compte_bloque): static
    {
        $this->compte_bloque = $compte_bloque;

        return $this;
    }

    public function isAccordReceptionMail(): ?bool
    {
        return $this->accord_reception_mail;
    }

    public function setAccordReceptionMail(?bool $accord_reception_mail): static
    {
        $this->accord_reception_mail = $accord_reception_mail;

        return $this;
    }

    public function isAccordReceptionNews(): ?bool
    {
        return $this->accord_reception_news;
    }

    public function setAccordReceptionNews(?bool $accord_reception_news): static
    {
        $this->accord_reception_news = $accord_reception_news;

        return $this;
    }

    public function getDerniereConnexion(): ?\DateTimeInterface
    {
        return $this->derniere_connexion;
    }

    public function setDerniereConnexion(?\DateTimeInterface $derniere_connexion): static
    {
        $this->derniere_connexion = $derniere_connexion;

        return $this;
    }

    public function getDerniereConnexionIp(): ?string
    {
        return $this->derniere_connexion_ip;
    }

    public function setDerniereConnexionIp(?string $derniere_connexion_ip): static
    {
        $this->derniere_connexion_ip = $derniere_connexion_ip;

        return $this;
    }

    public function getIpCompte(): ?string
    {
        return $this->ip_compte;
    }

    public function setIpCompte(?string $ip_compte): static
    {
        $this->ip_compte = $ip_compte;

        return $this;
    }

    public function getLogoCompte(): ?string
    {
        return $this->logo_compte;
    }

    public function setLogoCompte(?string $logo_compte): static
    {
        $this->logo_compte = $logo_compte;

        return $this;
    }

    public function isAfficheLogo(): ?bool
    {
        return $this->affiche_logo;
    }

    public function setAfficheLogo(?bool $affiche_logo): static
    {
        $this->affiche_logo = $affiche_logo;

        return $this;
    }

    public function isAcceptationCgv(): ?bool
    {
        return $this->acceptation_cgv;
    }

    public function setAcceptationCgv(?bool $acceptation_cgv): static
    {
        $this->acceptation_cgv = $acceptation_cgv;

        return $this;
    }

    public function isAcceptationCgu(): ?bool
    {
        return $this->acceptation_cgu;
    }

    public function setAcceptationCgu(?bool $acceptation_cgu): static
    {
        $this->acceptation_cgu = $acceptation_cgu;

        return $this;
    }

    public function getUserId(): ?User
    {
        return $this->userId;
    }

    public function setUserId(User $userId): static
    {
        // set the owning side of the relation if necessary
        if ($userId->getParametresCompte() !== $this) {
            $userId->setParametresCompte($this);
        }

        $this->userId = $userId;

        return $this;
    }

    public function isDoublonCrpcen(): ?bool
    {
        return $this->doublon_crpcen;
    }

    public function setDoublonCrpcen(bool $doublon_crpcen): static
    {
        $this->doublon_crpcen = $doublon_crpcen;

        return $this;
    }

    public function isActif(): ?bool
    {
        return $this->actif;
    }

    public function setActif(bool $actif): static
    {
        $this->actif = $actif;

        return $this;
    }

    public function isJoindreGeorisques(): ?bool
    {
        return $this->joindre_georisques;
    }

    public function setJoindreGeorisques(bool $joindre_georisques): static
    {
        $this->joindre_georisques = $joindre_georisques;

        return $this;
    }

    public function getNbTentativesConnexion(): ?int
    {
        return $this->nb_tentatives_connexion;
    }

    public function setNbTentativesConnexion(?int $nb_tentatives_connexion): static
    {
        $this->nb_tentatives_connexion = $nb_tentatives_connexion;

        return $this;
    }

    public function isReceptionFactureParMail(): ?bool
    {
        return $this->reception_facture_par_mail;
    }

    public function setReceptionFactureParMail(?bool $reception_facture_par_mail): static
    {
        $this->reception_facture_par_mail = $reception_facture_par_mail;

        return $this;
    }

    public function isReceptionAvoirParMail(): ?bool
    {
        return $this->reception_avoir_par_mail;
    }

    public function setReceptionAvoirParMail(?bool $reception_avoir_par_mail): static
    {
        $this->reception_avoir_par_mail = $reception_avoir_par_mail;

        return $this;
    }
}
