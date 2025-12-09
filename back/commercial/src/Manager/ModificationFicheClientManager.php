<?php
namespace App\Manager;

use App\Dto\ModificationFicheClientDTO;
use App\Entity\User;
use App\Repository\PlateformeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

readonly class ModificationFicheClientManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private PlateformeRepository $plateformeRepository
    ) {}

    /**
     * @param Request $request
     * @param User $user
     * @return string[]
     */
    public function ajouterModification(Request $request, User $user): array
    {
        $data = json_decode($request->getContent(), true);
        $modifications = isset($data[0]) ? $data : [$data];

        try {
            foreach ($modifications as $item) {
                if (!isset($item['client_id']) || !$item['client_id']) {
                    return ['error' => 'client_id manquant ou invalide dans une des modifications.'];
                }

                if (!isset($item['plateforme_client']) || !$item['plateforme_client']) {
                    return ['error' => 'plateforme_client manquant dans une des modifications.'];
                }

                $plateformeLibelle = $item['plateforme_client'];
                $plateforme = $this->plateformeRepository->findOneBy(['libelle' => $plateformeLibelle]);

                if (!$plateforme) {
                    return ['error' => "Plateforme non trouvée pour : $plateformeLibelle"];
                }

                $dto = new ModificationFicheClientDTO($item, $plateforme);
                $modification = $dto->toEntity($user);
                $this->em->persist($modification);
            }

            $this->em->flush();

            return ['message' => "Le suivi des modifications de la fiche client a été enregistré avec succès."];

        } catch (\Exception $e) {
            return ['error' => "Une erreur est survenue lors de l'enregistrement : " . $e->getMessage()];
        }
    }
}
