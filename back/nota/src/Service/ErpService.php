<?php

namespace App\Service;

use App\Controller\GenapiController;
use App\Entity\Credit;
use App\Entity\Erp;
use App\Entity\Etude;
use App\Entity\SuiviCredit;
use App\Events\ErpCreatedEvent;
use App\EventsSubscriber\ErpCreatedEventSubscriber;
use App\Repository\CommandeGenapiRepository;
use App\Entity\TypeCredit;
use App\Manager\CommandeGenapiManager;
use App\Entity\User;
use App\Repository\CreditRepository;
use App\Repository\ErpRepository;
use App\Repository\PasserelleRepository;
use App\Repository\TypeCreditRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints\Date;

class ErpService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ErpRepository $erpRepo,
        private ErpApiService $erpApi,
        private EmailingService $emailingService,
        private Tools $tools,
        private AwsService $awsService,
        private CreditRepository $creditRepo,
        private CommandeGenapiRepository $commandeGenapiRepo,
        private TypeCreditRepository $typeCreditRepo,
        private CommandeGenapiManager $commandeGenapi,
        private GenapiController $genapiController,
        private PdfGenerator $pdfGenerator,
        private ErpCreatedEventSubscriber $erpCreatedEventSubscriber,
    ) {}

    /**
     * Envoie les informations des commandes vers l'ERP.
     *
     * Cette méthode permet de parcourir les commandes fournies, de créer et
     * d'enregistrer une entité ERP associée pour chaque commande. Elle envoie
     * ensuite les informations au service API ERP. Si une réponse est reçue
     * de l'API, cela met à jour certaines informations dans l'entité ERP et
     * crée un enregistrement pour le suivi des crédits. Si un document
     * d'arpentage est présent dans la commande, il est traité et sauvegardé.
     *
     * @param array $commandes Liste des commandes à traiter, contenant pour
     *                         chacune des informations ERP associées et, si
     *                         disponible, un document d'arpentage.
     * @param User|null $user L'utilisateur courant effectuant l'opération,
     *                         utilisé pour associer son étude et des métadonnées.
     *
     * @return object|null|string     Retourne l'objet ERP final traité ou null si
     *                         aucune commande n'est traitée.
     */
    public function sendErp($commandes, $user)
    {
        foreach ($commandes as $commande) {
      
            $erp = new Erp();
             
            $erp->setUser($user)
                ->setEtude($user->getEtude())
                ->setType(2)
                ->setEtat(1)
                ->setCle('')
                ->setReferenceDossier($commande['informations_erp']['reference_dossier'])
                ->setNom($commande['informations_erp']['nom_prenom_vendeur'])
                ->setBeneficiaire($commande['informations_erp']['nom_prenom_acquereur'])
                ->setAdresse($commande['informations_erp']['adresse_bien'])
                ->setCp($commande['informations_erp']['code_postal'])
                ->setVille($commande['informations_erp']['ville'])
                ->setCodeInsee($commande['informations_erp']['insee'])
                ->setCreatedAt(new DateTimeImmutable())
                ->setCommentaire($commande['informations_erp']['commentaire']);

            $this->em->persist($erp);
            $this->em->flush();

            $retourApi = $this->erpApi->sendCommande($commande, $erp->getId(), $user);

            if ($retourApi) {
                $erp->setCle($retourApi);
                $this->em->flush();
                $this->checkSoldeCreditDemandeErp($user, $erp);
            }
            
            if ($commande['document_arpentage']) {

                 $this->saveFileArpentage($commande['document_arpentage'], $erp->getCle());
            
            }

            if (array_key_exists('numero_dossier_genapi', $commande['informations_erp']) && $commande['informations_erp']['numero_dossier_genapi']) {
                $this->commandeGenapi->addNewCommandeGenapi($commande,$erp);
            }
        }
        return $erp;

    }

    /**
     * Envoie les informations d'un ERP en ligne via une API.
     *
     * Cette méthode traite les informations d'ERP fournies, vérifie si une clé existe,
     * et décide de l'utilisation d'une passerelle pour communiquer avec l'API ERP.
     * Si l'ERP n'a pas de clé, un nouvel enregistrement d'ERP est créé avec les informations fournies,
     * et potentiellement envoyé via l'API en fonction des paramètres.
     *
     * @param object $erpEnLigne Contient les informations de l'ERP à envoyer.
     * @param User $user Utilisateur associé à cet ERP.
     * @param Erp $passerelleErp Indique si la passerelle doit être utilisée pour l'envoi.
     *
     * @return mixed Retourne la réponse de l'API ou l'ID de l'ERP créé si la passerelle est utilisée.
     */
    public function sendErpEnLigne($erpEnLigne, $user, $passerelleErp = null) {
        if (isset($erpEnLigne->cle))
        {
            if($passerelleErp)
            {
                $retourApi = $this->erpApi->erpEnLigne($erpEnLigne, $user, null, true);
                if ($retourApi) {
                    $passerelleErp->setCle($retourApi->CLE);
                    $this->em->persist($passerelleErp);
                    $this->em->flush();
                }
            } else
            {
                $retourApi = $this->erpApi->erpEnLigne($erpEnLigne, $user, $erpEnLigne->cle);
                $erp = $this->erpRepo->findOneBy(['cle' => $erpEnLigne->cle]);
                $erp->setCle($retourApi->CLE);
                $this->em->persist($erp);
                $this->em->flush();
            }
        } else
        {
            $erp = new Erp();
            $erp->setUser($user)
                ->setEtude($user->getEtude())
                ->setType(1)
                ->setEtat(1)
                ->setCle('')
                ->setNom('')
                ->setAdresse($erpEnLigne->informations_erp->adresse_bien)
                ->setCp($erpEnLigne->informations_erp->code_postal)
                ->setVille($erpEnLigne->informations_erp->ville)
                ->setCodeInsee($erpEnLigne->informations_erp->insee)
                ->setCreatedAt(new DateTimeImmutable());

            $this->em->persist($erp);
            $this->em->flush();

            if ($passerelleErp) {
                return $erp;
            }

            $retourApi = $this->erpApi->erpEnLigne($erpEnLigne, $user);

            if ($retourApi) {
                $erp->setCle($retourApi->CLE);
                $this->em->flush();
            }
        }
        return $retourApi;
    }

    /**
     * Met à jour l'ERP en ligne avec l'état et le type de commande spécifiés.
     *
     * @param string $cle La clé unique identifiant l'ERP en ligne.
     *
     * @return Erp|string|null Retourne true si la mise à jour est réussie, ou un message d'erreur en cas d'exception.
     */
    public function updateErpEnLigne($cle): Erp|string|null
    {
        try {
            $erpEnLigne = $this->erpRepo->findOneBy(['cle' => $cle]);
            $erpEnLigne->setEtat(2);
            $this->em->persist($erpEnLigne);
            $this->em->flush();

            return true;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Sauvegarde un ou plusieurs fichiers d'arpentage encodés en Base64 et les envoie à AWS après les avoir traités.
     *
     * @param array $fichierArpentage Tableau contenant les fichiers encodés en Base64 accompagnés de leurs noms.
     * @param string $cle Clé identifiant unique utilisée dans le chemin de stockage du fichier.
     * @param string $subfolder Chemin de sous-dossier dans lequel les fichiers doivent être sauvegardés (par défaut : "erp").
     *
     * @return void
     */
    public function saveFileArpentage(array $fichierArpentage, $cleRea, $subfolder = "erp")
    {

        $count=0;
        foreach ($fichierArpentage as $fichierBase64WithName) {
            list($fichierBase64, $filename) = explode('|filename=', $fichierBase64WithName);

            if (preg_match('/(^|\/)\.{1,2}(\/|$)/', $filename) ||
                str_contains($filename, "\0") ||
                str_contains($filename, ':') ||
                str_contains($filename, '//') ||
                preg_match('/[<>:"|?*]/', $filename)
            ) {
                throw new \RuntimeException("Nom de fichier invalide : " . $filename);
            }

            list(, $fichierBase64) = explode(',', $fichierBase64);
            $fileData = base64_decode($fichierBase64);

            $tempFilePath = sys_get_temp_dir() . '/' . $filename;
            file_put_contents($tempFilePath, $fileData);

            $uploadedFile = new UploadedFile(
                $tempFilePath,
                $filename='Arpentage'.$count.'.pdf',
                mime_content_type($tempFilePath),
                null,
                true
            );

           $uploadSuccess= $this->erpApi->sendFichierArpentage($uploadedFile,  $filename, $cleRea);
          
            if ($uploadSuccess) {
                unlink($tempFilePath);
                
            }
            $count ++;
        }
    }

    /**
     * Traite le retour ERP en mettant à jour l'état de la commande et en envoyant un e-mail de notification.
     * Envoie les fichiers de l'erp à genapi si l'erp est lié à genapi
     *
     * @param object|null $retour Objet contenant les informations du retour ERP, incluant une clé unique.
     * @return object|null Retourne l'objet commande ERP mis à jour ou null si aucun traitement n'est effectué.
     */
    public function retourErp($retour)
    {
        if ($retour && $retour->get('cle') !== null && $retour->get('cle') != '') {
            $commandeErp = $this->erpRepo->findOneBy(['cle' => $retour->get('cle')], ['id' => 'DESC']);
            $commandeErp->setGeneratedAt(new DateTimeImmutable())
                ->setEtat(3);
            $this->em->persist($commandeErp);
            $this->em->flush();
            if ($commandeErp->getType() == 2)
            {
                $this->emailingService->sendMailDemandeTraitee($commandeErp);
                $erpCreatedEvent = new ErpCreatedEvent($commandeErp);
                $this->erpCreatedEventSubscriber->onErpAvailable($erpCreatedEvent);
            }

            $dossierLink = $this->commandeGenapiRepo->findOneBy(['erp' => $commandeErp->getId()]);
            if ($dossierLink) {
                $sousDossierId = $dossierLink->getIdDossier();
                $user = $commandeErp->getUser();
                $tenantId = $user->getTenantId();
                $files = $this->erpApi->getErpFile($retour->get('cle'));
                $filesErp = [];
                $fileUrls = [];

                foreach ($files as $file) {
                    if ($file->TYPE == 'DOC' && $file->FORMAT == 'PDF')
                    {
                        $filesErp[] = $file;
                        $fileUrls[] = $file->URL;
                    }
                }

                $justif = $this->pdfGenerator->generateJustificatifErp($commandeErp);

                $filesUpload = $this->genapiController->uploadFiles($filesErp, $fileUrls, $sousDossierId, $tenantId, true, $justif);

                if (is_array($filesUpload))
                {
                    $dossierLink->setSentAt(new DateTimeImmutable());
                    $this->em->persist($dossierLink);
                    $this->em->flush();
                } else
                {
                    return $filesUpload;
                }
            }

            return $commandeErp;
        }
    }

    /**
     * Renouvelle un ERP en fonction de son type, des dates associées, et du crédit disponible.
     *
     * Cette méthode effectue les étapes suivantes :
     * - Contacte l'API ERP pour obtenir une nouvelle clé pour le renouvellement.
     * - Met à jour les informations de l'ancien ERP avec la nouvelle clé.
     * - Évalue les propriétés de l'ERP (type, dates) pour définir son état et compléter ses informations.
     * - Crée un nouvel ERP si nécessaire (dans certains cas de renouvellement spécifique).
     * - Met à jour les crédits de l'utilisateur si un nouvel ERP est créé.
     * - Crée un suivi de crédit lié au nouvel ERP.
     *
     * @param $erp L'ERP à renouveler.
     * @param User $user L'utilisateur réalisant l'opération.
     * @return array La clé ou les détails de retour obtenus de l'API ERP.
     * @throws \Exception
     */
    public function renouveler($erp, $user) {
        $cleRetour = $this->erpApi->renouveler($erp->getType(), $erp->getCle(), $user);

        $oldErp = $this->erpRepo->findOneBy(['cle' => $erp->getCle()]);

        if ($erp->getType() == 1 || ($erp->getType() == 2 && $erp->getDateMajPrefectorale() > $erp->getGeneratedAt()))
        {
            $oldErp->setCle($cleRetour);
            $oldErp->setGeneratedAt(new DateTimeImmutable())
                ->setDateRenouvellement(new DateTimeImmutable())
                ->setEtat(1);
        } else if ($erp->getType() == 2 && !$erp->getDateRenouvellementGratuit())
        {
            $oldErp->setCle($cleRetour);
            $oldErp->setDateRenouvellementGratuit(new DateTimeImmutable())
                ->setEtat(1);
        } else if($erp->getType() == 2 && $erp->getDateRenouvellementGratuit())
        {
            $oldErp->setDateRenouvellement(new DateTimeImmutable())
            ->setEtat(5);
            $newErp = new Erp();
            $newErp->setUser($user)
                ->setEtude($user->getEtude())
                ->setType($erp->getType())
                ->setEtat(1)
                ->setCle($cleRetour)
                ->setReferenceDossier($erp->getReferenceDossier())
                ->setNom($erp->getNom())
                ->setBeneficiaire($erp->getBeneficiaire())
                ->setAdresse($erp->getAdresse())
                ->setCp($erp->getCp())
                ->setVille($erp->getVille())
                ->setCodeInsee($erp->getCodeInsee())
                ->setCreatedAt(new DateTimeImmutable())
                ->setCommentaire($erp->getCommentaire());
            $this->em->persist($newErp);
            $this->checkSoldeCreditDemandeErp($user,$newErp);

        }

        $this->em->persist($oldErp);
        $this->em->flush();

        return $cleRetour;
    }

    public function checkSoldeCreditDemandeErp($user, $erp): void
    {
        $etude = $user->getEtude();
        $credit = $this->creditRepo->findOneBy(['etude' => $etude]);

        if ($this->checkEtudeHasAbonnementEnCours($etude)){
            $nouveauSolde = $credit->getSolde() - $erp->getType();
            $nb_credit = $erp->getType();
            $credit->setSolde($nouveauSolde);
            // Création du suivi de crédit
            $suiviCredit = new SuiviCredit();
            $suiviCredit->setEtude($etude);
            $suiviCredit->setNbCredit($nb_credit);
            $suiviCredit->setCreatedAt(new \DateTimeImmutable());
            $suiviCredit->setLibelle('Commande ERP');
            $suiviCredit->setTypeCredit($this->typeCredit("erp"));
            $suiviCredit->setErp($erp);
            // Enregistrement en base
            $this->em->persist($credit);
            $this->em->persist($suiviCredit);
            $this->em->flush();
        }

        else if ($this->typeCredit("erp") && $credit && $credit->getSolde() >= $erp->getType()) {
            // Mise à jour du solde
            $nouveauSolde = $credit->getSolde() - $erp->getType();
            $nb_credit = $erp->getType();
            $credit->setSolde($nouveauSolde);
            // Création du suivi de crédit
            $suiviCredit = new SuiviCredit();
            $suiviCredit->setEtude($etude);
            $suiviCredit->setNbCredit($nb_credit);
            $suiviCredit->setCreatedAt(new \DateTimeImmutable());
            $suiviCredit->setLibelle('Commande ERP');
            $suiviCredit->setTypeCredit($this->typeCredit("erp"));
            $suiviCredit->setErp($erp);
            // Enregistrement en base
            $this->em->persist($credit);
            $this->em->persist($suiviCredit);
            $this->em->flush();
        } else {
            throw new \Exception("solde insuffisant");
        }
    }

    private function typeCredit(string $cle)
    {
        return $this->typeCreditRepo->findOneBy(['libelle' => $cle]);
    }

    public function rembourser(Erp $erp) {

        $etude = $erp->getEtude();
        $credit = $this->creditRepo->findOneBy(['etude' => $etude]);
        if (!$credit) {
            throw new \Exception("Aucun crédit associé à l'étude.");
        }

        $erp->setEtat(4);
        $erp->setMasque(1);
        $nouveauSolde = $credit->getSolde() + $erp->getType();
        $nb_credit = $erp->getType();
        $credit->setSolde($nouveauSolde);

        $suiviCredit = new SuiviCredit();
        $suiviCredit->setEtude($etude);
        $suiviCredit->setNbCredit($nb_credit);
        $suiviCredit->setCreatedAt(new \DateTimeImmutable());
        $suiviCredit->setLibelle('Remboursement ERP');
        $suiviCredit->setTypeCredit($this->typeCredit("remboursement"));
        $suiviCredit->setErp($erp);

        $this->em->persist($erp);
        $this->em->persist($credit);
        $this->em->persist($suiviCredit);
        $this->em->flush();

    }

    public function miseAJourErp(Erp $erp)
    {
        $date_maj_prefectorale = new \DateTimeImmutable('now');
        $erp->setDateMajPrefectorale($date_maj_prefectorale);
        $this->em->persist($erp);
        $this->em->flush();
        return $this->typeCreditRepo->findOneBy(['libelle' => 'erp']);

    }

    public function checkEtudeHasAbonnementEnCours(Etude $etude): bool
    {
        foreach ($etude->getAbonnements() as $abo) {
            if (in_array($abo->getEtat(), [0, 1], true)) {
                return true;
            }
        }
        return false;
    }


}
