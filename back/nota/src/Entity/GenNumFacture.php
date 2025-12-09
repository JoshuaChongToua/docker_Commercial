<?php

namespace App\Entity;

use App\Repository\GenNumFactureRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;

#[ORM\Entity(repositoryClass: GenNumFactureRepository::class), Index(columns: ['id_facture'])]
class GenNumFacture
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $idFacture = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdFacture(): ?int
    {
        return $this->idFacture;
    }

    public function setIdFacture(int $idFacture): static
    {
        $this->idFacture = $idFacture;

        return $this;
    }
}
