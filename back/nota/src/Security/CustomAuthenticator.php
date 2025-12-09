<?php

namespace App\Security;

use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\PasswordUpgradeBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

class CustomAuthenticator extends AbstractAuthenticator
{
    public function __construct(
        private UserProviderInterface $userProvider,
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher,
        private JWTTokenManagerInterface $jwtManager,
        private UserRepository $userRepository,
    ) {}

    /**
     *
     */
    public function supports(Request $request): ?bool
    {
        return $request->getPathInfo() === '/api/login_check' && $request->isMethod('POST');
    }

    /**
     * Authentifie un utilisateur en fonction des données fournies dans la requête.
     *
     * Cette méthode extrait les informations d'identification, charge l'utilisateur correspondant,
     * et valide son mot de passe. Si le mot de passe est encore hashé en SHA1, il est rehashé avec
     * un algorithme sécurisé et sauvegardé dans la base de données.
     *
     * En cas d'erreur, une exception d'authentification est levée :
     * - Si les champs "username" ou "password" sont absents.
     * - Si l'utilisateur n'est pas trouvé.
     * - Si le mot de passe fourni est incorrect.
     *
     * Une fois validé, un Passport est créé pour l'utilisateur, contenant les badges nécessaires
     * pour la validation future et l'éventuelle mise à jour du mot de passe.
     *
     * @param Request $request Requête contenant les données d'authentification (username et password).
     *
     * @throws AuthenticationException Si les données d'authentification sont invalides.
     *
     * @return Passport Passport valide permettant d'authentifier l'utilisateur.
     */
    public function authenticate(Request $request): Passport
    {
        $data = json_decode($request->getContent(), true);
        $email = $data['username'] ?? null;
        $plainPassword = $data['password'] ?? null;

        // Vérifier si les informations d'authentification sont valides
        if (null === $email || null === $plainPassword) {
            throw new AuthenticationException('Les champs "username" et "password" doivent être renseignés.');
        }

        // Chargement de l'utilisateur à partir de son email
        $user = $this->userProvider->loadUserByIdentifier($email);

        if (!$user) {
            throw new AuthenticationException('Bad credentials.');
        }

        // Vérifie si le mot de passe est en SHA1 et si le hash correspond
        if ($user instanceof UserInterface && $this->isSha1HashedPassword($user)) {
            if (sha1($plainPassword.'@ErnmtPr0.c0m') === $user->getPassword()) {
                // Rehash le mot de passe avec algo sécurisé
                $newHashedPassword = $this->passwordHasher->hashPassword($user, $plainPassword);
                $user->setPassword($newHashedPassword);

                // Sauvegarde le nouveau mot de passe dans la base de données
                $this->entityManager->persist($user);
                $this->entityManager->flush();
            } else {
                throw new AuthenticationException('Bad credentials.');
            }
        } else {
            // Vérification du mot de passe avec le PasswordHasher (pour les mots de passe non SHA1)
            if (!$this->passwordHasher->isPasswordValid($user, $plainPassword)) {
                throw new AuthenticationException('Bad credentials.');
            }
        }

        // Création du passport
        // Le UserBadge est une classe fournie par Symfony qui permet de vérifier l'identité de l'utilisateur
        // Le PasswordUpgradeBadge est une classe fournie par Symfony qui permet de mettre à jour le mot de passe de l'utilisateur
        return new SelfValidatingPassport(new UserBadge($email), [
            new PasswordUpgradeBadge($plainPassword, $this->userProvider)
        ]);
    }


    /**
     * Gère la réussite de l'authentification.
     *
     * @param Request $request La requête HTTP en cours.
     * @param AuthenticationException $exception L'exception liée à l'échec de l'authentification.
     *
     * @return Response|null|JsonResponse La réponse HTTP avec le message d'erreur et le code d'état 200 (Success).
     */
    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        $user = $token->getUser();
        $jwt = $this->jwtManager->create($user);

        $data = json_decode($request->getContent(), true);
        $email = $data['username'] ?? null;
        $u = $this->userRepository->findOneBy(["email" => $email]);
        $u->getParametresCompte()->setNbTentativesConnexion(0);
        $this->entityManager->flush();

        return new Response(
            json_encode([
                'message' => 'Authentication successful!',
                'token' => $jwt
            ]),
            200,
            ['Content-Type' => 'application/json']
        );
    }

    /**
     * Gère l'échec de l'authentification.
     *
     * @param Request $request La requête HTTP en cours.
     * @param AuthenticationException $exception L'exception liée à l'échec de l'authentification.
     *
     * @return Response|null La réponse HTTP avec le message d'erreur et le code d'état 401 (Unauthorized).
     */
    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        $data = json_decode($request->getContent(), true);
        $email = $data['username'] ?? null;

        $user = $this->userRepository->findOneBy(["email" => $email]);
        if (!$user) {
            return new JsonResponse($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        }

        $nb_tentatives_actuelles = $user->getParametresCompte()->getNbTentativesConnexion();
        $user->getParametresCompte()->setNbTentativesConnexion($nb_tentatives_actuelles + 1);
        $this->entityManager->flush();

        if($nb_tentatives_actuelles + 1 >= 3){
            $user->getParametresCompte()->setCompteBloque(true);
            $this->entityManager->flush();
            return new JsonResponse(["message" => "Votre compte est désormais bloqué", "nb_tentatives_connexion" => $user->getParametresCompte()->getNbTentativesConnexion()], Response::HTTP_UNAUTHORIZED);
        }

        return new JsonResponse(["message" => $exception->getMessage(), "nb_tentatives_connexion" => $user->getParametresCompte()->getNbTentativesConnexion()], Response::HTTP_UNAUTHORIZED);
    }

    /**
     * Vérifie si le mot de passe de l'utilisateur est hashé au format SHA-1.
     *
     * @param UserInterface $user L'utilisateur dont le mot de passe doit être vérifié.
     *
     * @return bool Retourne true si le mot de passe est au format SHA-1, sinon false.
     */
    private function isSha1HashedPassword(UserInterface $user): bool
    {
        return preg_match('/^[0-9a-f]{40}$/', $user->getPassword()) === 1;
    }
}
