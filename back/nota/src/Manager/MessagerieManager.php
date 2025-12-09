<?php

namespace App\Manager;

use Exception;
use App\Service\Tools;
use DateTimeImmutable;
use App\Dto\MessageDTO;
use App\Entity\Message;
use App\Entity\PieceJointe;
use App\Service\AwsService;
use App\Dto\ConversationDTO;
use App\Entity\Conversation;
use App\Events\MessageSentToCommercialEvent;
use Psr\Log\LoggerInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\ConversationRepository;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class MessagerieManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private ValidatorInterface $validator,
        private ConversationRepository $conversationRepo,
        private LoggerInterface $logger,
        private AwsService $awsService,
        private Tools $tools,
        private  EventDispatcherInterface $dispatcher,
    ) {}

    /**
     * Valide les données du DTO MessageDTO et crée un nouveau message.
     *
     * Cette méthode vérifie d'abord les erreurs de validation pour le DTO
     * MessageDTO. Si des erreurs sont détectées, elles sont retournées.
     * Si la validation réussit, elle cherche la conversation correspondante.
     * Si la conversation n'existe pas, une alerte est logguée et une erreur est retournée.
     * Ensuite, un nouvel objet Message est créé avec les données fournies,
     * associé à la conversation, et marqué comme lu.
     * Le message et la conversation mis à jour sont ensuite persistant en base de données.
     *
     * @param MessageDTO $messageDTO L'objet contenant les informations du message à valider et à créer.
     *
     * @return array|null Retourne un tableau contenant le message créé et la conversation mise à jour
     *                    si l'opération réussit. Retourne un tableau avec les erreurs en cas d'échec
     *                    ou null en absence de résultat.
     */
    private function validateAndCreateMessage(MessageDTO $messageDTO): ?array
    {
        $errors = $this->validator->validate($messageDTO);
        $validationResult = $this->tools->handleValidationErrors($errors);

        if ($validationResult) {
            return $validationResult;
        }

        $conversation = $this->conversationRepo->find($messageDTO->conversationId);

        if (!$conversation) {
            $this->logger->warning('La conversation n\'existe pas.');
            return ['errors' => ['La conversation n\'existe pas.']];
        }

        $newMsg = new Message();
        $newMsg->setContenu($messageDTO->contenu);
        $newMsg->setConversation($conversation);
        $newMsg->setAuteur($messageDTO->auteur);
        $newMsg->setCreatedAt($messageDTO->createdDate);
        $conversation->setLu(true);

        $this->em->persist($newMsg);

        $this->dispatcher->dispatch(new MessageSentToCommercialEvent($newMsg));

        return ['message' => $newMsg, 'conversation' => $conversation];
    }

    /**
     * Gère les pièces jointes associées à un nouveau message.
     *
     * Cette méthode parcourt les fichiers fournis, vérifie leurs extensions, et leurs nom,
     * crée des objets de type PieceJointe et les associe au message.
     * Elle génère également des chemins de fichiers uniques pour les pièces jointes et les sauvegarde dans la base de données.
     *
     * @param Message $newMsg Le message auquel les pièces jointes sont associées.
     * @param array $files La liste des fichiers à traiter.
     *
     * @return array Retourne un tableau contenant les chemins des fichiers pour chaque pièce jointe ou une liste d'erreurs si certaines étapes échouent.
     *
     * @throws Exception Lance une exception en cas d'erreur critique lors de la gestion des pièces jointes.
     */
    private function handleAttachments(Message $newMsg, array $files): array
    {
        $filePathArray = [];

        try {
            foreach ($files as $file) {
                $validationExtension = $this->tools->verifyExtensionFile($file->getClientOriginalName());
                if (!$validationExtension) {
                    return ['errors' => ['Extension de fichier non autorisée.']];
                }

                $originalName = $file->getClientOriginalName();
                $normalizedName = str_replace('\\', '/', $originalName);
                if (preg_match('/(^|\/)\.{1,2}(\/|$)/', $normalizedName) ||
                    str_contains($normalizedName, "\0") ||
                    str_contains($normalizedName, ':') ||
                    str_contains($normalizedName, '//') ||
                    preg_match('/[<>:"|?*]/', $normalizedName)
                ) {
                    throw new \RuntimeException("Nom de fichier invalide : " . $originalName);
                }

                $newPieceJointe = new PieceJointe();
                $newPieceJointe->setNom($file->getClientOriginalName());
                $newPieceJointe->setExtension($file->getClientOriginalExtension());
                $newPieceJointe->setFichier('temp');
                $newPieceJointe->setMessage($newMsg);
                $newMsg->addPieceJointe($newPieceJointe);
                $this->em->persist($newPieceJointe);
            }

            $this->em->flush();

            foreach ($newMsg->getPieceJointes() as $pieceJointe) {
                $filePath = $this->tools->createFilePathForMessagerie(
                    $newMsg->getConversation()->getId(),
                    $newMsg->getId(),
                    $pieceJointe->getId(),
                    $pieceJointe->getExtension()
                );
                $pieceJointe->setFichier($filePath);
                $this->em->flush();
                $filePathArray[$pieceJointe->getNom()] = $filePath;
            }

            return ['paths' => $filePathArray];
        } catch (\RuntimeException $e) {
            $this->logger->error('Erreur nom de fichier invalide: ' . $e->getMessage());
            throw $e;
        } catch (Exception $e) {
            $this->logger->error('Erreur lors de la gestion des pièces jointes : ' . $e->getMessage());
            throw $e; // Relancer l'exception pour qu'elle soit capturée par le bloc try-catch de la méthode publique
        }
    }

    /**
     * Envoie un fichier sur AWS en utilisant le service AWS.
     *
     * @param MessageDTO $messageDTO Objet contenant les informations concernant les fichiers à envoyer.
     * @param array $paths Chemins relatifs ou absolus utilisés pour le stockage des fichiers sur AWS.
     *
     * @return array Retourne un tableau avec la clé 'success' si l'envoi est réussi,
     *               ou 'errors' contenant une description en cas d'échec.
     */
    private function sendFileToAws(MessageDTO $messageDTO, array $paths): array
    {
        try {
            foreach ($messageDTO->files as $file) {
                $resultAws = $this->awsService->sendFileToAws($file, $paths);
                if ($resultAws == false) {
                    $this->logger->error('Erreur transport AWS');
                    return ['errors' => 'Erreur transport AWS'];
                }
            }
            return ['success' => 1];
        } catch (\Exception $e) {
            $this->logger->error('Erreur lors de l\'envoi du fichier sur AWS : ' . $e->getMessage());
            return ['errors' => ['Erreur lors de l\'envoi du fichier sur AWS : ' . $e->getMessage()]];
        }
    }

    /**
     * Crée un nouveau message dans une conversation donnée, valide les données, traite les pièces jointes
     * et met à jour l'état de la conversation.
     *
     * @param MessageDTO $messageDTO Les données du message à créer.
     *
     * @return array Un tableau contenant soit le résultat de la création (message, conversation, ou état AWS),
     *               soit une liste d'erreurs en cas d'échec.
     */
    public function createMessage(MessageDTO $messageDTO): array
    {
        try {
            $result = $this->validateAndCreateMessage($messageDTO);

            if (isset($result['errors'])) {
                return $result;
            }

            $conversation = $this->conversationRepo->find($messageDTO->conversationId);
            if (!$conversation) {
                return ['errors' => 'update de la conversation impossible conversation non retrouvée'];
            }

            $newMsg = $result['message'];

            if (!empty($messageDTO->files)) {
                $fileResult = $this->handleAttachments($newMsg, $messageDTO->files);

                if (isset($fileResult['errors'])) {
                    return $fileResult;
                }

                $awsResult = $this->sendFileToAws($messageDTO, $fileResult['paths']);
                return [
                    'conversation' => $conversation,
                    'aws' => $awsResult
                ];
            }



            // Si le message est en provenance d'un utilisateur
            if ($messageDTO->auteur == 1) {
                $conversation->setLu(true);
                $conversation->setLuByCommercial(false);
            }
            // Si le message vient d'un commercial
            else {
                $conversation->setLu(false);
                $conversation->setLuByCommercial(true);
            }
            $conversation->setUpdatedAt(new DateTimeImmutable());

            $this->em->flush();

            return ['conversation' => $result['conversation']];
        } catch (Exception $e) {
            $this->logger->error('Erreur lors de la création du message : ' . $e->getMessage());
            return ['errors' => ['Erreur lors de la création du message.']];
        }
    }

    /**
     * Marque une conversation comme lue par l'utilisateur ou le commercial.
     *
     * @param Conversation $conversation La conversation à mettre à jour.
     * @param string $readBy Définit si la conversation est marquée comme lue par l'utilisateur ("user") ou par le commercial.
     *
     * @return array Retourne un tableau indiquant le succès de l'opération ou les erreurs associées si la conversation n'existe pas.
     */
    public function markConversationRead(Conversation $conversation, $readBy)
    {
        if (!$conversation) {
            $this->logger->warning('La conversation n\'existe pas.');
            return ['errors' => ['La conversation n\'existe pas.']];
        } else {

            if ($readBy == 'user') {
                $conversation->setLu(true);
            } else {
                $conversation->setLuByCommercial(true);
            }
            $this->em->persist($conversation);
            $this->em->flush();
            return ['success' => true, 'conversation' => $conversation->getId()];
        }
    }

    /**
     * Reçoit et enregistre un nouveau message dans une conversation existante.
     *
     * Cette méthode valide les données entrantes du DTO (MessageDTO) et vérifie que la conversation associée existe.
     * Si aucun commercial n'est défini pour la conversation, elle le définit avec l'identifiant reçu.
     * Crée ensuite un nouvel objet Message, le lie à la conversation et le persiste en base de données.
     *
     * @param MessageDTO $messageDTO Objet contenant les données du message à traiter.
     *
     * @return array Retourne soit l'objet conversation mis à jour, soit un tableau contenant des erreurs ou messages d'exception.
     */
    public function receiveMessage(MessageDTO $messageDTO)
    {
        $errors = $this->validator->validate($messageDTO);
        $validationResult = $this->tools->handleValidationErrors($errors);

        if ($validationResult) {
            return $validationResult;
        }

        try {
            $conversation = $this->conversationRepo->find($messageDTO->conversationId);

            if (!$conversation) {
                $this->logger->warning('La conversation n\'existe pas.');
                return ['errors' => ['La conversation n\'existe pas.']];
            } elseif ($messageDTO->commercialId === null) {
                $this->logger->warning('Id commercial manquant.');
                return ['errors' => ['Id commercial manquant.']];
            }
            // else if ($conversation->getCommercial() != 0 && $conversation->getCommercial() != $messageDTO->commercialId) {
            //     $this->logger->warning('Vous n\'avez pas le droit de poster dans cette conversation.');
            //     return ['errors' => ['Vous n\'avez pas le droit de poster dans cette conversation.']];
            // } 
            else {
                //Si aucun commercial n'est défini, on le définit
                if ($conversation->getCommercial() == 0) {
                     
                    $conversation->setCommercial($messageDTO->commercialId);
                }

                $newMsg = new Message();
                $newMsg->setContenu($messageDTO->contenu);
                $newMsg->setConversation($conversation);
                $newMsg->setAuteur($messageDTO->auteur);
                $newMsg->setCreatedAt($messageDTO->createdDate);
                foreach ($messageDTO->files as $file) {
                    $pieceJointe = new PieceJointe();
                    $originalName = $file->getClientOriginalName();
                    $normalizedName = str_replace('\\', '/', $originalName);
                    if (preg_match('/(^|\/)\.{1,2}(\/|$)/', $normalizedName) ||
                        str_contains($normalizedName, "\0") ||
                        str_contains($normalizedName, ':') ||
                        str_contains($normalizedName, '//') ||
                        preg_match('/[<>:"|?*]/', $normalizedName)
                    ) {
                        throw new \RuntimeException("Nom de fichier invalide : " . $originalName);
                    }
                    $pieceJointe->setNom($file->getClientOriginalName());
                    $pieceJointe->setExtension($file->getClientOriginalExtension());
                    $pieceJointe->setFichier('temp');
                    $pieceJointe->setMessage($newMsg);
                    $newMsg->addPieceJointe($pieceJointe);
                    $this->em->persist($pieceJointe);
                }

                $newMsg->setCreatedAt($messageDTO->createdDate);
                $conversation->setLu(false);
                $conversation->setUpdatedAt(new DateTimeImmutable());

                $filePathArray = [];

                $this->em->persist($newMsg);
                $this->em->flush();

                foreach ($newMsg->getPieceJointes() as $pieceJointe) {
                    $filePath = $this->tools->createFilePathForMessagerie(
                        $newMsg->getConversation()->getId(),
                        $newMsg->getId(),
                        $pieceJointe->getId(),
                        $pieceJointe->getExtension()
                    );
                    $pieceJointe->setFichier($filePath);
                    $this->em->flush();
                    $filePathArray[$pieceJointe->getNom()] = $filePath;
                }

                if (!empty($messageDTO->files)) {
                    $awsResult = $this->sendFileToAws($messageDTO, $filePathArray);
                    return [
                        'conversation' => $conversation,
                        'aws' => $awsResult
                    ];
                }
 
                $this->logger->warning('$conversation'.(int)$conversation->getId());
                $this->dispatcher->dispatch(new MessageSentToCommercialEvent($newMsg) );

                return ['conversation' => $conversation];
            }
        } catch (\RuntimeException $e) {
            $this->logger->error('Erreur nom de fichier invalide: ' . $e->getMessage());
            throw $e;
        } catch (Exception $e) {
            $this->logger->error($e);
            return ['error' => 'receiveMessage : ' . $e->getMessage()];
        }
    }

    /**
     * Crée une nouvelle conversation à partir des données fournies dans le DTO.
     *
     * Cette méthode valide les données de la conversation avant de la persister dans la base de données.
     * En cas d'erreur, les erreurs de validation ou un message d'erreur généré lors de la tentative
     * d'enregistrement sont renvoyés.
     *
     * @param ConversationDTO $conversationDTO Contient les informations nécessaires pour créer une conversation.
     *
     * @return array Retourne un tableau contenant l'objet conversation créé ou des informations d'erreurs.
     */
    public function createConversation(ConversationDTO $conversationDTO): array
    {
        $errors = $this->validator->validate($conversationDTO);
        $validationResult = $this->tools->handleValidationErrors($errors);

        if ($validationResult) {
            return $validationResult;
        }

        try {
            $conversation = new Conversation();
            $conversation->setTitre($conversationDTO->titre);
            $conversation->setService($conversationDTO->service);
            $conversation->setCommercial($conversationDTO->commercialId);
            $conversation->setUser($conversationDTO->user);
            $conversation->setCreatedAt($conversationDTO->createdDate);
            $conversation->setUpdatedAt($conversationDTO->createdDate);
            $conversation->setLu($conversationDTO->lu);
            $conversation->setLuByCommercial($conversationDTO->luByCommercial);

            $this->em->persist($conversation);
            $this->em->flush();

            return ['conversation' => $conversation];
        } catch (Exception $e) {
            $this->logger->error($e->getMessage());
            return ['error' => 'createConversation : ' . $e->getMessage()];
        }
    }
}
