<?php

namespace App\Manager;

use App\Dto\AvoirDTO;
use App\Entity\Avoir;
use App\Entity\Facture;
use App\Entity\Urbanisme;
use App\Repository\AvoirRepository;
use App\Repository\PackUrbaRepository;
use App\Service\CertifApiService;
use App\Service\MairieUrbaApiService;
use App\Service\NruApiService;
use App\Service\Tools;
use App\Service\UrbanismeService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Throwable;

readonly class UrbanismeManager
{

    public function __construct(
        private EntityManagerInterface   $em,
        private UrbanismeService         $urbanismeService,
        private Tools                    $tools,
        private readonly AvoirRepository $avoirRepository,
        private readonly LoggerInterface     $logger,
        private readonly ValidatorInterface   $validator,
        private MairieUrbaApiService $mairieUrbaApiService,
        private NruApiService $nruApiService,
        private CertifApiService $certifApiService,
        private PackUrbaRepository $packUrbaRepository,
    )
    {
    }

    /**
     * @param Urbanisme $urbanisme
     * @return Urbanisme|string
     * @throws Throwable
     */
    public function annuler(Urbanisme $urbanisme): Urbanisme
    {
        $urbanisme->setEtat(4);
        $this->em->flush();
        try {
            $retourAnnulation = match ($urbanisme->getType()) {
                1, 2 => $this->mairieUrbaApiService->annulerCu($urbanisme),
                3, 4 => $this->nruApiService->annulerNru($urbanisme),
                6, 7, 8, 9 => $this->certifApiService->annulerCertif($urbanisme),
            };
            return $urbanisme;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * @param Urbanisme $urbanisme
     * @return Avoir|string
     * @throws Throwable
     */
    public function rembourser(Urbanisme $urbanisme)
    {
        try {
            $urbanisme->setEtat(4);
            $this->em->persist($urbanisme);
            if ($urbanisme->getPackUrba())
            {
                $packUrba = $this->packUrbaRepository->find($urbanisme->getPackUrba()->getId());
                $packUrba->setEtat(4);
                $this->em->persist($packUrba);

                foreach ($urbanisme->getPackUrba()->getUrbanisme() as $urba)
                {
                    $this->annuler($urba);
                }
            }
            else
            {
                $this->annuler($urbanisme);
            }
            $this->em->flush();
            return $this->generationAvoir($urbanisme);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * @param Urbanisme $urbanisme
     * @return mixed
     */
    public function telecharger(Urbanisme $urbanisme): mixed
    {
        return $this->urbanismeService->getPdf($urbanisme);
    }

    /**
     * @param Urbanisme $urbanisme
     * @return Avoir
     * @throws Throwable
     */
    private function generationAvoir(Urbanisme $urbanisme): Avoir
    {
        $facture = $urbanisme->getFacture();
        $type_facture = $facture->getType();

        $avoir_existant = $this->avoirRepository->findOneBy(['facture' => $facture]);
        if ($avoir_existant) {
          
            return $avoir_existant;
        }

        $prefix = match ($type_facture) {
            'URBANISME' => 'AVUNOT',
            'PACK-URBANISME' => 'AVUPNOT',
            default => 'AVNOT',
        };

        $factureNum = $this->tools->generateNumFacture($type_facture);
      //  $numero_avoir = $prefix . substr($factureNum, 6);

        if (!$facture->getId()) {
            $this->em->persist($facture);
            $this->em->flush();
        }

        $avoirDTO = new AvoirDTO();
       
        $avoirDTO->numero = $this->tools->generateNumAvoir($prefix);
        $avoirDTO->montantHT = $facture->getMontantHT();
        $avoirDTO->montantTTC = $facture->getMontantTTC();
        $avoirDTO->type =  $facture->getType() =='PACK-URBANISME' ?  'PACK-URBANISME':'URBANISME';
        $avoirDTO->createdAt = new \DateTimeImmutable('now');
        $avoirDTO->montantResiduel = $facture->getMontantHT();
        $avoirDTO->etat = 0;
        $avoirDTO->export_sage = 0;
        $avoirDTO->etude = $facture->getEtude();

        $errors = $this->validator->validate($avoirDTO);

            if (count($errors) > 0) {
            throw new \Exception('Erreur de validation de l\'AvoirDTO : ' . (string) $errors);
        }

        $avoir = $this->mapDTOtoAvoir($avoirDTO, $facture);

        try {
            $this->em->persist($avoir);
            $this->em->flush();
        } catch (Throwable $e) {
            $this->logger->error('Erreur lors de la création de l\'avoir : ' . $e->getMessage());
            throw $e;
        }

        return $avoir;
    }

    /**
     * @param $factureType
     * @return string
     */
    private function factureType($factureType): string
    {
        if (!$factureType) return '';
        switch (strtoupper($factureType)) {
            case 'ABONNEMENT':
                return 'ABONNEMENT';
            case 'URBANISME':
                return 'URBANISME';
            case 'PACK-URBANISME':
                return 'PACK-URBANISME';
            default:
                return '';
        }

    }

    /**
     * Mappe un AvoirDTO vers une entité Avoir.
     *
     * @param AvoirDTO $avoirDTO Le DTO à convertir.
     * @param Facture $facture La facture associée à l'avoir.
     *
     * @return Avoir L'entité Avoir générée à partir du DTO.
     */
    private function mapDTOtoAvoir(AvoirDTO $avoirDTO, Facture $facture): Avoir
    {
        $avoir = new Avoir();

        $avoir->setFacture($facture);
        $avoir->setNumero($avoirDTO->numero);
        $avoir->setMontantHT($avoirDTO->montantHT);
        $avoir->setMontantTTC($avoirDTO->montantTTC);
        $avoir->setType($avoirDTO->type);
        $avoir->setCreatedAt($avoirDTO->createdAt);
        $avoir->setMontantResiduel($avoirDTO->montantResiduel);
        $avoir->setEtude($avoirDTO->etude);
        $avoir->setEtat($avoirDTO->etat);
        $avoir->setExportSage(0);
        $this->em->persist($avoir);
        $this->em->flush();
        return $avoir;
    }
}
