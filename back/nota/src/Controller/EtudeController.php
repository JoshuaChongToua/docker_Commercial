<?php

namespace App\Controller;

use App\Dto\EtudeAddressDTO;
use App\Dto\EtudeAddressFacturationDTO;
use App\Dto\HoraireUpdateDTO;
use App\Entity\Etude;
use App\Manager\EtudeManager;
use App\Repository\TvaRepository;
use App\Manager\HoraireManager;
use App\Repository\UserRepository;
use App\Service\AwsService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class EtudeController extends AbstractController
{
    public function __construct(
        private EtudeManager               $etudeManager,
        private EtudeAddressDTO            $etudeAddressDTO,
        private EtudeAddressFacturationDTO $etudeAddressFacturationDTO,
        private LoggerInterface            $logger,
        private AwsService $awsService,
        private EntityManagerInterface $em
    ) {}


    /**
     * Récupère les informations d'une étude incluant les factures des deux dernières années.
     *
     * Cette méthode utilise l'identité de l'utilisateur connecté pour identifier l'étude à récupérer.
     * Les données retournées sont filtrées via les groupes de sérialisation pour inclure uniquement
     * les informations nécessaires concernant l'étude et ses factures récentes.
     *
     * @return \Symfony\Component\HttpFoundation\JsonResponse La réponse JSON contenant les informations de l'étude.
     */
    #[Route('/api/infosEtude', name: 'app_get_infos_etude', methods: ['GET'])]
    public function getInfosEtude()
    {
        $etude = $this->getUser()->getEtude();
        return $this->json($etude, 200, [], ['groups' => 'infos_etude']);
    }


    /**
     * Récupère la liste des utilisateurs associés à l'étude de l'utilisateur connecté.
     *
     * @param UserRepository $ur Le repository utilisateur pour interagir avec la base de données.
     *
     * @return \Symfony\Component\HttpFoundation\JsonResponse La liste des utilisateurs de l'étude au format JSON, avec les groupes de sérialisation spécifiés.
     */
    #[Route('/api/getListeUsersEtude', name: 'app_get_liste_users_etude', methods: ['GET'])]
    public function getListeUsersEtude(UserRepository $ur)
    {
        $idEtude = $this->getUser()->getEtude()->getId();
        $listeUsersEtude = $ur->findByEtudeId($idEtude, $this->getUser()->getId());

        return $this->json($listeUsersEtude, 200, [], ['groups' => 'users_etude']);
    }


    /**
     * Met à jour les informations d'une étude ainsi que les détails de facturation.
     *
     * Cette méthode traite une requête JSON pour mettre à jour les informations
     * d'une étude, incluant des champs tels que le nom, l'adresse, le téléphone,
     * la ville, et le code postal. Elle prend également en compte les informations
     * de facturation si elles diffèrent. En cas d'erreurs, elles sont enregistrées
     * dans le journal et une réponse avec des détails sur les erreurs est renvoyée.
     * Si tout est validé, une réponse de succès est renvoyée.
     *
     * @param Request $request La requête contenant les données à traiter.
     *
     * @return JsonResponse Une réponse JSON avec le statut de la mise à jour ou les erreurs rencontrées.
     */
    #[Route('/api/updateEtudeAccount', name: 'app_update_etude_account')]
    public function updateEtudeAccount(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $this->etudeAddressDTO->societe = $data['nom_etude'] ?? null;
        $this->etudeAddressDTO->adresse = $data['adresse_etude'] ?? null;
        $this->etudeAddressDTO->telephone = $data['tel_fixe_etude'] ?? null;
        $this->etudeAddressDTO->ville = $data['ville_etude'] ?? null;
        $this->etudeAddressDTO->cp = $data['cp_etude'] ?? null;

        $errors = [];

        $result = $this->etudeManager->updateEtudeAddress($this->getUser(), $this->etudeAddressDTO);
        if (isset($result['errors'])) {
            $errors = array_merge($errors, $result['errors']);
        }

        $this->etudeAddressFacturationDTO->facturation_differente = $data['facturation_differente'] ?? false;
        $this->etudeAddressFacturationDTO->adresse_facturation = $data['adresse_facturation'] ?? null;
        $this->etudeAddressFacturationDTO->ville_facturation = $data['ville_facturation'] ?? null;
        $this->etudeAddressFacturationDTO->cp_facturation = $data['cp_facturation'] ?? null;

        $result = $this->etudeManager->updateEtudeAddressFacturation($this->getUser(), $this->etudeAddressFacturationDTO);
        if (isset($result['errors'])) {
            $errors = array_merge($errors, $result['errors']);
        }


        if (!empty($errors)) {
            $this->logger->warning('Error DTO updating etude', ['errors' => $errors]);
            return $this->json(['errors' => $errors], 500);
        } else {
            return $this->json(['success' => 1], 200);
        }
    }

    /**
     * Gère l'ajout ou la mise à jour d'une nouvelle adresse de facturation pour l'étude associée à l'utilisateur actuel.
     *
     * Cette méthode récupère les données envoyées dans la requête, met à jour les informations de l'adresse
     * de facturation via le DTO correspondant, et transmet les données au gestionnaire d'étude pour
     * traitement. Si des erreurs surviennent, elles sont enregistrées dans les logs et retournées à l'appelant.
     *
     * @param Request $request Requête contenant les données de la nouvelle adresse de facturation.
     * @return JsonResponse Réponse JSON contenant soit les erreurs en cas d'échec, soit les détails de la mise à jour en cas de succès.
     */
    #[Route('/api/nouvelleAdresseFacturation', name: 'app_nouvelle_adresse_facturation', methods: ['POST'])]
    public function nouvelleAdresseFacturation(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $etude = $this->getUser()->getEtude();
        $this->etudeAddressFacturationDTO->facturation_differente = true;
        $this->etudeAddressFacturationDTO->adresse_facturation = $data['adresse'] ?? null;
        $this->etudeAddressFacturationDTO->ville_facturation = $data['ville'] ?? null;
        $this->etudeAddressFacturationDTO->cp_facturation = $data['code_postal'] ?? null;

        $result = $this->etudeManager->updateEtudeAddressFacturation($this->getUser(), $this->etudeAddressFacturationDTO);

        if (isset($result['errors'])) {
            $this->logger->warning('Error DTO updating etude ', ['errors' => $result['errors']]);
            return $this->json(['errors' => $result['errors']], 500);
        } else {
            return $this->json($result, 200);
        }
    }

    /**
     * Récupère le taux de TVA applicable au département de l'étude de l'utilisateur connecté.
     *
     * Cette méthode extrait le code postal (CP) de l'étude associée à l'utilisateur connecté
     * et en déduit le département. Elle interroge ensuite le dépôt TVA pour récupérer
     * le taux de TVA correspondant. En cas d'erreur ou si aucun taux n'est trouvé,
     * elle retourne un message JSON d'erreur.
     *
     * @param TvaRepository $tvaRepository Le dépôt permettant d'accéder aux données sur les taux de TVA.
     *
     * @return JsonResponse Le taux de TVA au format JSON en cas de succès,
     *                      ou un message JSON d'erreur en cas d'échec.
     */
    #[Route('/api/getTauxTva', name: 'app_nouvelle_adresse_facturation', methods: ['GET'])]
    public function getTauxTva(TvaRepository $tvaRepository)
    {
        $cpEtude = $this->getUser()->getEtude()->getCpFacturation();
        $depEtude = substr($cpEtude, 0, 2) == '97' ? substr($cpEtude, 0, 3) : substr($cpEtude, 0, 2);
        try {
            $tauxTva = $tvaRepository->findOneBy(['departement' => $depEtude])->getTaux();
            return $this->json($tauxTva, 200);
        } catch (\Exception $exception) {
            return $this->json(['message' => $exception->getMessage(), "success" => false], 500);
        }
    }

    /**
     * Met à jour les horaires pour l'utilisateur connecté.
     *
     * Cette méthode reçoit une requête contenant les données des horaires au format JSON.
     * Les horaires sont ensuite transférés vers une DTO (Data Transfer Object) avant d'être passés
     * au service de gestion des horaires pour traitement.
     *
     * @param Request $request La requête contenant les données des horaires.
     * @param HoraireManager $horaireManager Le service responsable de la mise à jour des horaires.
     * @param HoraireUpdateDTO $horaireUpdateDto Le DTO utilisé pour transférer les données.
     *
     * @return JsonResponse Une réponse JSON contenant les éventuelles erreurs ou le résultat de l'opération.
     */
    #[Route('/api/updateHoraires', name: 'app_update_horaires')]
    public function updateHoraire(Request $request, HoraireManager $horaireManager, HoraireUpdateDTO $horaireUpdateDto)
    {
        $data = json_decode($request->getContent(), true);

        $horaireUpdateDto->horaires = $data ?? null;

        $result = $horaireManager->updateHoraires($this->getUser(), $horaireUpdateDto);

        if (isset($result['errors'])) {
            return $this->json(['errors' => $result['errors']], 400);
        }

        return $this->json($result, 200);
    }

    /**
     * Récupère les informations sur la période d'essai urba pour l'utilisateur connecté.
     *
     * Cette méthode vérifie si l'utilisateur possède une étude associée, puis récupère
     * les détails de la période d'essai, y compris le nombre de pack urba gratuits restants,
     * l'état de la période gratuite et la date de fin de celle-ci.
     *
     * @return JsonResponse Une réponse JSON contenant les informations de la période gratuite
     *                      ou un message d'erreur si aucune étude n'est associée à l'utilisateur.
     */
    #[Route('/api/getInfoPeriodeGratuiteUrba', name: 'app_get_info_periode_gratuite_urba')]
    public function getInfoPeriodeGratuiteUrba(): JsonResponse
    {
        $etude = $this->getUser()->getEtude();

        if (!$etude) {
            return $this->json(['error' => 'Aucune étude associée à cet utilisateur'], 400);
        }

        $nombreUrba = $etude->getPackUrbaGratuitRestant();
        $periodeGratuite = $etude->getPeriodeGratuiteUrba();
        $dateFinPeriodeGratuite = $etude->getDateFinPeriodeGratuiteUrba();
        $dateActuelle = new \DateTime();

        $encoreEnPeriodeGratuite = $dateFinPeriodeGratuite && $dateActuelle < $dateFinPeriodeGratuite;
        if(!$dateFinPeriodeGratuite){
            $tempsRestant = 0;
        }else{
            $tempsRestant = $dateActuelle->diff($dateFinPeriodeGratuite)->days;
        }

        return $this->json([
            'en_periode_gratuite' => $encoreEnPeriodeGratuite,
            'periode_gratuite' => $periodeGratuite,
            'nombre_urba' => $nombreUrba,
            'temps_restant' => $tempsRestant,
            'date_fin_periode_gratuite' => $dateFinPeriodeGratuite,
        ]);
    }

    /**
     * Termine la période gratuite urba de l'utilisateur connecté.
     *
     * Cette méthode met à jour l'état de la période gratuite urba de l'utilisateur connecté.
     * Elle désactive la période gratuite (en définissant le champ `periode_gratuite_urba` à `false`)
     * et réinitialise le nombre de packs gratuits restants à 0. Les modifications sont ensuite persistées en base de données.
     *
     * @param EntityManagerInterface $em Le gestionnaire d'entités pour persister les modifications.
     *
     * @return JsonResponse La réponse JSON contenant un message indiquant que la période gratuite urba a été terminée.
     */
    #[Route('/api/endPeriodeGratuiteUrba', name: 'app_end_periode_gratuite_urba')]
    public function endPeriodeGratuiteUrba(EntityManagerInterface $em): JsonResponse
    {
        $etude = $this->getUser()->getEtude();
        $etude->setPeriodeGratuiteUrba(false);
        $etude->setPackUrbaGratuitRestant(0);
        $em->persist($etude);
        $em->flush();

        return $this->json(['message' => 'Période gratuite urba terminée'], 200);
    }


    #[Route('/api/endPeriodeGratuiteErp', name: 'app_terminer_periode_essai_erp', methods: ['GET'])]
    public function endPeriodeGratuiteErp(EntityManagerInterface $em)
    {
        $etude = $this->getUser()->getEtude();

        if(!$etude) {
            return $this->json('etude introuvable');
        }
        try{
            $etude->setPeriodeGratuiteErp(false);
            $etude->setDateFinPeriodeGratuiteErp(new \DateTime());
            $etude->getCredit()->setSolde(0);
            $em->flush();
            return $this->json([
                'success' => true,
                'message' => 'Période gratuite urba terminée'
            ],200);
        }catch (\Exception $exception){
            return $this->json(['message' => $exception->getMessage()], 500);
        }
    }

    #[Route('/api/newLogoEtude', name: 'app_upload_new_logo_etude', methods: ['POST'])]
    public function uploadNewLogoEtude(Request $request): JsonResponse{

        $etude = $this->getUser()->getEtude();

        $uploadedFile = $request->files->get('logo') ?? null;
        if (!$uploadedFile){
            return $this->json(["error" => true ,"message" => "une erreur est survenue avec le fichier"], \Symfony\Component\HttpFoundation\Response::HTTP_NO_CONTENT);
        }
        $fileExtension = (new File($uploadedFile))->guessExtension() ?? 'png';
        $path = "/logos_etude/etude_" . $etude->getId() . "/logo." . $fileExtension;

        try{
            $this->awsService->sendFileToAws($uploadedFile, $path);
            $etude->setLogoEtude($path);
            $this->em->flush();
            return $this->json(["success" => true, 'path' => $path]);
        }catch (\Exception $e){
            return $this->json(["error" => true, "message" => $e->getMessage()], 500);
        }
    }

    #[Route('/api/deleteLogoEtude', name: 'app_delete_logo_etude', methods: ['POST'])]
    public function deleteLogoEtude(): JsonResponse{

        $user = $this->getUser();
        $etude = $this->getUser()->getEtude();

        if (!in_array('ROLE_SUPER_ADMIN', $user->getRoles())) {
            return $this->json('Pas les droits nécessaires', 500);
        }

        if (!$etude){
            return $this->json('etude introuvable', 500);
        }

        if (!$etude->getLogoEtude()){
            return $this->json('Pas de logo etude', 500);
        }

        try{
            $etude->setLogoEtude(null);
            $this->em->flush();
            return $this->json(["success" => true]);
        }catch (\Exception $e){
            return $this->json(["error" => true, "message" => $e->getMessage()], 500);
        }
    }
}
