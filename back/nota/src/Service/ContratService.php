<?php
// a degager 
namespace App\Service;

use App\Entity\Abonnement;
use App\Entity\ContratUrbanisme;
use App\Entity\StatutPaiement;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Snappy\Pdf;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Twig\Environment;

class ContratService
{


    public function __construct(private Environment $twig, private Pdf $pdf, private  ParameterBagInterface $parameterBag, private Tools $tools, private EntityManagerInterface $em, private LoggerInterface $logger) {}

    /**
     * Met à jour l'état d'un abonnement ou d'un contrat d'urbanisme.
     *
     * @param Abonnement|ContratUrbanisme $abo L'abonnement ou le contrat d'urbanisme à mettre à jour.
     * @param mixed $etat L'état à appliquer.
     *
     * @return bool Retourne true si l'opération réussit, false en cas d'échec.
     */
    public function updateEtatAbo(Abonnement|ContratUrbanisme $abo, $etat)
    {

        try {
            $abo->setEtat($etat);
            $this->em->flush();
            return true;
        } catch (\Exception $e) {
            $this->logger->warning($e->getMessage());
            return false;
        }
    }
}
