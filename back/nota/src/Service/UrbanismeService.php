<?php

namespace App\Service;

use App\Controller\GenapiController;
use App\Entity\CommandeGenapi;
use App\Entity\Facture;
use App\Entity\PackUrba;
use App\Entity\Passerelle;
use App\Entity\Prestation;
use App\Entity\Urbanisme;
use App\Events\UrbaCreatedEvent;
use App\EventsSubscriber\UrbaCreatedEventSubscriber;
use App\Manager\CommandeGenapiManager;
use App\Repository\CommandeGenapiRepository;
use App\Repository\PasserelleRepository;
use App\Repository\PiecesUrbanismeRepository;
use App\Repository\PrestationRepository;
use App\Repository\TvaRepository;
use App\Repository\UrbanismeRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use ZipArchive;
use Symfony\Component\HttpFoundation\File\File;


class UrbanismeService
{
    public function __construct(
        private PiecesUrbanismeRepository $piecesUrbaRepo,
        private PrestationRepository $prestation,
        private TvaRepository $tvaRepo,
        private EntityManagerInterface $em,
        private NruApiService $nruApi,
        private MairieUrbaApiService $cuApi,
        private CertifApiService $certifApi,
        private UrbanismeRepository $urbaRepo,
        private EmailingService $emailingService,
        private HttpClientInterface $httpClient,
        private AwsService $awsService,
        private Tools $tools,
        private CommandeGenapiManager $commandeGenapiManager,
        private CommandeGenapiRepository $commandeGenapiRepo,
        private GenapiController $genapiController,
        private PasserelleRepository $passerelleRepository,
        private CommandeGenapiManager $commandeGenapi,
        private UrbaCreatedEventSubscriber $urbaCreatedEventSubscriber,
    ) {}

    /**
     * Gère l'envoi des commandes d'urbanisme et la génération associée.
     *
     * Cette méthode effectue les opérations suivantes :
     * - Identification des commandes de type pack urbanisme.
     * - Création et association des factures à leurs commandes.
     * - Gestion des commandes de pièces urbanismes individuelles.
     * - Communication avec différentes API pour transmettre les commandes.
     * - Sauvegarde des éventuels fichiers associés aux commandes.
     *
     * @param array $commandes Liste des commandes d'urbanisme à traiter.
     * @param UserInterface $user Utilisateur effectuant les commandes et portant les informations nécessaires.
     *
     * @return Urbanisme Retourne le dernier objet créé dans le processus de traitement des commandes.
     *
     * @throws Exception En cas d'erreur lors de la création d'entités ou de la communication avec une API tierce.
     */
    public function sendUrba($commandes, $user)
    {

      

        $packUrba = null;
        $moyen_paiement =  $user->getEtude()->getContratUrbanisme()->getMoyenPaiement();
        $periodeGratuiteUrba = $user->getEtude()->getPeriodeGratuiteUrba();
        $etude = $user->getEtude();
        foreach ($commandes as $commande) {
            if ($commande['pieces_ou_pack'] == 'pack-urba') {
                $prestation = $this->prestation->findOneBy(['id' => '18']);
                $puHT = $prestation->getPrixHT();
                $tva = $this->tvaRepo->findByCodePostal($user->getEtude()->getCpFacturation())->getTaux();
                $puTTC = $puHT + ($puHT * $tva / 100);

                $packUrba = new PackUrba();
                if (!$periodeGratuiteUrba) {
                    $facture = new Facture();
                    $facture->setMoyenPaiement($moyen_paiement)
                        ->setNumero($this->tools->generateNumFacture('PACK-URBANISME'))
                        ->setPaye(0)
                        ->setMontantHT($puHT)
                        ->setMontantTTC($puTTC)
                        ->setExportSage(0)
                        ->setCreatedAt(new DateTimeImmutable())
                        ->setEtude($user->getEtude())
                        ->setEtat(0)
                        ->setPrestation($prestation)
                        ->setType('PACK-URBANISME')
                        ->setDateEcheance(new DateTimeImmutable());


                    $this->em->persist($facture);
                    $packUrba->setFacture($facture);
                }
                $packUrba->setEtat(1);

                $this->em->persist($packUrba);
                $this->em->flush();
            }

            if ($periodeGratuiteUrba) {
                $etude->setPackUrbaGratuitRestant($etude->getPackUrbaGratuitRestant() - 1);
                $this->em->persist($etude);
                $this->em->flush();
            }

            foreach ($commande['pieces_urbanismes'] as $type => $select) {
                if ($select == false) {
                    continue;
                }

                if ($type == 'cu') {
                    $type = $select;
                }
                $piecesUrba = $this->piecesUrbaRepo->findOneBy(['acronyme' => $type]);

                $urbanisme = new Urbanisme();
                $urbanisme->setUser($user)
                    ->setFacture($facture ?? null)
                    ->setPackUrba($packUrba)
                    ->setEtude($user->getEtude())
                    ->setType($piecesUrba->getId())
                    ->setEtat(-1)
                    ->setCle('')
                    ->setCreatedAt(new DateTimeImmutable())
                    ->setCp($commande['informations_urbanisme']['code_postal'])
                    ->setVille($commande['informations_urbanisme']['ville'])
                    ->setAdresse($commande['informations_urbanisme']['adresse_bien'])
                    ->setAcquereur($commande['informations_urbanisme']['nom_prenom_acquereur'])
                    ->setVendeur($commande['informations_urbanisme']['nom_prenom_vendeur'])
                    ->setGeneratedAt(null)
                    ->setReferenceDossier($commande['informations_urbanisme']['reference_dossier'])
                    ->setCommentaire($commande['informations_urbanisme']['commentaire'])
                ;

                $this->em->persist($urbanisme);
                $this->em->flush();

                $commande['c_u_b']['cu3']=[];
                $commande['c_u_b']['fichierAdd']=[];

                if ($type == 'cub') {
                    if (key_exists('c_u_b', $commande) && $commande['c_u_b']['cu3_doc']) {

                        foreach ($commande['c_u_b']['cu3_doc'] as $base64string) {
                           
                            [$data, $meta] = explode('|filename=', $base64string);
                            $filename = $meta ?: uniqid('upload_');
                            $binaryData = base64_decode(explode(',', $data)[1]);
                            $tmpPath = sys_get_temp_dir() . '/' . $filename; 
                            file_put_contents($tmpPath, $binaryData);
                           
                            $commande['c_u_b']['cu3'][] =['name'=> 'cu3','contents' => fopen($tmpPath,'r'), 'filename' =>$filename ];   
                         
                               
                        }
                    }
                    if (key_exists('c_u_b', $commande) && $commande['c_u_b']['cu3_doc_optionnels']) {
                        
                        foreach ($commande['c_u_b']['cu3_doc_optionnels'] as $base64string) {
                           
                            [$data, $meta] = explode('|filename=', $base64string);
                            $filename = $meta ?: uniqid('upload_');
                            $binaryData = base64_decode(explode(',', $data)[1]);
                            $tmpPath = sys_get_temp_dir() . '/' . $filename;
                            file_put_contents($tmpPath, $binaryData);
                            
                            $commande['c_u_b']['fichierAdd'][] =['name'=> 'fichierAdd','contents' => fopen($tmpPath,'r'), 'filename' =>$filename ];
                       
                        }
                    }
                }

             
                if ($type == 'nru'){

                    if($commande['fichier_arpentage']){
                        $count=0;
                         foreach ($commande['fichier_arpentage'] as $base64string) {
                           
                            [$data, $meta] = explode('|filename=', $base64string);
                            $filename = $meta ?: uniqid('upload_');
                            $binaryData = base64_decode(explode(',', $data)[1]);
                            $tmpPath = sys_get_temp_dir() . '/' . $filename;
                            file_put_contents($tmpPath, $binaryData);

                            
                             $commande['fichierArpentage_0_'.$count] =['name'=> 'fichierAdd','contents' => fopen($tmpPath,'r'), 'filename' =>$filename ];
                            
                             $count++;
                               
                        }
                     
                    }
                   
                }

                switch ($type) {
                    case 'cua':
                    case 'cub':
                        $retourApi = $this->cuApi->sendCu($commande, $urbanisme->getId(), $user->getId(), $select);


                        break;
                    case 'nru':
                    case 'dpc':
                        $retourApi = $this->nruApi->sendNru($commande, $urbanisme->getId(), $user->getId(), $type);

                        break;
                    case 'ca':
                    case 'cc':
                    case 'chnps':
                    case 'cn':
                        $retourApi = $this->certifApi->sendCertif($commande, $urbanisme->getId(), $user, $type);

                        break;
                }

                if ($retourApi) {
                    $urbanisme->setCle($retourApi);
                    $urbanisme->setEtat(1);
                    $this->em->flush();

                    if (array_key_exists('numero_dossier_genapi', $commande['informations_urbanisme']) && $commande['informations_urbanisme']['numero_dossier_genapi']) {
                        $this->commandeGenapi->addNewCommandeGenapi($commande, $urbanisme);
                    }
                }
            }
        }

        return $urbanisme;
    }

    /**
     * Traite le retour d'une demande urba.
     *
     * Cette méthode gère la mise à jour de l'état de la demande urba avec la date de génération,
     * persistante dans la base de données. Elle ajuste également les informations concernant
     * les paiements (HT, TTC, TVA, gratuité) et, dans le cas d'une période gratuite, génère une facture.
     * Enfin, elle envoie un email informant que la demande a été traitée.
     * Envoie les fichiers de l'urba à genapi si l'urba est lié à genapi
     *
     * @param object $retour L'objet contenant les informations de retour de la demande.
     * @return object|string||null Retourne la demande urba mise à jour ou null si les conditions ne sont pas remplies.
     */
    public function retourUrba($retour)
    {
        if ($retour && $retour->get('cle') !== null && $retour->get('cle') != '') {
            $demandeUrba = $this->urbaRepo->findOneBy(['cle' => $retour->get('cle')]);

            if ($retour->get('etat') !== null) {
                $demandeUrba->setEtat($retour->get('etat'));
            } else {
                $demandeUrba->setEtat(3);
                $demandeUrba->setGeneratedAt(new DateTimeImmutable());
            }

            if ($retour->get('tacite') !== null && $retour->get('tacite') == 1) {
                $demandeUrba->setEtat(9);
            }

            $user = $demandeUrba->getUser();
            $moyen_paiement = $user->getEtude()->getContratUrbanisme()->getMoyenPaiement();

            $piecesUrba = $this->piecesUrbaRepo->findOneBy(['id' => $demandeUrba->getType()]);

            $puHT = $piecesUrba->getPUHT();
            $tva = $this->tvaRepo->findByCodePostal($user->getEtude()->getCpFacturation())->getTaux();
            $puTTC = $puHT + ($puHT * $tva / 100);

            $gratuit = $user->getEtude()->getDateFinPeriodeGratuiteUrba() > new DateTimeImmutable() && $user->getEtude()->getPackUrbaGratuitRestant() > 0;

            if (!$gratuit && !$demandeUrba->getPackUrba() && !$retour->get('tacite')) {
                $prestation = $this->prestation->findOneBy(['id' => $piecesUrba->getPrestation()->getId()]);
                $facture = new Facture();
                $facture->setMoyenPaiement($moyen_paiement)
                    ->setNumero($this->tools->generateNumFacture('URBANISME'))
                    ->setPaye(0)
                    ->setMontantHT($puHT)
                    ->setEtat(0)
                    ->setMontantTTC($puTTC)
                    ->setExportSage(0)
                    ->setCreatedAt(new DateTimeImmutable())
                    ->setEtude($user->getEtude())
                    ->setType('URBANISME')
                    ->setDateEcheance($facture->getCreatedAt()->modify('+2 months'))
                    ->setPrestation($prestation);

                $this->em->persist($facture);
                $this->em->flush();
                $demandeUrba->setFacture($facture);
            }

            $this->em->persist($demandeUrba);
            $this->em->flush();

            $dossierLink = $this->commandeGenapiRepo->findOneBy(['urbanisme' => $demandeUrba->getId()]);
            if ($dossierLink) {
                $file = [];
                $sousDossierId = $dossierLink->getIdDossier();
                $user = $demandeUrba->getUser();
                $tenantId = $user->getTenantId();
                $file[] = $this->getPdf($demandeUrba);
                $filesUpload = $this->genapiController->uploadFiles($file, [$demandeUrba], $sousDossierId, $tenantId, true);
                if (is_array($filesUpload)) {
                    $dossierLink->setSentAt(new DateTimeImmutable());
                    $this->em->persist($dossierLink);
                    $this->em->flush();
                } else {
                    return $filesUpload;
                }
            }

            if ($demandeUrba->getPasserelle() && $demandeUrba->getPasserelle()->getSignatureAlias()) {
                $pdfUrba = $this->getPdf($demandeUrba);
                $piecesEcrites = $this->getPdf($demandeUrba, true);
                $url = $_ENV['SIGNATURE_URL'] . $demandeUrba->getPasserelle()->getSignatureAlias() . '/update-demande-nru';

                $type = match ($demandeUrba->getType()) {
                    1 => 'CUA',
                    2 => 'CUB',
                    3 => 'NRU',
                    4 => 'DPC',
                    6 => 'CA',
                    7 => 'CC',
                    8 => 'CN',
                    9 => 'CHNPS',
                };

                $values = [
                    "cleDemande" => $demandeUrba->getPasserelle()->getToken(),
                    "idSignature" => intval($demandeUrba->getPasserelle()->getSignatureId()),
                    "typeDemande" => $type,
                    "etape" => intval($demandeUrba->getEtat()),
                    "fichierUrbaPDF" =>  base64_encode($pdfUrba),
                    "fichierUrbaPEPDF" => $piecesEcrites ? base64_encode($piecesEcrites) : null,
                    "fichierJustifUrbaPDF" => null,
                ];

                try {
                    $this->httpClient->request('POST', $url, ['json' => $values]);
                    $passerelle = $this->passerelleRepository->find($demandeUrba->getPasserelle()->getId());
                    $passerelle->setSentAt(new DateTimeImmutable());
                    $this->em->persist($passerelle);
                    $this->em->flush();
                } catch (\Exception $e) {
                    return $e->getMessage();
                }
            }

            if (!in_array($demandeUrba->getType(), [1, 2])) {
                $this->emailingService->sendMailDemandeTraitee($demandeUrba);
                $urbaCreatedEvent = new UrbaCreatedEvent($demandeUrba);
                $this->urbaCreatedEventSubscriber->onUrbaAvailable($urbaCreatedEvent);
            }
            return $demandeUrba;
        }
    }

    /**
     * Génère et retourne un PDF en fonction du type de demande.
     *
     * @param object $demande Objet contenant les informations de la demande,
     *                        incluant un attribut 'type' pour déterminer le type de PDF
     *                        et un attribut 'cle' requis pour la génération du PDF.
     *
     * @return mixed Retourne le fichier PDF correspondant au type et à la clé de la demande.
     */
    public function getPdf($demande, $piecesEcrites = false)
    {
        switch ($demande->type ?? $demande->getType()) {
            case 1:
            case 2:
                return $this->cuApi->getPdf($demande->cle ?? $demande->getCle());
            case 3:
                if ($piecesEcrites) {
                    return $this->nruApi->getPdf('NRUPE', $demande->cle ?? $demande->getCle());
                }
                return $this->nruApi->getPdf('NRU', $demande->cle ?? $demande->getCle());
            case 4:
                return $this->nruApi->getPdf('DPC', $demande->cle ?? $demande->getCle());
            case 6:
                return $this->certifApi->getPdf('CA', $demande->cle ?? $demande->getCle());
            case 7:
                return $this->certifApi->getPdf('CC', $demande->cle ?? $demande->getCle());
            case 8:
                return $this->certifApi->getPdf('CN', $demande->cle ?? $demande->getCle());
            case 9:
                return $this->certifApi->getPdf('CHNPS', $demande->cle ?? $demande->getCle());
        }
    }

    /**
     * Génère un fichier ZIP contenant un fichier PDF en fonction des informations de la demande fournie.
     *
     * @param object $demande Objet contenant les informations nécessaires pour générer le fichier PDF.
     *
     * @return string Contenu du fichier ZIP généré.
     *
     * @throws \Exception Si une erreur survient lors de la création du fichier ZIP.
     */
    public function getZip($demande)
    {
        $zip = new ZipArchive();
        $zipFilePath = tempnam(sys_get_temp_dir(), 'zip');
        $pdfFilePath = tempnam(sys_get_temp_dir(), 'nru');
        $pdf = $this->getPdf($demande);

        // Ouvrir ou créer l'archive ZIP
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            $zip->addFromString($demande->adresse . '.pdf', $pdf);
            $zip->close();
        } else {
            throw new \Exception('Erreur lors de la création du fichier ZIP.');
        }

        unlink($pdfFilePath);
        return file_get_contents($zipFilePath);
    }

    /**
     * Sauvegarde un fichier d'arpentage après traitement et l'envoie sur AWS.
     *
     * @param array $fichierArpentage Tableau contenant des fichiers en Base64 avec leurs noms associés.
     * @param string $cle Clé utilisée pour définir le chemin ou le contexte de sauvegarde du fichier.
     * @param string $subfolder Sous-dossier où le fichier sera enregistré (par défaut "urba").
     *
     * @return void
     *
     * Le processus effectue les étapes suivantes :
     * - Sépare la partie Base64 du nom de fichier.
     * - Décode le fichier Base64 et le sauvegarde temporairement.
     * - Crée un objet UploadedFile afin de faciliter l'envoi vers AWS.
     * - Génère le chemin ou l'emplacement de destination sur AWS.
     * - Envoie le fichier vers AWS en utilisant le service approprié.
     * - Supprime les fichiers temporaires après un envoi réussi.
     */
    public function saveFileArpentage(array $fichierArpentage, $cle, $subfolder = "urba")
    {
        // if (isset($commande['fichier_arpentage'])) {
        foreach ($fichierArpentage as $fichierBase64WithName) {
            // Séparer la partie Base64 du nom du fichier
            list($fichierBase64, $filename) = explode('|filename=', $fichierBase64WithName);

            // Décoder le fichier Base64
            list(, $fichierBase64) = explode(',', $fichierBase64);
            $fileData = base64_decode($fichierBase64);

            // Sauvegarder temporairement le fichier dans un répertoire temporaire
            $tempFilePath = sys_get_temp_dir() . '/' . $filename;
            file_put_contents($tempFilePath, $fileData);

            // Créer un objet UploadedFile pour l'envoi à AWS
            $uploadedFile = new UploadedFile(
                $tempFilePath,
                $filename,
                mime_content_type($tempFilePath),
                null,
                true
            );

            $filePath = $this->tools->createFilePathForArpentage($cle, $filename, $subfolder);

            // Spécifiez les chemins ou dossiers où vous voulez stocker le fichier sur AWS
            $paths = [$filename => $filePath];

            // Envoyer le fichier à AWS
            $uploadSuccess = $this->awsService->sendFileToAws($uploadedFile, $paths);

            if ($uploadSuccess) {
                // Supprimer le fichier temporaire après l'envoi
                unlink($tempFilePath);
            }
        }
        // }
    }


    /**
     * Sauvegarde les fichiers CUB codés en Base64 sur AWS après les avoir temporairement stockés en local.
     *
     * @param array $cubDoc Tableau contenant les fichiers en Base64 accompagnés de leurs noms sous la forme "base64|filename=nomDuFichier".
     * @param string $cle Clé utilisée pour générer le chemin du fichier sur AWS.
     *
     * @return void
     */
    public function saveFileCub(array $cubDoc, $cle)
    {
        $cu3 = [];
        foreach ($cubDoc as $fichierBase64WithName) {
            // Séparer la partie Base64 du nom du fichier
            list($fichierBase64, $filename) = explode('|filename=', $fichierBase64WithName);

            // Décoder le fichier Base64
            list(, $fichierBase64) = explode(',', $fichierBase64);
            $fileData = base64_decode($fichierBase64);

            // Sauvegarder temporairement le fichier dans un répertoire temporaire
            $tempFilePath = sys_get_temp_dir() . '/' . $filename;
            file_put_contents($tempFilePath, $fileData);

            // Créer un objet UploadedFile pour l'envoi à AWS
            $uploadedFile = new UploadedFile(
                $tempFilePath,
                $filename,
                mime_content_type($tempFilePath),
                null,
                true
            );

            $filePath = $this->tools->createFilePathForCubDoc($cle, $filename);

            // Spécifiez les chemins ou dossiers où vous voulez stocker le fichier sur AWS
            $paths = [$filename => $filePath];

            // Envoyer le fichier à AWS
            $uploadSuccess = $this->awsService->sendFileToAws($uploadedFile, $paths);

            if ($uploadSuccess) {
                // Supprimer le fichier temporaire après l'envoi
                unlink($tempFilePath);
            }
            $cu3[] = [
                'name' => $filename,
                'tmp_name' => $tempFilePath,
            ];
        }
        return $cu3;
    }

    /**
     * Sauvegarde et envoie une liste de fichiers optionnels CUB vers AWS.
     *
     * Cette méthode prend une liste de fichiers encodés en base64 avec leur nom associé,
     * les décode, les enregistre temporairement sur le serveur, puis les envoie vers
     * AWS après avoir généré leurs chemins cibles respectifs. Les fichiers temporaires
     * sont supprimés si l'envoi vers AWS est réussi.
     *
     * @param array $cubDocOptionnels Liste de paires base64|filename représentant les fichiers à sauvegarder.
     * @param string $cle Clé utilisée pour générer les chemins de destination des fichiers.
     */
    public function saveFileCubOptionnels(array $cubDocOptionnels, $cle)
    {
        foreach ($cubDocOptionnels as $fichierBase64WithName) {
            // Séparer la partie Base64 du nom du fichier
            list($fichierBase64, $filename) = explode('|filename=', $fichierBase64WithName);

            // Décoder le fichier Base64
            list(, $fichierBase64) = explode(',', $fichierBase64);
            $fileData = base64_decode($fichierBase64);

            // Sauvegarder temporairement le fichier dans un répertoire temporaire
            $tempFilePath = sys_get_temp_dir() . '/' . $filename;
            file_put_contents($tempFilePath, $fileData);

            // Créer un objet UploadedFile pour l'envoi à AWS
            $uploadedFile = new UploadedFile(
                $tempFilePath,
                $filename,
                mime_content_type($tempFilePath),
                null,
                true
            );

            $filePath = $this->tools->createFilePathForCubDocOptionnels($cle, $filename);

            // Spécifiez les chemins ou dossiers où vous voulez stocker le fichier sur AWS
            $paths = [$filename => $filePath];

            // Envoyer le fichier à AWS
            $uploadSuccess = $this->awsService->sendFileToAws($uploadedFile, $paths);

            if ($uploadSuccess) {
                // Supprimer le fichier temporaire après l'envoi
                unlink($tempFilePath);
            }
        }
    }
}
