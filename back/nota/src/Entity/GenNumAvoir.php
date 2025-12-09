<?php

namespace App\Entity;

use App\Repository\GenNumAvoirRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Index;

#[ORM\Entity(repositoryClass: GenNumAvoirRepository::class), Index(columns: ['id_avoir'])]
class GenNumAvoir
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $idAvoir = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdAvoir(): ?int
    {
        return $this->idAvoir;
    }

    public function setIdAvoir(int $idAvoir): static
    {
        $this->idAvoir = $idAvoir;

        return $this;
    }
}
