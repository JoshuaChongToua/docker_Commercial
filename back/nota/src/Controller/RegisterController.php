<?php

namespace App\Controller;

use App\Dto\PasswordDTO;
use App\Entity\Credit;
use App\Entity\Etude;
use App\Entity\ParametresCompte;
use App\Entity\User;
use App\Repository\EtudeRepository;
use App\Repository\FormeJuridiqueRepository;
use App\Repository\ParametresCompteRepository;
use App\Repository\UserRepository;

use App\Service\EmailingService;
use App\Validator\CustomPasswordStrengthEstimator;
use DateTime;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Lexik\Bundle\JWTAuthenticationBundle\Encoder\JWTEncoderInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Exception\JWTDecodeFailureException;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Constraints\PasswordStrengthValidator;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use function PHPUnit\Framework\throwException;

class RegisterController extends AbstractController
{
    public const NB_CREDITS_OFFERTS_PERIODE_ESSAI = 40;

    public function __construct(private UserPasswordHasherInterface $passwordHasher, private readonly MailerInterface $mailer, private readonly ParameterBagInterface $parameterBag, private EmailingService $emailingService, private ValidatorInterface $validator, private UserRepository $userRepo) {}

    /**
     * Ajoute un utilisateur
     *
     * @param Request $request
     * @param EntityManagerInterface $em
     * @param JWTEncoderInterface $encoder
     * @param UserRepository $userRepo
     * @return JsonResponse
     */
    #[Route('/register', name: 'app_register', methods: ['POST', 'GET'])]
    public function register(Request $request, EntityManagerInterface $em, JWTEncoderInterface $encoder, EtudeRepository $etudeRepo, FormeJuridiqueRepository $formeJuridiqueRepository): JsonResponse
    {
        $requete = json_decode($request->getContent(), true);

        $newUser = new User();
        $newEtude = new Etude();
        $newParam = new ParametresCompte();
        $credit = new Credit();

        $user = $requete['user'];
        $etude = $requete['etude'];
        $facturation = $requete['facturation'];
        $divers = $requete['divers'];

        $existUser = $this->userRepo->findOneBy(['email' => $user['email']['email']]);
        if ($existUser) {
            return new JsonResponse(['error' => 'Email déjà utilisé'], 400);
        }


        $etudeExist = $etudeRepo->findOneBy(['crpcen' => $etude['CRPCEN']]);


        // Attribut des valeurs User
        $currentRoles = $newUser->getRoles();
        if (!$etudeExist) {
            $currentRoles[] = 'ROLE_SUPER_ADMIN';
        }
        $newUser->setRoles(array_unique($currentRoles));

        $newUser->setCivilite($user['civilite_utilisateur']);
        $newUser->setNom($user['nom_utilisateur']);
        $newUser->setPrenom($user['prenom_utilisateur']);
        //voir pour ligne directe
        $newUser->setTelephone1($user['tel_fixe']);
        $newUser->setTelephone2($user['tel_mobile']);
        $newUser->setEmail($user['email']['email']);

        $passwordDTO = new PasswordDTO();
        $passwordDTO->password = $user['password']['password'];

        $violations = $this->validator->validate($passwordDTO);
        if(count($violations) > 0){
            return $this->json(["message" => "Mot de passe trop faible"], Response::HTTP_NOT_ACCEPTABLE);
        };

        $newUser->setPassword($this->passwordHasher->hashPassword($newUser, $user['password']['password']));



        // $newUser->setHoraires($divers['horaires_etude']);
        $newUser->setCreatedAt(new DateTimeImmutable());
        $newUser->setTokenActiveAccount($encoder->encode([
            'email' => $newUser->getEmail(),
            'exp' => (new DateTime('+ 20 minute'))->getTimestamp()
        ]));

        // Attribut des valeurs Etude
        if (!$etudeExist) {
            $newEtude->setCrpcen($etude['CRPCEN']);
            $newEtude->setSiren($etude['siren']);
            $newEtude->setSociete($etude['nom_etude']);
            $newEtude->setFormeJuridique($formeJuridiqueRepository->find($etude['forme_juridique']));
            $newEtude->setTelephone($etude['tel_etude']);
            $newEtude->setAdresse($etude['adresse_etude']);
            $newEtude->setCp($etude['cp_etude']);
            $newEtude->setVille($etude['ville_etude']);
            $newEtude->setCreatedAt(new DateTimeImmutable());
            //TODO VOIR POUR GROUPE ETUDE
            $credit->setEtude($newEtude)->setGroupeEtude(null)
                ->setSolde(RegisterController::NB_CREDITS_OFFERTS_PERIODE_ESSAI)
                ->setSoldeDernierAchat(RegisterController::NB_CREDITS_OFFERTS_PERIODE_ESSAI)
                ->setOffert(0);
            $newEtude->setCredit($credit);
            $newEtude->setPeriodeGratuiteErp(true);
            $newEtude->setDateFinPeriodeGratuiteErp((new DateTimeImmutable())->modify('+7 days'));
            $newEtude->setFacturationDifferente($facturation['facturation_differente']);
            $newEtude->setAdresseFacturation($etude['adresse_etude']);
            $newEtude->setCpFacturation($etude['cp_etude']);
            $newEtude->setVilleFacturation($etude['ville_etude']);
            if ($facturation['facturation_differente']) {
                $newEtude->setAdresseFacturation($facturation['adresse_facturation']);
                $newEtude->setCpFacturation($facturation['cp_facturation']);
                $newEtude->setVilleFacturation($facturation['ville_facturation']);
            }
            $newEtude->setPeriodeGratuiteUrba(true);
            $newEtude->setDateFinPeriodeGratuiteUrba((new \DateTime())->modify('+7 days'));
            $newEtude->setPackUrbaGratuitRestant(3);
            $newUser->setEtude($newEtude);
            $em->persist($newEtude);
        } else {
            $newUser->setEtude($etudeExist);
            $em->persist($etudeExist);
        }

        // Attribut des valeurs Paramètres Compte
        $newParam->setCompteValide(false);
        $newParam->setActif(false);
        $newParam->setJoindreGeorisques(false);
        $newParam->isAccordReceptionMail($divers["acceptation_alertes_mail"] == 'true' ? 1 : 0);
        $newParam->isAcceptationCgu($divers["acceptation_cgu"] == 'true' ? 1 : 0);
        // $newParam->setCommentConnaitreNru($divers["comment_connaitre_NRU"]);
        // $newParam->setCommentConnaitreNruPrecisionAutre($divers["comment_connaitre_NRU_precisions_autre"]);
        $newParam->setDoublonCrpcen(false);



        $etudeCrpcenAlredyexist = $etudeRepo->findByCrpcen($etude['CRPCEN']);
        $crpcen = $etudeCrpcenAlredyexist ? $etudeCrpcenAlredyexist[0]->getCrpcen() : '';

        if ($crpcen !== '') {
            $newParam->setCompteValide(false);
            $newParam->setCompteBloque(true);
            $newParam->setDoublonCrpcen(true);
        }

        try {
            $em->persist($newParam);
            $newUser->setParametresCompte($newParam);

            $em->persist($newEtude);
            $newUser->setEtude($newEtude);
            $em->persist($credit);
            $em->persist($newUser);

            $em->flush();
            $this->emailingService->sendMailActivateAccount($newUser);

            return new JsonResponse(['success' => 'Compte créé avec succès', 'crpcen' => $crpcen, 'token' => $newUser->getTokenActiveAccount()], Response::HTTP_OK);
        } catch (Exception $e) {
            return new JsonResponse(['message' => 'Erreur lors de l\'insertion', 'error' => $e->getMessage()], 500);
        }

    }

    /**
     * Envoi un mail avec un lien d'activation de compte
     *
     * @param Request $request
     * @param UserRepository $userRepository
     * @param JWTEncoderInterface $encoder
     * @param EntityManagerInterface $em
     * @return void
     */
    #[Route('/resend-mail', methods: ['POST'])]
    public function resendActivationLink(Request $request, UserRepository $userRepository, JWTEncoderInterface $encoder, EntityManagerInterface $em)
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['token'])) {
            return $this->json([
                'message' => 'Token not provided'
            ], Response::HTTP_BAD_REQUEST);
        }

        $user = $userRepository->findOneBy(['token_active_account' => $data['token']]);
        try {
            if ($user) {
                $user->setTokenActiveAccount($encoder->encode([
                    'email' => $user->getEmail(),
                    'exp' => (new DateTime('+ 20 minute'))->getTimestamp()
                ]));
                $em->persist($user);
                $em->flush();
                $this->emailingService->sendMailActivateAccount($user);

                return new JsonResponse(['success' => 'Un nouveau mail à bien été envoyé'], Response::HTTP_OK);
            } else {
                return new JsonResponse(['error' => 'Une erreur est survenue lors de la récupération de l\'utilisateur'], Response::HTTP_FORBIDDEN);
            }
        } catch (Exception $e) {
            return new JsonResponse(['error' => 'Une erreur est survenue lors de l\'envoi du nouveau mail'], Response::HTTP_FORBIDDEN);
        }
    }

    /**
     * Active le compte utilisateur
     *
     * @param Request $request
     * @param UserRepository $userRepository
     * @param ParametresCompteRepository $paramsCompteRepository
     * @param EntityManagerInterface $manager
     * @param JWTTokenManagerInterface $tokenManager
     * @param JWTEncoderInterface $tokenInterface
     * @return JsonResponse
     */
    #[Route('/activate-account')]
    public function activeAccount(Request $request, UserRepository $userRepository, ParametresCompteRepository $paramsCompteRepository, EntityManagerInterface $manager, JWTTokenManagerInterface $tokenManager, JWTEncoderInterface $tokenInterface): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['token'])) {
            return $this->json([
                'message' => 'Token not provided'
            ], Response::HTTP_BAD_REQUEST);
        }

        $user = $userRepository->findOneBy(['token_active_account' => $data['token']]);
        $user ? $params = $paramsCompteRepository->findOneBy(['id' => $user->getParametresCompte()]) : $params = null;
        try {
            if ($user && $params) {
                $tokenExp = $tokenManager->parse($data['token'])['exp'];

                if ($tokenExp > time()) {
                    $user->setTokenActiveAccount(null);
                    $params->setCompteValide(true);

                    $manager->persist($params);
                    $user->setParametresCompte($params);
                    $manager->persist($user);
                    $manager->flush();

                    return $this->json([
                        'message' => 'Compte activé avec succès'
                    ], Response::HTTP_OK);
                }
                return $this->json(['message' => 'Une erreur est survenue']);
            } else {
                return $this->json([
                    'message' => 'Le compte est déjà actif'
                ], Response::HTTP_FORBIDDEN);
            }
        } catch (JWTDecodeFailureException $e) {
            $user->setTokenActiveAccount($tokenInterface->encode([
                'email' => $user->getEmail(),
                'exp' => (new DateTime('+ 20 minute'))->getTimestamp()
            ]));

            $manager->persist($user);
            $manager->flush();

            $this->emailingService->sendMailActivateAccount($user);

            return $this->json([
                'message' => 'Lien expiré. Un nouveau lien vous a été envoyé'
            ], Response::HTTP_FORBIDDEN);
        }
    }

    /**
     * Ajoute un nouvel utilisateur à une étude et envoie un email pour réinitialiser le mot de passe.
     *
     * @param Request $request
     * @param EntityManagerInterface $em
     * @param JWTEncoderInterface $tokenInterface
     * @return JsonResponse
     */
    #[Route('/api/addNewUserToEtude', name: 'app_add_new_user_etude', methods: ['POST'])]
    public function newUserToEtude(Request $request, EntityManagerInterface $em, JWTEncoderInterface $tokenInterface)
    {
        $currentUser = $this->getUser();
        $data = json_decode($request->getContent(), true);

        $newUser = new User();
        $newParam = new ParametresCompte();
        $newUser->setNom($data['nom']);
        $newUser->setPrenom($data['prenom']);
        $newUser->setCivilite($data['civilite']);
        $newUser->setTelephone1($data['telephone_fixe']);
        $newUser->setTelephone2($data['telephone_mobile']);

        if($this->userRepo->findOneBy(['email' => $data['email']])) {
            return new JsonResponse(['message' => 'adresse email deja existante', 'success'=> false], Response::HTTP_CONFLICT);
        }
        $newUser->setEmail($data['email']['new_email']);

        $newUser->setPassword($this->passwordHasher->hashPassword($newUser, 'Password'));
        $currentRoles = $newUser->getRoles();
        $currentRoles[] = $data['role'];
        $newUser->setRoles(array_unique($currentRoles));
        $newUser->setEtude($currentUser->getEtude());
        $newUser->setCreatedAt(new DateTimeImmutable());

        $newUser->setTokenResetPassword($tokenInterface->encode([
            'email' => $newUser->getEmail(),
            'exp' => (new DateTime('+ 10 minute'))->getTimestamp()
        ]));

        $activateAccount = $tokenInterface->encode([
            'email' => $newUser->getEmail(),
            'exp' => (new DateTime('+ 20 minute'))->getTimestamp()
        ]);
        $newUser->setTokenActiveAccount($activateAccount);

        $newParam->setCompteValide(false);
        $newParam->setActif(false);
        $newParam->setJoindreGeorisques(false);
        $newParam->setAccordReceptionMail($data['divers']["acceptation_alertes_mail"] == 'true' ? 1 : 0);
        $newParam->setAcceptationCgu($data['divers']["acceptation_cgu"] == 'true' ? 1 : 0);

        $newParam->setDoublonCrpcen(false);

        try {
            $em->persist($newParam);
            $newUser->setParametresCompte($newParam);
            $em->persist($newUser);

            $em->flush();
            $this->emailingService->sendMailResetPassword($newUser, $activateAccount);

            return new JsonResponse(['message' => 'Compte créé avec succès','success'=>true], Response::HTTP_OK);
        } catch (Exception $e) {
            return new JsonResponse(['message' => 'Erreur lors de l\'insertion', 'error' => $e->getMessage()], 500);
        }
    }


    #[Route('/checkIfEmailExist', name: 'app_check_if_email_exist', methods: ['POST'])]
    public function checkIfEmailExist(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $email = $data['email'] ?? null;

        $existUser = $this->userRepo->findOneBy(['email' => $email]);

        if ($existUser) {
            return new JsonResponse(true, 200);
        }
        return new JsonResponse(false, 200);
    }

    #[Route('/getFormesJuridiques', name: 'app_get_formes_juridiques', methods: ['GET'])]
    public function getFormesJuridiques(FormeJuridiqueRepository $formeJuridiqueRepository){
        return $this->json($formeJuridiqueRepository->findAll(), Response::HTTP_OK, [], ["groups" => "liste_fj"]);
    }

}
