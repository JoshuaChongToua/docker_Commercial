<?php

namespace App\Service;

use App\Repository\EtudeRepository;
use Doctrine\ORM\EntityManagerInterface;

class TraitementPeriodeGratuitUrbaService
{
    public function __construct(
        private readonly EtudeRepository $etudeRepository,
        private readonly EntityManagerInterface $em,
    ){}

    /**
     * Récupère toutes les études dont la période gratuite urba est active et lance leur traitement.
     *
     * Cette méthode récupère toutes les études dont la période gratuite urba est encore active (valeur `true` pour le champ `periode_gratuite_urba`).
     * Elle appelle ensuite la méthode de traitement `traitementClientPeriodeGratuiteUrba` pour traiter chaque étude et effectuer les actions nécessaires.
     *
     */
    public function getAllClientPeriodeGratuitUrba()
    {
        $etudes = $this->etudeRepository->findBy(['periode_gratuite_urba' => true]);
        if (!empty($etudes)) {
            $this->traitementClientPeriodeGratuiteUrba($etudes);
        }
    }

    /**
     * Traite une liste d'études pour vérifier l'état de leur période gratuite urba.
     *
     * Cette méthode vérifie si chaque étude dans la liste a une période gratuite urba active. Si la période gratuite
     * est expirée, elle désactive la période gratuite et réinitialise le nombre de packs urba gratuits restants pour chaque étude.
     * Pour chaque étude traitée, un message "OK" est affiché pour indiquer que l'opération a réussi.
     * Si une erreur survient, un message d'exception est affiché.
     *
     * @param array $etudes La liste des études à traiter.
     *
     */
    public function traitementClientPeriodeGratuiteUrba(array $etudes) {
        foreach ($etudes as $etude) {
            if (!$etude->getId()) {
                echo "Erreur : l'étude n'a pas d'ID." . PHP_EOL;
                continue;
            }

            try {
                $periodeGratuite = $etude->getPeriodeGratuiteUrba();
                $dateFinPeriodeGratuite = $etude->getDateFinPeriodeGratuiteUrba();
                $dateActuelle = new \DateTime();

                if ($periodeGratuite && $dateFinPeriodeGratuite < $dateActuelle) {
                    $etude->setPeriodeGratuiteUrba(false);
                    $etude->setPackUrbaGratuitRestant(0);
                    $this->em->persist($etude);
                    $this->em->flush();
                }
                echo "OK" . PHP_EOL;
            } catch (\Exception $exception) {
                echo "Exception: " . $exception->getMessage() . PHP_EOL;
            }
        }
    }
}