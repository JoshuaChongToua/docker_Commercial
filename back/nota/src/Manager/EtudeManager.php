<?php

namespace App\Manager;

use App\Controller\RegisterController;
use App\Dto\EtudeAddressDTO;
use App\Dto\EtudeAddressFacturationDTO;
use App\Entity\Credit;
use App\Entity\Etude;
use App\Entity\ParametresCompte;
use App\Entity\User;
use App\Repository\EtudeRepository;
use App\Repository\FormeJuridiqueRepository;
use App\Repository\LogicielRepository;
use App\Repository\UserRepository;
use App\Service\EmailingService;
use App\Service\Tools;
use DateTime;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Lexik\Bundle\JWTAuthenticationBundle\Encoder\JWTEncoderInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class EtudeManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private ValidatorInterface $validator,
        private LoggerInterface $logger,
        private Tools $tools,
        private LogicielRepository $logicielRepository,
        private EtudeRepository $etudeRepository,
        private UserRepository $userRepository,
        private FormeJuridiqueRepository $formeJuridiqueRepository,
        private JWTEncoderInterface $tokenInterface,
        private EmailingService $emailingService,
    ) {}

    /**
     * Met à jour l'adresse d'étude pour un utilisateur donné.
     *
     * Cette méthode valide les données fournies via l'objet EtudeAddressDTO.
     * Si des erreurs de validation sont détectées, elles sont gérées et retournées.
     * En cas de succès, les informations de l'étude sont mises à jour et persistées dans la base de données.
     * En cas d'échec (exception), une erreur est loguée et un message d'erreur est retourné.
     *
     * @param User $user L'utilisateur pour lequel l'adresse d'étude doit être mise à jour.
     * @param EtudeAddressDTO $etudeAddressDTO DTO contenant les nouvelles informations d'adresse d'étude.
     *
     * @return array Résultat de l'opération contenant soit un indicateur de succès, soit une erreur.
     */
    public function updateEtudeAddress(User $user, EtudeAddressDTO $etudeAddressDTO)
    {
        $errors = $this->validator->validate($etudeAddressDTO);
        $validationResult = $this->tools->handleValidationErrors($errors);

        if ($validationResult) {
            return $validationResult;
        }

        try {
            $etude = $user->getEtude();
            $etude->setSociete($etudeAddressDTO->societe);
            $etude->setTelephone($etudeAddressDTO->telephone);
            $etude->setAdresse($etudeAddressDTO->adresse);
            $etude->setVille($etudeAddressDTO->ville);
            $etude->setCp($etudeAddressDTO->cp);

            $this->em->flush();
            $this->logger->info('Etude address updated', ['user_id' => $user->getId()]);
            return ['success' => 1];
        } catch (Exception $e) {
            $this->logger->error('Error updating etude address', ['user_id' => $user->getId(), 'error' => $e->getMessage()]);
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Met à jour les informations de facturation d'une étude associée à un utilisateur.
     *
     * Valide les données fournies dans l'objet DTO et applique les modifications à l'objet
     * Etude si les validations sont réussies. Gère les cas de facturation différenciée
     * et génère les logs correspondants en cas de succès ou d'erreur.
     *
     * @param User $user L'utilisateur associé à l'étude à mettre à jour.
     * @param EtudeAddressFacturationDTO $etudeAddressFacturationDTO Les données de facturation à appliquer.
     *
     * @return array Retourne un tableau contenant soit une clé `success` en cas de succès, soit une clé `error` en cas de problème avec le message d'erreur associé.
     */
    public function updateEtudeAddressFacturation(User $user, EtudeAddressFacturationDTO $etudeAddressFacturationDTO): array
    {
        $errors = $this->validator->validate($etudeAddressFacturationDTO);
        $validationResult = $this->tools->handleValidationErrors($errors);

        if ($validationResult) {
            return $validationResult;
        }

        try {
            $etude = $user->getEtude();
            if ($etudeAddressFacturationDTO->facturation_differente) {
                $etude->setFacturationDifferente($etudeAddressFacturationDTO->facturation_differente);
                $etude->setAdresseFacturation($etudeAddressFacturationDTO->adresse_facturation);
                $etude->setVilleFacturation($etudeAddressFacturationDTO->ville_facturation);
                $etude->setCpFacturation($etudeAddressFacturationDTO->cp_facturation);
            } else {
                $etude->setFacturationDifferente(false);
                $etude->setAdresseFacturation(null);
                $etude->setVilleFacturation(null);
                $etude->setCpFacturation(null);
            }

            $this->em->flush();
            $this->logger->info('Etude address facturation updated', ['user_id' => $user->getId()]);
            return ['success' => 1];
        } catch (Exception $e) {
            $this->logger->error('Error etude address facturation updated', ['user_id' => $user->getId(), 'error' => $e->getMessage()]);
            return ['error' => $e->getMessage()];
        }
    }

    public function transformToClient(mixed $data)
    {
        $newUser = new User();
        $newParam = new ParametresCompte();
        $credit = new Credit();
        $newEtude = new Etude();

        if ($this->checkDoublonEmail($data['email']) || $this->checkDoublonCrpcen($data['crpcen'])) {
            return ["error" => true, "message" => "doublon détécté"];
        }

        try{
            $newEtude
                ->setCrpcen($data['crpcen'])
                ->setSociete($data['societe'])
                ->setSiren($data['siren'])
                ->setFormeJuridique($this->formeJuridiqueRepository->find($data['forme_juridique']))
                ->setAdresse($data['adresse'])
                ->setVille($data['ville'])
                ->setCp($data['cp'])
                ->setTelephone($data['telephone'])
                ->setLogiciel(isset($data['logiciel']['id']) ? $this->logicielRepository->find($data['logiciel']['id']) : null)
                ->setFacturationDifferente(false)
                ->setCreatedAt(new DateTimeImmutable())
                ->setPeriodeGratuiteErp(true)
                ->setDateFinPeriodeGratuiteErp((new DateTimeImmutable())->modify('+7 days'))
                ->setPeriodeGratuiteUrba(true)
                ->setDateFinPeriodeGratuiteUrba((new \DateTime())->modify('+7 days'))
                ->setPackUrbaGratuitRestant(3);


            $this->em->persist($newEtude);

            $newParam
                ->setCompteValide(false)
                ->setCompteBloque(false)
                ->setActif(false)
                ->setJoindreGeorisques(false)
                ->setDoublonCrpcen(false);

            $this->em->persist($newParam);

            $newUser
                ->setEtude($newEtude)
                ->setEmail($data['email'])
                ->setNom($data['nom'])
                ->setPrenom($data['prenom'])
                ->setCivilite($data['civilite'])
                ->setRoles(['ROLE_SUPER_ADMIN'])
                ->setPassword(password_hash('@completementIntrouvable@', PASSWORD_DEFAULT))
                ->setParametresCompte($newParam)
                ->setCreatedAt(new DateTimeImmutable())
                ->setTokenResetPassword($this->tokenInterface->encode([
                'email' => $newUser->getEmail(),
                'exp' => (new DateTime('+ 60 minute'))->getTimestamp()
            ]));

            $this->em->persist($newUser);
            
            $credit
                ->setEtude($newEtude)
                ->setGroupeEtude(null)
                ->setSolde(RegisterController::NB_CREDITS_OFFERTS_PERIODE_ESSAI)
                ->setSoldeDernierAchat(RegisterController::NB_CREDITS_OFFERTS_PERIODE_ESSAI)
                ->setOffert(0);

            $this->em->persist($credit);

            $this->em->flush();
            $this->emailingService->sendMailResetPassword($newUser);
            return ['success' => true, 'id_etude' => $newEtude->getId()];
        }catch (Exception $e){
            return ['error' => true, 'message' => $e->getMessage()];
        }

    }

    public function checkDoublonCrpcen($crpcen)
    {
        if($this->etudeRepository->findOneBy(['crpcen' => $crpcen])){
            return true;
        }else {
            return false;
        }
    }

    public function checkDoublonEmail($email){

        if ($this->userRepository->findOneBy(['email' => $email])) {
            return true;
        }else{
            return false;
        }
    }
}
