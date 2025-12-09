<?php

namespace App\Controller\commercial;

use App\Entity\Etude;
use App\Service\Tools;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EditInfosController extends AbstractController
{
    public function __construct(private Tools $tools) {}

    #[Route('/commercial/edit-infos-client/{id}', name: 'app_commercial_edit_infos_client')]
    public function editInfosClient(Etude $etude, Request $request, EntityManagerInterface $em): Response
    {
        if (!$etude) {
            return $this->json('etude introuvable', 404);
        }

//        if ($etude->getId() != $this->getUser()->getEtude()->getId()) {
//            return $this->json('accès non autorisé',Response::HTTP_FORBIDDEN);
//        }

        try {
            $superAdmin = $this->tools->getSuperAdminOfEtude($etude);
            if ($superAdmin && $infosEdition = json_decode($request->getContent(), true)) {
                $logiciel = null;
                if ($infosEdition['logiciel']){
                    $logiciel = $em->getRepository('App\Entity\Logiciel')->find($infosEdition['logiciel']);
                }
                ($etude)->setAdresse($infosEdition['adresse'])
                    ->setCp($infosEdition['code_postal'])
                    ->setVille($infosEdition['ville'])
                    ->setCrpcen($infosEdition['crpcen'])
                    ->setSiren($infosEdition['siren'])
                    ->setSociete($infosEdition['societe'])
                    ->setLogiciel($logiciel)
                    ->setInformationsComplementaires($infosEdition['informations_complementaires']);

                ($superAdmin)->setEmail($infosEdition['mail'])
                    ->setTelephone1($infosEdition['telephone_1'])
                    ->setTelephone2($infosEdition['telephone_2'])
                    ->setNom($infosEdition['nom_dirigeant'])
                    ->setPrenom($infosEdition['prenom_dirigeant'])
                    ->setCivilite($infosEdition['civilite']);

                $em->flush();
            } else {
                return $this->json('super admin de l\'étude non retrouvé', 404);
            }
            return $this->json(['success' => true], 200);
        } catch (Exception $e) {
            return $this->json($e->getMessage(), $e->getCode());
        }
    }

    #[Route('/commercial/edit-adresse-facturation/{id}', name: 'app_commercial_edit_adresse_facturation')]
    public function editAdresseFacturationClient(Etude $etude, Request $request, EntityManagerInterface $em): Response
    {
        $donnees = json_decode($request->getContent(), true);

        if (!$etude) {
            return $this->json('etude introuvable', 404);
        }

        try {
            $etude->setAdresseFacturation($donnees['adresse']);
            $etude->setCpFacturation($donnees['code_postal']);
            $etude->setVilleFacturation($donnees['ville']);

            $em->flush();

            return $this->json(['success' => true], 200);
        } catch (Exception $e) {
            return $this->json($e->getMessage(), $e->getCode());
        }
    }
   
}
