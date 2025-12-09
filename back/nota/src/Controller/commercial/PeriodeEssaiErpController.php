<?php

namespace App\Controller\commercial;

use App\Entity\Etude;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PeriodeEssaiErpController extends AbstractController
{

    #[Route('/commercial/prolongation-periode-essai-erp/{id}', name: 'app_commercial_periode_essai_erp')]
    public function ProlongationPeriodeEssaiErp(Etude $etude, Request $request, EntityManagerInterface $em): Response
    {

        if(!$etude){
            return $this->json('etude introuvable', Response::HTTP_NOT_FOUND);
        }

        try{
            $dateRecue = json_decode($request->getContent());
            $datetime = new \DateTime($dateRecue);
            $datetime->setTimezone(new \DateTimeZone('Europe/Paris'));
            $etude->setPeriodeGratuiteErp(true)->setDateFinPeriodeGratuiteErp($datetime);
            $em->persist($etude);
            $em->flush();
            return $this->json(["success" => true], Response::HTTP_OK);
        }catch (\Exception $e){
            return $this->json($e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }


    }
}
