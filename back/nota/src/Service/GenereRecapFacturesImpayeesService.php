<?php

namespace App\Service;

use App\Entity\RecapitulatifImpayes;
use App\Repository\FactureRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Snappy\Pdf;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Twig\Environment;

class GenereRecapFacturesImpayeesService
{
    public function __construct(
        protected Environment $environment,
        private readonly Pdf $pdf,
        #[Autowire('%kernel.project_dir%')]
        private $projectDir,
        private readonly LoggerInterface $logger,
        private readonly EntityManagerInterface $entityManager,
        private FactureRepository $factureRepository,
    ){}

    public function generePDFrecapitualtif($etude, $selectionFacture, $superAdmin){
        $recapitulatifImpayes = new RecapitulatifImpayes;
        $recapitulatifImpayes->setCreatedAt(new \DateTimeImmutable())
            ->setGeneratedAt(new \DateTimeImmutable())
            ->setUser($superAdmin);

        foreach ($selectionFacture as $selection) {
            $facture = $this->factureRepository->findOneBy(['numero' => $selection['num_facture']]);
            $recapitulatifImpayes->addFacture($facture);
        }
        $this->entityManager->persist($recapitulatifImpayes);
        $this->entityManager->flush();

        $tempDir = $this->projectDir . '/var/tmp';
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0777, true);
        }

        $headerHtml = $this->environment->render('/pdf/recapFacturesImpayees/includes/_header.html.twig', [
            "dateGen" => new DateTime(),
            "etudeId" =>   $etude['id'],
        ]);

        $footerHtml = $this->environment->render('/pdf/recapFacturesImpayees/includes/_footer.html.twig', [
            'recap' => true
        ]);
        //TODO recup le bon taux TVA
        $contentHtml = $this->environment->render("/pdf/recapFacturesImpayees/content.html.twig", [
            "recapitulatif" => $selectionFacture,
            "totalHT" => $this->getMontantTotal($selectionFacture, 'montantHT'),
            'totalTTC' => $this->getMontantTotal($selectionFacture, 'montantTTC'),
            "etude" => $etude,
            "recapId" => $recapitulatifImpayes->getId(),
        ]);


        $headerFilePath = $this->projectDir . '/var/tmp/header.html';
        $footerFilePath = $this->projectDir . '/var/tmp/footer.html';


        file_put_contents($headerFilePath, $headerHtml);
        file_put_contents($footerFilePath, $footerHtml);
        $this->pdf->setOption('enable-local-file-access', true);
        $this->pdf->setOption('header-spacing', '0');
        $this->pdf->setOption('page-size', 'A4');
        $this->pdf->setOption('header-html', $headerFilePath);
        $this->pdf->setOption('footer-html', $footerFilePath);
        $this->pdf->setOption('disable-smart-shrinking', true);
        $this->pdf->setOption('margin-right', '5');
        $this->pdf->setOption('margin-left', '5');
        $this->pdf->setOption('footer-spacing', '0');


        $recap_path = $tempDir  . '/pdf/recapitulatif/recapitulatif_' . $etude['id'] . '.pdf';
        try {
            $this->pdf->generateFromHtml($contentHtml, $recap_path, [], true);
        } catch (\Exception $e) {
            $this->logger->error($e->getMessage());
            echo $e->getMessage() . PHP_EOL;
        }

        unlink($headerFilePath);
        unlink($footerFilePath);
        return $recap_path;
    }

    private function getMontantTotal(array $factures, string $champ)
    {
        $total = 0;
        foreach ($factures as $facture) {
            $total += $facture[$champ];
        }
        return round($total, 2);
    }
}
