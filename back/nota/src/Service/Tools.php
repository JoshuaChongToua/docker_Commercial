<?php

namespace App\Service;

use App\Entity\User;
use App\Entity\Avoir;
use App\Entity\Etude;
use App\Entity\Facture;
use App\Repository\AvoirRepository;
use App\Repository\EtudeRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\GenNumAvoirRepository;
use App\Repository\ConversationRepository;
use App\Repository\GenNumFactureRepository;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class Tools
{
    public function __construct(
        private readonly ConversationRepository  $conversationRepository,
        private readonly EtudeRepository         $etudeRepository,
        private readonly EntityManagerInterface  $em,
        private readonly GenNumFactureRepository $genNumFactureRepository,
        private readonly GenNumAvoirRepository   $genNumAvoirRepository,
        private readonly AvoirRepository         $avoirRepository,
        private readonly HttpClientInterface     $httpClient
    )
    {
    }

    /**
     * Gère les erreurs de validation en extrayant les messages d'erreurs.
     *
     * @param array $errors Liste des erreurs de validation.
     *
     * @return array Retourne un tableau contenant les messages d'erreurs sous la clé 'errors',
     *               ou un tableau vide s'il n'y a pas d'erreurs.
     */
    public function handleValidationErrors($errors): array
    {
        if (count($errors) > 0) {
            $errorMessages = ['errors' => []];
            foreach ($errors as $error) {
                $errorMessages['errors'][] = $error->getMessage();
            }
            return $errorMessages;
        }
        return [];
    }

    /**
     * Vérifie si l'extension du fichier est autorisée.
     *
     * Cette méthode compare l'extension du fichier donné à une liste
     * d'extensions autorisées, et retourne 'true' si l'extension est
     * valide ou 'false' sinon.
     *
     * @param string $filename Nom du fichier à vérifier.
     * @return bool Retourne 'true' si l'extension est autorisée, sinon 'false'.
     */
    public function verifyExtensionFile(string $filename): bool
    {
        $allowed = array('png', 'jpg', 'jpeg', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar', '7z');
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        if (!in_array($ext, $allowed)) {
            return false;
        }
        return true;
    }

    /**
     * Génère le chemin d'accès pour une pièce jointe dans une messagerie.
     *
     * @param int $conversationId L'identifiant unique de la conversation.
     * @param int $messageId L'identifiant unique du message.
     * @param int $pieceJointeId L'identifiant unique de la pièce jointe.
     * @param string $extension L'extension du fichier.
     *
     * @return string Chemin d'accès complet au fichier.
     */
    public function createFilePathForMessagerie(int $conversationId, int $messageId, int $pieceJointeId, string $extension): string
    {
        $filePath = 'messagerie/' . $conversationId . '/' . $messageId . '/' . $pieceJointeId . '.' . $extension;

        return $filePath;
    }

    /**
     * Génère le chemin du fichier pour l'arpentage en fonction des paramètres fournis.
     *
     * @param string $cleUrba La clé urba utilisée pour organiser le chemin.
     * @param string $filename Le nom du fichier.
     * @param string $subfolder Le sous-dossier où le fichier sera placé.
     *
     * @return string Le chemin complet du fichier généré.
     */
    public function createFilePathForArpentage($cleUrba, $filename, $subfolder): string
    {
        $filePath = 'arpentage/' . $subfolder . '/' . $cleUrba . '/' . $filename;

        return $filePath;
    }

    /**
     * Génère le chemin du fichier pour le CUb en fonction des paramètres fournis.
     *
     * @param string $cleUrba La clé urba utilisée pour organiser le chemin.
     * @param string $filename Le nom du fichier.
     *
     * @return string Le chemin complet du fichier généré.
     */
    public function createFilePathForCubDoc($cleUrba, $filename): string
    {
        $filePath = 'cub/' . $cleUrba . '/' . $filename;

        return $filePath;
    }

    /**
     * Génère le chemin du fichier pour les documents optionnels du CUb en fonction des paramètres fournis.
     *
     * @param string $cleUrba La clé urba utilisée pour organiser le chemin.
     * @param string $filename Le nom du fichier.
     *
     * @return string Le chemin complet du fichier généré.
     */
    public function createFilePathForCubDocOptionnels($cleUrba, $filename): string
    {
        $filePath = 'cubOptionnels/' . $cleUrba . '/' . $filename;

        return $filePath;
    }

    /**
     * Vérifie si un utilisateur est associé à une conversation donnée.
     *
     * Cette méthode récupère une conversation en fonction de l'identifiant fourni
     * et vérifie si l'utilisateur spécifié est celui associé à cette conversation.
     *
     * @param User $user L'utilisateur à vérifier.
     * @param mixed $conversationId L'identifiant de la conversation.
     *
     * @return bool Renvoie true si l'utilisateur est associé à la conversation,
     *              false sinon ou si la conversation n'existe pas.
     */
    public function identifierConversationUser(User $user, $conversationId): bool
    {
        $conversation = $this->conversationRepository->findOneBy(['id' => $conversationId]);

        if (!$conversation) {
            return false;
        }

        if ($conversation->getUser() == $user) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Récupère l'utilisateur ayant le rôle de super administrateur pour une étude donnée.
     *
     * @param Etude $etude L'étude pour laquelle rechercher le super administrateur.
     *
     * @return User|null L'utilisateur avec le rôle de super administrateur, ou null si aucun trouvé.
     */
    public function getSuperAdminOfEtude(Etude $etude): User|null
    {
        $usersOfEtude = $etude->getUsers();
        foreach ($usersOfEtude as $user) {
            if (in_array('ROLE_SUPER_ADMIN', $user->getRoles())) {
                return $user;
            }
        }
        return null;
    }

    public function getSuperAdminOfEtudeById(int $idEtude): User|null
    {
        $etude = $this->etudeRepository->findOneBy(['id' => $idEtude]);
        $usersOfEtude = $etude->getUsers();
        foreach ($usersOfEtude as $user) {
            if (in_array('ROLE_SUPER_ADMIN', $user->getRoles())) {
                return $user;
            }
        }
        return null;
    }

    /**
     * Calcule le montant TTC (Toutes Taxes Comprises) en fonction du montant HT (Hors Taxes) et du taux de TVA.
     *
     * @param int $montantHT Le montant hors taxes.
     * @param float $tva Le taux de TVA en pourcentage.
     *
     * @return float Le montant TTC arrondi à deux décimales.
     */
    public function calculTTC(float $montantHT, float $tva)
    {
        return round($montantHT + ($montantHT * ($tva / 100)), 2);
    }

    /**
     * Génère un numéro de facture basé sur le type de facture et l'identifiant fourni.
     *
     * @param string $typeFact Le type de facture (par exemple, 'ABONNEMENT', 'URBANISME', 'PACK-URBANISME').
     * @param int $idFact L'identifiant unique de la facture.
     *
     * @return string Le numéro de facture généré sous la forme d'un préfixe spécifique au type, suivi de l'année, du mois, et de l'identifiant.
     */
    public function generateNumFacture(string $typeFact): string
    {
        switch (strtoupper($typeFact)) {
            case 'ABONNEMENT':
                $numFact = 'FANOT';
                break;
            case 'URBANISME':
                $numFact = 'FUNOT';
                break;
            case 'PACK-URBANISME':
                $numFact = 'FUPNOT';
                break;
            default:
                $numFact = 'FPNOT';
                break;
        }
        $newFactId = $this->genNumFactureRepository->findNumFacture();
        $numFact .= date('Y') . date('m') . '-' . $newFactId;
        return $numFact;
    }

    /**
     * Récupère le département d'étude à partir du code postal de facturation.
     *
     * Cette méthode extrait le département d'étude en fonction du code postal
     * de facturation fourni par l'objet Etude. Si le code postal commence par "97",
     * les trois premiers caractères sont utilisés comme département. Sinon, les
     * deux premiers caractères sont utilisés.
     *
     * @param Etude $etude L'objet Etude contenant le code postal de facturation.
     *
     * @return string Le département d'étude extrait du code postal.
     */
    public function getCpDepartementEtude(Etude $etude)
    {
        $cpEtude = $etude->getCpFacturation();
        $depEtude = substr($cpEtude, 0, 2) == '97' ? substr($cpEtude, 0, 3) : substr($cpEtude, 0, 2);

        return $depEtude;
    }

    /**
     * Nettoie une chaîne de caractères en supprimant tous les caractères non alphanumériques.
     *
     * @param string $value La chaîne de caractères à nettoyer.
     *
     * @return array|string|null Retourne la chaîne nettoyée, ou null en cas d'échec.
     */
    public function cleanString(string $value): array|string|null
    {
        return preg_replace('/[^a-zA-Z0-9]/', '', $value);
    }

    /**
     * Génère un numéro d'avoir.
     * @return string Le numéro de l'avoir généré sous la forme d'un préfixe spécifique au type, suivi de l'année, du mois, et de l'identifiant.
     */
    public function generateNumAvoir(string $prefixe): string
    {

        $newAvoirId = $this->genNumAvoirRepository->findNumAvoir();
        $avoir = $prefixe . date('Y') . date('m') . '-' . $newAvoirId;
        return $avoir;
    }


    /**
     * @param Facture $facture
     * @param EntityManagerInterface $entityManager
     * @return Avoir
     */
    public function genererAvoir(Facture $facture, EntityManagerInterface $entityManager): Avoir
    {
        $avoirExistant = $this->avoirRepository->findOneBy(['facture' => $facture]);
        if ($avoirExistant) {
            $facture->setEtat(4);
            return $avoirExistant;
        }
        $type_facture = $facture->getType();
        $prefix = match ($type_facture) {
            'ABONNEMENT' => 'AVUNOT',
            'PACK-URBANISME' => 'AVUPNOT',
            default => '',
        };

        $typeAvoir = $facture->getType();

        $facture->setEtat(4);
        $export_sage = 0;
        $avoir = new Avoir();
        $numero_avoir = $this->generateNumAvoir($prefix);
        $avoir->setNumero($numero_avoir);
        $avoir->setMontantHT($facture->getMontantHT());
        $avoir->setMontantTTC($facture->getMontantTTC());
        $avoir->setMontantResiduel($facture->getMontantHT());
        $avoir->setCreatedAt(new \DateTimeImmutable());
        $avoir->setType($typeAvoir);
        $avoir->setEtude($facture->getEtude());
        $avoir->setExportSage($export_sage);
        $avoir->setFacture($facture);
        $avoir->setEtat(0);
        $entityManager->persist($avoir);
        return $avoir;
    }

    public function calculPUJustificatif(Facture $lastFacture)
    {
        $prixHT = $lastFacture->getOffre() != null ? $lastFacture->getOffre()->getPrixHT() : $lastFacture->getPrestation()->getPrixHT();
        $nbCredits = $lastFacture->getOffre() != null ? $lastFacture->getOffre()->getNbCredit() : $lastFacture->getPrestation()->getNbCredits();

        return ($nbCredits > 0) ? round($prixHT / $nbCredits, 3) : 0;
    }

    public function getParcellesERP($cle)
    {
        $query = $this->httpClient->request('GET', 'https://ernmtapi.media-immo.fr/tools/downloadParcelles-String-' . $cle . '.json');
        return json_decode($query->getContent(), true);
    }
}
