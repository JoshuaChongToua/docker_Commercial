<?php

namespace App\Controller\commercial;

use App\Entity\Credit;
use App\Entity\Etude;
use App\Entity\ParametresCompte;
use App\Entity\User;
use App\Repository\EtudeRepository;
use App\Repository\FormeJuridiqueRepository;
use App\Repository\UserRepository;
use App\Service\EmailingService;
use App\Service\Tools;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Lexik\Bundle\JWTAuthenticationBundle\Encoder\JWTEncoderInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class GestionUsersEtudeController extends AbstractController
{
    public function __construct(
        private Tools $tools,
        private UserRepository $userRepository,
        private EmailingService $emailingService,
        private EtudeRepository $etudeRepository,
        private UserPasswordHasherInterface $passwordHasher,
        private FormeJuridiqueRepository $formeJuridiqueRepository,
    ) {}

    #[Route('/commercial/get-liste-users/{id}', name: 'app_commercial_get_liste_user_of_etude')]
    public function getListeUserOfEtude(Etude $etude, Request $request): Response
    {
        if (!$etude) {
            return $this->json('etude introuvable', 404);
        } else {
            return $this->json($etude->getUsers(), 200, [], ['groups' => 'commercial_gestion_user_etude']);
        }
    }

    #[Route('/commercial/edit-user/{id}', name: 'app_commercial_edit_utilisateur_etude')]
    public function editerUtilisateur(User $user, Request $request, EntityManagerInterface $em)
    {
        if (!$user) {
            return $this->json('utilisateur introuvable', 404);
        }
        $reponse = json_decode($request->getContent(), true);
        if ($reponse && !empty($reponse)) {
            try {
                if ($this->checkEmailDejaExistant($reponse['email'], $user->getId())) {
                    return $this->json('Un compte avec le même email existe déjà', 400);
                }
                ($user)->setEmail($reponse['email'])->setNom($reponse['nom'])->setPrenom($reponse['prenom'])->setRoles([$reponse['roles']]);
                $em->flush();
                return $this->json("modification effectuée", 200);
            } catch (Exception $e) {
                return $this->json($e->getMessage(), 500);
            }
        } else {
            return $this->json('données manquantes', 400);
        }
    }

    #[Route('/commercial/bloquer-debloquer-utilisateur/{id}', name: 'app_commercial_gestion_users_etude')]
    public function bloquerDebloquerUtilisateurs(User $user, Request $request, EntityManagerInterface $em): Response
    {

        if (!$user) {
            return $this->json('utilisateur introuvable', 404);
        }

        try {
            $paramCompte = $user->getParametresCompte();
            $compteBloque = $paramCompte->isCompteBloque();

            if ($compteBloque) {
                $paramCompte->setCompteBloque(false);
                $em->flush();
                return $this->json($user, 200, [], ['groups' => 'commercial_gestion_user_etude']);
            } else {
                $paramCompte->setCompteBloque(true);
                $em->flush();
                return $this->json($user, 200, [], ['groups' => 'commercial_gestion_user_etude']);
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function checkEmailDejaExistant($email, $userId)
    {

        $check = $this->userRepository->findBy(['email' => $email]);
        if ($check && !empty($check) && $check[0]->getId() != $userId) {
            return true;
        } else {
            return false;
        }
    }

    #[Route('/commercial/send-lien-reinitialisation-password-creation-client', name: 'app_commercial_send_lien_reinitialisation_mdp_creation_client')]
    public function sendLienReinitialisationPasswordCreationClient(Request $request, EntityManagerInterface $manager, JWTEncoderInterface $tokenInterface)
    {
        $data = json_decode($request->getContent(), true);
        $user = $this->userRepository->findOneBy(['email' => $data['email']]);
        if (!$user) {
            return $this->json('utilisateur introuvable', 404);
        } else {
            $user->setTokenResetPassword($tokenInterface->encode([
                'email' => $user->getEmail(),
                'exp' => (new \DateTime('+ 10 minute'))->getTimestamp()
            ]));

            try {
                $manager->persist($user);
                $manager->flush();
                $this->emailingService->sendMailResetPassword($user);
                return $this->json([
                    'message' => 'Un lien vous a été envoyé'
                ], Response::HTTP_OK);
            } catch (\Exception $e) {
                return $this->json([
                    'message' => $e->getMessage()
                ], Response::HTTP_FORBIDDEN);
            }
        }
    }
    
    #[Route('/commercial/send-lien-reinitialisation-password/{id}', name: 'app_commercial_send_lien_reinitialisation_mdp')]
    public function sendLienReinitialisationPassword(EntityManagerInterface $manager, JWTEncoderInterface $tokenInterface, int $id)
    {
       
        $user = $this->userRepository->findOneBy(['id' => $id]);
        if (!$user) {
            return $this->json('utilisateur introuvable', 404);
        } else {
            $user->setTokenResetPassword($tokenInterface->encode([
                'email' => $user->getEmail(),
                'exp' => (new \DateTime('+ 10 minute'))->getTimestamp()
            ]));

            try {
                $manager->persist($user);
                $manager->flush();
                $this->emailingService->sendMailResetPassword($user);
                return $this->json([
                    'message' => 'Un lien vous a été envoyé'
                ], Response::HTTP_OK);
            } catch (\Exception $e) {
                return $this->json([
                    'message' => $e->getMessage()
                ], Response::HTTP_FORBIDDEN);
            }
        }
    }

     #[Route('/commercial/recherche-etude', name: 'app_commercial_recherche_etude', methods: ['POST'])]
    public function rechercheEtude(Request $request)
    {
        $donnesDeRecherche = json_decode($request->getContent(), true);
        $etude = $this->etudeRepository->findOneBy(['crpcen' => $donnesDeRecherche]);
        if ($etude) {
            return $this->json($etude, 200, [], ['groups' => 'commercial_fiche_client']);
        }
        return $this->json('etude introuvable', 400);

    }

    public function checkEtudeDejaExistant($crpcen)
    {
        $check = $this->etudeRepository->findBy(['crpcen' => $crpcen]);
        if ($check && !empty($check)) {
            return true;
        } else {
            return false;
        }
    }

 
    #[Route('/commercial/ajout-client', name: 'app_commercial_ajout_client', methods: ['POST'])]
    public function ajoutClient(Request $request, EntityManagerInterface $em)
    {
        $donneesDuClient = json_decode($request->getContent(), true);
        if (!is_array($donneesDuClient)) {
            return $this->json(['error' => 'Invalid JSON format'], 400);
        }
        $etude = $this->etudeRepository->findOneBy(['id' => $donneesDuClient['etudeId']]);
        if ($this->userRepository->findOneBy(['email' => $donneesDuClient['email']])) {
            return $this->json('Erreur, un compte avec cet email existe', 400);
        }
        $paramCompte = new ParametresCompte();
        $paramCompte->setActif(true);
        $paramCompte->setJoindreGeorisques(true);
        $paramCompte->setCompteValide(true);
        $paramCompte->setDoublonCrpcen(false);

        $user = new User();
        $user->setParametresCompte($paramCompte);
        $user->setEtude($etude);
        $user->setEmail($donneesDuClient['email']);
        $user->setRoles($donneesDuClient['roles']);
        $user->setPassword($this->passwordHasher->hashPassword($user, "0000"));
        $user->setNom($donneesDuClient['nom']);
        $user->setPrenom($donneesDuClient['prenom']);
        $user->setCivilite($donneesDuClient['civilite']);
        $user->setCreatedAt(new \DateTimeImmutable());

        $em->persist($user);
        $em->persist($paramCompte);
        $em->flush();

        return $this->json($user, 200, [], ['groups' => 'commercial_fiche_client']);
    }


    #[Route('/commercial/create-client', name: 'app_commercial_create_client', methods: ['POST'])]
    public function createClientLiaison(Request $request, EntityManagerInterface $em)
    {
        $donneesDuClient = json_decode($request->getContent(), true);
        if (!is_array($donneesDuClient)) {
            return $this->json(['error' => 'Invalid JSON format'], 400);
        }
        $etude = $this->etudeRepository->findOneBy(['crpcen' => $donneesDuClient['crpcen']]);
        if ($this->userRepository->findOneBy(['email' => $donneesDuClient['email']])) {
            return $this->json('Erreur, un compte avec cet email existe', 400);
        }
        $paramCompte = new ParametresCompte();
        $paramCompte->setActif(true);
        $paramCompte->setJoindreGeorisques(true);
        $paramCompte->setCompteValide(true);
        $paramCompte->setDoublonCrpcen(false);

        $user = new User();
        $user->setParametresCompte($paramCompte);
        $user->setEtude($etude);
        $user->setEmail($donneesDuClient['email']);
        $user->setRoles($donneesDuClient['roles']);
        $user->setPassword($this->passwordHasher->hashPassword($user, "0000"));
        $user->setNom($donneesDuClient['nom']);
        $user->setPrenom($donneesDuClient['prenom']);
        $user->setCivilite($donneesDuClient['civilite']);
        $user->setCreatedAt(new \DateTimeImmutable());

        $em->persist($user);
        $em->persist($paramCompte);
        $em->flush();

        return $this->json($user, 200, [], ['groups' => 'commercial_fiche_client']);
    }

    #[Route('/commercial/create-etude-and-user', name: 'app_commercial_create_etude_and_user', methods: ['POST'])]
    public function createEtudeAndUser(Request $request, EntityManagerInterface $em)
    {
        $donneesEtude = json_decode($request->getContent(), true);
        if (!is_array($donneesEtude)) {
            return $this->json('Invalid JSON format', 400);
        }

        if ($this->checkEtudeDejaExistant($donneesEtude['crpcen'])) {
            return $this->json([
                'error' => true,
                'message' => 'Cette étude existe déjà',
                'field' => 'crpcen'
            ], 400);
        }

        if ($this->etudeRepository->findOneBy(['siren' => $donneesEtude['siren']])) {
            return $this->json([
                'error' => true,
                'message' => 'Le siren est déjà utilisé',
                'field' => 'siren'
            ], 400);
        }

        if ($this->userRepository->findOneBy(['email' => $donneesEtude['email']])) {
            return $this->json([
                'error' => true,
                'message' => 'Un compte avec cet email existe déjà',
                'field' => 'email'
            ], 400);
        }


        $etude = new Etude();
        $credit = (new Credit())->setEtude($etude)->setSolde(40)->setSoldeDernierAchat(40)->setOffert(0);

        $etude->setSociete($donneesEtude['societe']);
        $etude->setFormeJuridique($this->formeJuridiqueRepository->find($donneesEtude['forme_juridique']));
        $etude->setCrpcen($donneesEtude['crpcen']);
        $etude->setTelephone($donneesEtude['telephone']);
        $etude->setAdresse($donneesEtude['adresse']);
        $etude->setVille($donneesEtude['ville']);
        $etude->setCp($donneesEtude['cp']);
        $etude->setSiren($donneesEtude['siren']);
        $etude->setFacturationDifferente($donneesEtude['adresse_facturation_differente']);
        $etude->setAdresseFacturation(null ?? $donneesEtude['adresse_facturation']);
        $etude->setVilleFacturation(null ?? $donneesEtude['ville_facturation']);
        $etude->setCpFacturation(null ?? $donneesEtude['cp_facturation']);
        $etude->setCreatedAt(new \DateTimeImmutable());
        $etude->setPeriodeGratuiteErp(true);
        $etude->setDateFinPeriodeGratuiteErp((new \DateTimeImmutable())->modify('+7 days'));
        $etude->setPeriodeGratuiteUrba(false);
        $etude->setCredit($credit);

        $em->persist($credit);
        $em->persist($etude);
        $em->flush();


        $paramCompte = new ParametresCompte();
        $paramCompte->setActif(true);
        $paramCompte->setJoindreGeorisques(true);
        $paramCompte->setCompteValide(true);
        $paramCompte->setDoublonCrpcen(false);

        $user = new User();
        $user->setParametresCompte($paramCompte);
        $user->setEtude($etude);
        $user->setEmail($donneesEtude['email']);
        $user->setRoles($donneesEtude['roles']);
        $user->setPassword($this->passwordHasher->hashPassword($user, "0000"));
        $user->setNom($donneesEtude['nom']);
        $user->setPrenom($donneesEtude['prenom']);
        $user->setCivilite($donneesEtude['civilite']);
        $user->setCreatedAt(new \DateTimeImmutable());

        $em->persist($user);
        $em->persist($paramCompte);
        $em->flush();

        return $this->json($etude, 200, [], ['groups' => 'commercial_fiche_client']);
    }


    #[Route('/commercial/getAllEtudes', name: 'app_commercial_getAll_etude')]
    public function getAllEtudes()
    {
        $etudes = $this->etudeRepository->findAll();
        return $this->json($etudes, 200, [], ['groups' => 'commercial_fiche_client']);
    }
}
