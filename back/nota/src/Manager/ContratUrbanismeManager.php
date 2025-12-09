<?php

namespace App\Manager;


use App\Entity\ContratUrbanisme;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class ContratUrbanismeManager
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface        $logger,
    )
    {}



    public function updateContratUrbanisme(ContratUrbanisme $contratUrbanisme, array $data): array
    {
        try {
            $contratUrbanisme
                ->setIban($data['iban'])
                ->setBic($data['bic'])
                ->setTitulaireCompte($data['titulaire_compte'])
                ->setMoyenPaiement($data['moyen_paiement'])
                ->setEtat(0);

            $this->em->persist($contratUrbanisme);
            $this->em->flush();
            return ['success' => true, 'message' => 'Le contrat d\'urbanisme a été mis à jour avec succès.'];
        } catch (\Exception $e) {
            $this->logger->error('Erreur lors de la mise à jour du contrat d\'urbanisme : ' . $e->getMessage());
            return ['success' => false,'message' => $e->getMessage()];
        }
    }

}
