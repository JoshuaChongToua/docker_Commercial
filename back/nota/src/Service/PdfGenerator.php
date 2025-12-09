<?php

namespace App\Service;

use App\Entity\Erp;
use App\Repository\TvaRepository;
use DateTime;
use Knp\Snappy\Pdf;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Twig\Environment;

class PdfGenerator
{
    public function __construct(
        protected Environment $environment,
        private readonly Pdf $pdf,
        private LoggerInterface $logger,
        private Tools $tools,
        private TvaRepository $tvaRepository,
        #[Autowire('%kernel.project_dir%')] private $projectDir
    ) {
    }

    public function generateJustificatifErp(Erp $erp, ?string $destinataire = null) : string | bool
    {

        $nomBeneficiare = match($destinataire) {
            'acquereur' => $erp->getBeneficiaire(),
            'vendeur' => $erp->getNom(),
            default => '',
        };

        $tempDir = $this->projectDir . '/var/tmp';
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0777, true);
        }

        // Créer le dossier pour les PDF s'il n'existe pas
        $pdfDir = $tempDir . '/pdf/justificatif-erp';
        if (!file_exists($pdfDir)) {
            mkdir($pdfDir, 0777, true);
        }

        $tva = $this->tvaRepository->findByCodePostal($erp->getEtude()->getCp());
        $prixUnitare = $this->tools->calculPUJustificatif($erp->getEtude()->getLastFacture());
        $parcelles = $this->tools->getParcellesERP($erp->getCle());

        $headerHtml = $this->environment->render('/contrats/includes/_header.html.twig', [
            "dateGen" => new DateTime(),
            "userId" => $erp->getUser()->getId(),
        ]);

        $footerHtml = $this->environment->render('/contrats/includes/_footer.html.twig', [
            'bonCommande' => false
        ]);

            $contentHtml = $this->environment->render("/justificatifErp/justificatifErp.html.twig", [
            "erp" => $erp,
            "prixUnitaire" => $prixUnitare,
            "nomBeneficiare" => $nomBeneficiare,
            "parcelles" => $parcelles,
            "tva" => $tva->getTaux(),
        ]);

        $headerFilePath = $tempDir . '/header.html';
        $footerFilePath = $tempDir . '/footer.html';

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

        $justificatif_path = $pdfDir . '/justificatif_'.$nomBeneficiare.'.pdf';

        try {
            $this->pdf->generateFromHtml($contentHtml, $justificatif_path, [], true);

            // Vérifier que le fichier a été créé
            if (!file_exists($justificatif_path)) {
                $this->logger->error('PDF file not created at: ' . $justificatif_path);
                return false;
            }

            $this->logger->info('PDF generated successfully at: ' . $justificatif_path);
        } catch (\Exception $e) {
            $this->logger->error('PDF generation error: ' . $e->getMessage());
            return false;
        }

        // Nettoyer les fichiers temporaires
        if (file_exists($headerFilePath)) {
            unlink($headerFilePath);
        }
        if (file_exists($footerFilePath)) {
            unlink($footerFilePath);
        }

        return $justificatif_path;
    }
}