<?php

namespace App\Manager;

use App\Dto\ProspectDTO;
use App\Entity\ImportProspect;
use App\Entity\Prospect;
use App\Entity\SuiviStatutProspect;
use App\Entity\User;
use App\Repository\ActiviteRepository;
use App\Repository\PlateformeRepository;
use App\Repository\ProspectRepository;
use App\Repository\StatutProspectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ProspectManager
{
    public function __construct(
        private EntityManagerInterface   $em,
        private PlateformeRepository     $plateformeRepository,
        private StatutProspectRepository $statutProspectRepository,
        private ActiviteRepository       $activiteRepository,
        private ValidatorInterface       $validator,
        private ProspectRepository       $prospectRepository
    )
    {
    }

    public function saveProspect(ProspectDTO $prospect, User $userCommercial)
    {
        $newProspect = new Prospect();
        try {
            $this->em->persist(
                ($newProspect)
                    ->setPlateforme($prospect->plateforme)
                    ->setCreatedAt(new \DateTimeImmutable())
                    ->setActivite($prospect->activite)
                    ->setStatut($prospect->statut)
                    ->setVille($prospect->ville)
                    ->setCp($prospect->cp)
                    ->setAdresse($prospect->adresse)
                    ->setTelephone($prospect->telephone)
                    ->setEmail($prospect->email)
                    ->setSociete($prospect->societe)
                    ->setNomDirigeant($prospect->nom)
                    ->setPrenomDirigeant($prospect->prenom)
            );

            $this->em->persist(
                (new SuiviStatutProspect())
                ->setProspect($newProspect)
                ->setCreatedAt(new \DateTimeImmutable())
                ->setUser($userCommercial)
                ->setStatutProspect($newProspect->getStatut())
            );

            $this->em->flush();

            return true;
        } catch (\Exception $e) {
            return false;
        }

    }

    public function importProspect(array $data, $userCommercial)
    {
        $nb_persistedProspects = 0;
        $tab_doublon['nb'] = 0;
        $tab_validation_error['nb'] = 0;

        foreach ($data as $prospect) {
            $prospectDTO = new ProspectDTO();
            $prospectDTO->societe = $prospect['societe'];
            $prospectDTO->nom = $prospect['nom_dirigeant'];
            $prospectDTO->prenom = $prospect['prenom_dirigeant'];
            //le 4 correspond à la plateforme "non spécifié"
            $prospectDTO->plateforme = $this->plateformeRepository->find(4);
            $prospectDTO->email = $prospect['email'];
            $prospectDTO->telephone = $prospect['telephone'];
            $prospectDTO->ville = $prospect['ville'];
            $prospectDTO->adresse = $prospect['adresse'];
            $prospectDTO->cp = $prospect['cp'];
            //le 7 correspond au statut "importés"
            $prospectDTO->statut = $this->statutProspectRepository->find(7);
            $prospectDTO->activite = $this->activiteRepository->findOneBy(['slug' => $prospect['activite']]);

            $errors = $this->validator->validate($prospectDTO);

            if (count($errors) > 0) {
                $tab_validation_error['nb']++;
                $tab_validation_error['ligne'][] = $prospectDTO->email;
                $tab_validation_error['erreur'][] = $this->validator->validate($prospectDTO);
                continue;
            }

            $doublon = $this->checkDoublonEmailProspect($prospectDTO);

            if ($doublon) {
                $tab_doublon['nb']++;
                $tab_doublon['ligne'][] = $prospectDTO->email;
                continue;
            }

            $newProspect = (new Prospect())
                ->setPlateforme($prospectDTO->plateforme)
                ->setStatut($prospectDTO->statut)
                ->setActivite($prospectDTO->activite)
                ->setCreatedAt(new \DateTimeImmutable())
                ->setSociete($prospectDTO->societe)
                ->setNomDirigeant($prospectDTO->nom)
                ->setPrenomDirigeant($prospectDTO->prenom)
                ->setAdresse($prospectDTO->adresse)
                ->setVille($prospectDTO->ville)
                ->setCp($prospectDTO->cp)
                ->setTelephone($prospectDTO->telephone)
                ->setEmail($prospectDTO->email);

            $this->em->persist($newProspect);
            $nb_persistedProspects++;
        }

        if ($nb_persistedProspects >= 1) {
            $this->em->persist(
                (new ImportProspect())
                    ->setUser($userCommercial)
                    ->setNbProspect($nb_persistedProspects)
                    ->setCreatedAt(new \DateTimeImmutable())
            );
            $this->em->persist(
                (new SuiviStatutProspect())
                    ->setProspect($newProspect)
                    ->setUser($userCommercial)
                    ->setStatutProspect($newProspect->getStatut())
                    ->setCreatedAt(new \DateTimeImmutable())
            );
        }

        try {
            $this->em->flush();

            return [
                'success' => true,
                'nb_initial' => count($data),
                'nb_saved' => $nb_persistedProspects,
                'doublon' => $tab_doublon,
                'erreur_validation' => $tab_validation_error,
            ];
        } catch (\Exception $e) {
            return false;
        }

    }

    public function checkDoublonEmailProspect(ProspectDTO $newProspectDTO)
    {
        $prospectExist = $this->prospectRepository->findOneBy(['email' => $newProspectDTO->email]);
        if ($prospectExist && ($newProspectDTO->id != $prospectExist->getId())) {
            return true;
        } else {
            return false;
        }
    }

    public function editInfoProspect(Prospect $prospect, ProspectDTO $prospectDTO)
    {
        try {
            $this->em->persist(
                ($prospect)
                    ->setSociete($prospectDTO->societe)
                    ->setCrpcen($prospectDTO->crpcen)
                    ->setSiren($prospectDTO->siren)
                    ->setFormeJuridique($prospectDTO->forme_juridique)
                    ->setPlateforme($prospectDTO->plateforme)
                    ->setActivite($prospectDTO->activite)
                    ->setLogicielId($prospectDTO->logiciel)
                    ->setCivilite($prospectDTO->civilite)
                    ->setNomDirigeant($prospectDTO->nom)
                    ->setPrenomDirigeant($prospectDTO->prenom)
                    ->setTelephone($prospectDTO->telephone)
                    ->setEmail($prospectDTO->email)
                    ->setAdresse($prospectDTO->adresse)
                    ->setCp($prospectDTO->cp)
                    ->setVille($prospectDTO->ville)
                    ->setInformationsComplementaires($prospectDTO->informations_complementaires)
            );
            $this->em->flush();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function updateAlertesCommentairesRdv(Prospect $prospect, mixed $newIdEtude, $plateforme)
    {
        try{
            $alertes = $prospect->getAlertes();
            $commentaires = $prospect->getCommentaires();
            $rdv = $prospect->getRendezVouses();

            $alertes_migrees = 0;
            $commentaires_migres = 0;
            $rdv_migres = 0;

            foreach ($alertes as $alerte) {
                $alerte->setProspect(null);
                $alerte->setIdClient($newIdEtude);
                $alerte->setPlateformeClient($this->plateformeRepository->find($plateforme));
                $alertes_migrees ++;
            }

            foreach ($commentaires as $commentaire) {
                $commentaire->setProspect(null);
                $commentaire->setIdClient($newIdEtude);
                $commentaire->setPlateformeClient($this->plateformeRepository->find($plateforme));
                $commentaires_migres ++;
            }

            foreach ($rdv as $r) {
                $r->setProspect(null);
                $r->setIdClient($newIdEtude);
                $r->setPlateformeClient($this->plateformeRepository->find($plateforme));
                $rdv_migres ++;
            }

            $prospect->setDevenuClient(true);
            $prospect->setMasque(true);

            $this->em->flush();
            return ["success" => true, "alertes_migrees" => $alertes_migrees, "commentaires_migres" => $commentaires_migres, "rdv_migres" => $rdv_migres];
        }catch (\Exception $e){
            return ["error" => true, $e->getMessage()];
        }

    }
}