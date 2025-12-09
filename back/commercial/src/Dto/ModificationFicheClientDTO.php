<?php
namespace App\Dto;

use App\Entity\ModificationFicheClient;
use App\Entity\Plateforme;
use App\Entity\User;
use Symfony\Component\Validator\Constraints as Assert;

class ModificationFicheClientDTO
{
    #[Assert\NotBlank]
    public string $modification;

    #[Assert\NotBlank]
    public string $avant;

    #[Assert\NotBlank]
    public string $apres;

    #[Assert\NotBlank]
    #[Assert\Type('integer')]
    public int $clientId;

    #[Assert\NotBlank]
    #[Assert\DateTime]
    public string $dateModif;

    #[Assert\NotNull]
    public plateforme $plateforme_client;

    public function __construct(array $data, $plateforme)
    {
        $this->modification = $data['modification'] ?? '';
        $this->avant = $data['avant'] ?? '';
        $this->apres = $data['apres'] ?? '';
        $this->clientId = (int) ($data['client_id'] ?? 0);
        $this->dateModif = $data['dateModif'] ?? (new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->plateforme_client = $plateforme;
    }

    /**
     * @param User $user
     * @return ModificationFicheClient
     */
    public function toEntity(User $user): ModificationFicheClient
    {
        $entity = new ModificationFicheClient();
        $entity->setUser($user);
        $entity->setModification($this->modification);
        $entity->setAvant($this->avant);
        $entity->setApres($this->apres);
        $entity->setIdClient($this->clientId);
        $entity->setPlateformeClient($this->plateforme_client);
        try {
            $date = new \DateTimeImmutable($this->dateModif);
        } catch (\Exception $e) {
            $date = new \DateTimeImmutable();
        }
        $entity->setDateModif($date);
        return $entity;
    }
}
