<?php

namespace App\Manager;


use App\Entity\CommandeGenapi;
use App\Entity\Credit;
use App\Entity\Erp;
use App\Entity\Facture;
use App\Entity\Urbanisme;
use App\Repository\CreditRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class CommandeGenapiManager
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface        $logger,
    ) {}

    /**
     * Ajoute une nouvelle commande Genapi en fonction des informations fournies et du type de demande.
     *
     * @param array $infosCommande Tableau contenant les informations nécessaires pour créer la commande.
     *                             - Pour une demande de type Erp :
     *                               - informations_erp['numero_dossier_genapi'] : string Numéro du dossier Genapi.
     *                               - informations_erp['reference_dossier'] : string Référence du dossier.
     *                               - informations_erp['compte_primaire'] : string Compte primaire.
     *                               - informations_erp['compte_secondaire'] : string Compte secondaire.
     *                             - Pour une demande de type Urbanisme :
     *                               - informations_urbanisme['numero_dossier_genapi'] : string Numéro du dossier Genapi.
     *                               - informations_urbanisme['reference_dossier'] : string Référence du dossier.
     *                               - informations_urbanisme['compte_primaire'] : string Compte primaire.
     *                               - informations_urbanisme['compte_secondaire'] : string Compte secondaire.
     * @param Erp|Urbanisme $demande Objet représentant la demande, qui peut être de type Erp ou Urbanisme.
     *
     * @throws \Exception Si une erreur survient lors de la persistance ou de l'exécution.
     *
     * @return void
     */
    public function addNewCommandeGenapi(array $infosCommande, Erp|Urbanisme $demande): void
    {
        try {

            $commandeGenapi = new CommandeGenapi();
            if ($demande instanceof Erp) {
                $commandeGenapi->setDossier($infosCommande['informations_erp']['numero_dossier_genapi'])
                    ->setIdDossier($infosCommande['informations_erp']['id_dossier_genapi'])
                    ->setCreatedAt(new \DateTimeImmutable())
                    ->setNomDossier($infosCommande['informations_erp']['reference_dossier'])
                    ->setComptePrimaire($infosCommande['informations_erp']['compte_primaire'])
                    ->setCompteSecondaire($infosCommande['informations_erp']['compte_secondaire'])
                    ->setErp($demande);
            } else {
                $commandeGenapi->setDossier($infosCommande['informations_urbanisme']['numero_dossier_genapi'])
                    ->setIdDossier($infosCommande['informations_urbanisme']['id_dossier_genapi'])
                    ->setCreatedAt(new \DateTimeImmutable())
                    ->setNomDossier($infosCommande['informations_urbanisme']['reference_dossier'])
                    ->setComptePrimaire($infosCommande['informations_urbanisme']['compte_primaire'])
                    ->setCompteSecondaire($infosCommande['informations_urbanisme']['compte_secondaire'])
                    ->setUrbanisme($demande);
            }

            $this->em->persist($commandeGenapi);
            $this->em->flush();
        } catch (\Exception $exception) {
            $this->logger->error($exception->getMessage());
        }
    }
}
