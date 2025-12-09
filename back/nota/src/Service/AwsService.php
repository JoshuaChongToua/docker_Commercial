<?php

namespace App\Service;


use Aws\S3\Exception\S3Exception;
use Aws\S3\S3Client;
use Psr\Log\LoggerInterface;
use League\Flysystem\FilesystemOperator;
use App\Repository\PieceJointeRepository;
use League\Flysystem\FilesystemException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class AwsService
{
    public function __construct(
        private S3Client              $s3Client,
        private FilesystemOperator    $s3_storage,
        private LoggerInterface       $logger,
        private PieceJointeRepository $pieceJointeRepository,
    ) {}

    /**
     * Créer un objet S3Client pour la connexion à AWS S3
     */
    private function newS3Client(string $region, string $key, string $secret, string $endpoint): S3Client
    {
        return new S3Client([
            'version' => 'latest',
            'region' => $region,
            'credentials' => ['key' => $key, 'secret' => $secret],
            'endpoint' => $endpoint,
            'http' => ['verify' => false],
            'ACL' => 'public-read',
        ]);
    }

    /**
     * Récupérer un fichier depuis AWS S3 avec l'objet S3Client pour la connexion
     */
    public function getFileInAwsBucket(string $path, string $filename): Response|bool
    {
        $this->s3Client = $this->newS3Client(
            $_ENV['AWS_S3_REGION'],
            $_ENV['AWS_S3_KEY'],
            $_ENV['AWS_S3_SECRET'],
            $_ENV['AWS_S3_ENDPOINT']
        );

        try {
            // Valider les entrées
            if (empty($path) || empty($filename)) {
                throw new \InvalidArgumentException('Invalid path or filename provided.');
            }

            // Crée une requête pré-signée pour le téléchargement
            $command = $this->s3Client->getCommand('GetObject', [
                'Bucket' => $_ENV['AWS_S3_BUCKET'],
                'Key' => $path,
            ]);

            // Génère l'URL pré-signée (expire dans 1 heure)
            $request = $this->s3Client->createPresignedRequest($command, '+60 minutes');
            $presignedUrl = (string)$request->getUri();

            // Télécharger le fichier depuis l'URL pré-signée
            $fileContent = file_get_contents($presignedUrl);

            if ($fileContent === false) {
                $this->logger->error('Failed to retrieve the file from AWS S3.');
                return false;
            }

            // Retourner le fichier sous forme de réponse
            return new Response($fileContent, 200, [
                'Content-Type' => 'application/octet-stream',
                'Content-Disposition' => sprintf('attachment; filename="%s"', $filename),
            ]);
        } catch (\InvalidArgumentException $e) {
            $this->logger->error('Invalid argument: ' . $e->getMessage());
            return false;
        } catch (\Aws\Exception\AwsException $e) {
            $this->logger->error('AWS S3 error: ' . $e->getAwsErrorMessage());
            return false;
        } catch (\Exception $e) {
            $this->logger->error('Error while getting file from AWS S3: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupérer un fichier depuis AWS S3 avec l'objet S3Client pour la connexion
     * et renvoyer une URL pré-signée pour le téléchargement.
     *
     * @param string $path Le chemin du fichier dans le bucket S3.
     * @return JsonResponse|bool L'URL pré-signée pour le téléchargement ou false en cas d'erreur.
     * @throws \InvalidArgumentException Si le chemin ou le nom de fichier est invalide.
     * @throws \Aws\Exception\AwsException En cas d'erreur lors de la connexion à AWS S3.
     * @throws \Exception En cas d'erreur générale.
     */
    public function getFileInAwsBucketWithPathToRetrieveSignedUrl($path): JsonResponse |bool
    {
        $this->s3Client = $this->newS3Client(
            $_ENV['AWS_S3_REGION'],
            $_ENV['AWS_S3_KEY'],
            $_ENV['AWS_S3_SECRET'],
            $_ENV['AWS_S3_ENDPOINT']
        );

        try {
            // Valider les entrées
            if (empty($path)) {
                throw new \InvalidArgumentException('Invalid path or filename provided.');
            }

            // Teste existence du fichier sans le télécharger, lève une s3execption si le fichier n'existe pas
            $this->s3Client->headObject([
                'Bucket' => $_ENV['AWS_S3_BUCKET'],
                'Key' => $path,
            ]);

            // Crée une requête pré-signée pour le téléchargement
            $command = $this->s3Client->getCommand('GetObject', [
                'Bucket' => $_ENV['AWS_S3_BUCKET'],
                'Key' => $path,
            ]);

            // Génère l'URL pré-signée (expire dans 1 heure)
            $request = $this->s3Client->createPresignedRequest($command, '+60 minutes');
            $presignedUrl = (string)$request->getUri();

            return new JsonResponse(['url' => $presignedUrl]);
        } catch (S3Exception $e) {
            if ($e->getAwsErrorCode() === 'NoSuchKey') {
                return new JsonResponse(['error' => 'Fichier introuvable dans le bucket S3.'], 404);
            }
            return new JsonResponse(['error' => 'Erreur AWS: ' . $e->getAwsErrorMessage()], 404);
        } catch (\InvalidArgumentException $e) {
            $this->logger->error('Invalid argument: ' . $e->getMessage());
            return false;
        } catch (\Aws\Exception\AwsException $e) {
            $this->logger->error('AWS S3 error: ' . $e->getAwsErrorMessage());
            return false;
        } catch (\Exception $e) {
            $this->logger->error('Error while getting file from AWS S3: ' . $e->getMessage());
            return false;
        }
    }


    /**
     * Récupérer un fichier spécifique depuis AWS S3 en utilisant les identifiants de conversation, message, et fichier.
     *
     * @param mixed $conversationId Identifiant de la conversation.
     * @param mixed $messageId Identifiant du message.
     * @param mixed $filenameId Identifiant du fichier.
     * @param mixed $fileExtention Extension du fichier.
     *
     * @return Response Réponse contenant le fichier ou une erreur en cas de paramètres manquants.
     */
    public function getFileSinceAwsBucket($conversationId, $messageId, $filenameId, $fileExtention): Response
    {
        if ($conversationId == null || $messageId == null || $filenameId == null || $fileExtention == null) {
            $this->logger->error('Missing parameters in awsService');
            return new JsonResponse(['error' => 'Missing parameters'], 400);
        } else {
            $path = $this->pieceJointeRepository->find($filenameId)->getFichier();
            $filenameId = $filenameId . '.' . $fileExtention;
            return $this->getFileInAwsBucket($path, $filenameId);
        }
    }

    // public function downloadFactureFromAWS($etudeId, $factureId)
    // {
    //     if ($etudeId == null || $factureId == null) {
    //         $this->logger->error('Missing parameters in awsService');
    //         return new JsonResponse(['error' => 'Missing parameters'], 400);
    //     } else {
    //         $path = 'factures/etude_' . $etudeId . '/fact_' . $factureId . '.pdf';
    //         $filename = 'fact_' . $factureId . '.pdf';
    //         return $this->getFileInAwsBucket($path, $filename);
    //     }
    // }

    /**
     * Stocker un fichier sur AWS (connexion grace a l'objet FilesystemOperator)
     */
    public function sendFileToAws(UploadedFile $file, $paths): bool
    {
        if (!$this->validateFile($file, $paths)) {
            return false;
        }

        try {
            $this->uploadFileToS3($file, $paths);
            return true;
        } catch (\Exception $e) {
            $this->logger->error('Erreur lors de l\'envoi du fichier sur AWS : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Valider le fichier et les chemins
     */
    private function validateFile(UploadedFile $file, $paths): bool
    {
        if (empty($file) || empty($paths)) {
            $this->logger->error('Invalid file or paths provided.');
            return false;
        }

        return true;
    }

    /**
     * Uploader le fichier sur S3
     * @throws FilesystemException
     */
    private function uploadFileToS3(UploadedFile $file, $paths): void
    {
        if (is_array($paths)){
            foreach ($paths as $filename => $path) {
                if ($filename === $file->getClientOriginalName()) {
                    $stream = fopen($file->getPathname(), 'r');
                    $this->s3_storage->writeStream($path, $stream);
                    fclose($stream);
                }
            }
        }else{
                $stream = fopen($file->getPathname(), 'r');
                $this->s3_storage->writeStream($paths, $stream, ['visibility' => 'public',
                'ACL' => 'public-read']);
                fclose($stream);
        }
    }

    /**
     * Télécharge une facture depuis AWS S3 en fonction de l'identifiant d'étude et de facture.
     *
     * @param int|string $etudeId L'identifiant de l'étude.
     * @param int|string $factureId L'identifiant de la facture.
     * @param bool $forEmail Indique si la facture doit être renvoyée sous forme de chemin temporaire pour un envoi par email ou comme réponse HTTP directe.
     *
     * @return string|Response|JsonResponse
     *         Retourne le chemin temporaire si $forEmail est vrai, une réponse HTTP contenant le fichier en cas de succès,
     *         ou une réponse JSON avec un message d'erreur en cas d'échec.
     */
    public function downloadFactureFromAWS($etudeId, $factureId, $forEmail = false)
    {
        $this->s3Client = $this->newS3Client($_ENV['AWS_S3_REGION'], $_ENV['AWS_S3_KEY'], $_ENV['AWS_S3_SECRET'], $_ENV['AWS_S3_ENDPOINT']);
        try {
            if ($etudeId == null || $factureId == null) {
                $this->logger->error('Missing parameters in awsService');
                return new JsonResponse(['error' => 'Missing parameters'], 400);
            } else {
                $path = 'factures/etude_' . $etudeId . '/facture_' . $factureId . '.pdf';
                // Crée une requête pré-signée pour le téléchargement
                $command = $this->s3Client->getCommand('GetObject', [
                    'Bucket' => $_ENV['AWS_S3_BUCKET'],
                    'Key' => $path,
                ]);

                // Génère l'URL pré-signée (expire dans 1 heure)
                $request = $this->s3Client->createPresignedRequest($command, '+60 minutes');

                // Obtiens l'URL
                $presignedUrl = (string)$request->getUri();

                // Télécharger le fichier depuis S3
                $fileContent = file_get_contents($presignedUrl);

                if ($forEmail) {
                    if (!is_dir(__DIR__ . '/tmp')) {
                        mkdir(__DIR__ . '/tmp', 0777, true);
                    }
                    $tempFilePath = __DIR__ . '/tmp/facture_' . $factureId . '.pdf';
                    file_put_contents($tempFilePath, $fileContent);
                    // Retourne le chemin du fichier temporaire pour un envoi par email
                    return $tempFilePath;
                } else {
                    // Envoyer le fichier sous forme de réponse binaire
                    return new Response($fileContent, 200, [
                        'Content-Type' => 'application/octet-stream',
                        'Content-Disposition' => 'attachment; filename="fact_' . $factureId . '.pdf'
                    ]);
                }
            }
        } catch (\Exception $e) {
            $this->logger->error('Error while getting file from AWS S3: ' . $e->getMessage());
            return new JsonResponse(['error' => 'File not found or access error'], 404);
        }
    }


    // TODO : A supprimer les justificatifs ERP ne sont plus stockés sur AWS
    public function downloadJustificatifErpFromAWS($erp, $acquereur)
    {
        $this->s3Client = $this->newS3Client($_ENV['AWS_S3_REGION'], $_ENV['AWS_S3_KEY'], $_ENV['AWS_S3_SECRET'], $_ENV['AWS_S3_ENDPOINT']);
        try {
            if ($erp == null) {
                $this->logger->error('Missing parameters in awsService');
                return new JsonResponse(['error' => 'Missing parameters'], 400);
            } else {
                $beneficiaire = $acquereur ? "acquereur" : "vendeur";
                $path = "justificatifs_erp/etude_{$erp->getEtude()->getId()}/erp_{$erp->getId()}/justificatif_$beneficiaire.pdf";
                // Crée une requête pré-signée pour le téléchargement
                $command = $this->s3Client->getCommand('GetObject', [
                    'Bucket' => $_ENV['AWS_S3_BUCKET'],
                    'Key' => $path,
                ]);

                // Génère l'URL pré-signée (expire dans 1 heure)
                $request = $this->s3Client->createPresignedRequest($command, '+60 minutes');

                // Obtiens l'URL
                $presignedUrl = (string)$request->getUri();

                // Télécharger le fichier depuis S3
                $fileContent = file_get_contents($presignedUrl);

                if (!is_dir(__DIR__ . '/tmp')) {
                    mkdir(__DIR__ . '/tmp', 0777, true);
                }
                $tempFilePath = __DIR__ . '/tmp/justificatif_$beneficiaire_' . $erp->getId() . '.pdf';
                file_put_contents($tempFilePath, $fileContent);

                return new Response($fileContent, 200, [
                    'Content-Type' => 'application/octet-stream',
                    'Content-Disposition' => 'attachment; filename="justificatif_' . $beneficiaire . '.pdf'
                ]);
            }
        } catch (\Exception $e) {
            $this->logger->error('Error while getting file from AWS S3: ' . $e->getMessage());
            return new JsonResponse(['error' => 'File not found or access error'], 404);
        }
    }

    public function downloadAvoirFromAWS($etudeId, $avoirId, $forEmail = false)
    {
        $this->s3Client = $this->newS3Client($_ENV['AWS_S3_REGION'], $_ENV['AWS_S3_KEY'], $_ENV['AWS_S3_SECRET'], $_ENV['AWS_S3_ENDPOINT']);
        try {
            if ($etudeId == null || $avoirId == null) {
                $this->logger->error('Missing parameters in awsService');
                return new JsonResponse(['error' => 'Missing parameters'], 400);
            } else {
                $path = 'avoirs/etude_' . $etudeId . '/avoir_' . $avoirId . '.pdf';
                // Crée une requête pré-signée pour le téléchargement
                $command = $this->s3Client->getCommand('GetObject', [
                    'Bucket' => $_ENV['AWS_S3_BUCKET'],
                    'Key' => $path,
                ]);

                // Génère l'URL pré-signée (expire dans 1 heure)
                $request = $this->s3Client->createPresignedRequest($command, '+60 minutes');

                // Obtiens l'URL
                $presignedUrl = (string)$request->getUri();

                // Télécharger le fichier depuis S3
                $fileContent = file_get_contents($presignedUrl);

                if (!is_dir(__DIR__ . '/tmp')) {
                    mkdir(__DIR__ . '/tmp', 0777, true);
                }
                $tempFilePath = __DIR__ . '/tmp/avoir_' . $avoirId . '.pdf';
                file_put_contents($tempFilePath, $fileContent);

                if ($forEmail) {
                    // Retourne le chemin du fichier temporaire pour un envoi par email
                    return $tempFilePath;
                } else {
                    // Envoyer le fichier sous forme de réponse binaire
                    return new Response($fileContent, 200, [
                        'Content-Type' => 'application/octet-stream',
                        'Content-Disposition' => 'attachment; filename="avoir_' . $avoirId . '.pdf'
                    ]);
                }
            }
        } catch (\Exception $e) {
            $this->logger->error('Error while getting file from AWS S3: ' . $e->getMessage());
            return new JsonResponse(['error' => 'File not found or access error'], 404);
        }
    }
}
