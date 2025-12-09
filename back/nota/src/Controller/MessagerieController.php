<?php

namespace App\Controller;

use App\Dto\ConversationDTO;
use App\Dto\MessageDTO;
use App\Entity\Conversation;
use App\Manager\MessagerieManager;
use App\Repository\ConversationRepository;
use App\Repository\ServiceRepository;
use App\Service\AwsService;
use App\Service\Tools;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;

class MessagerieController extends AbstractController
{
    public function __construct(
        private MessagerieManager $messagerieManager,
        private ServiceRepository $serviceRepo,
        private MessageDTO $messageDTO,
        private ConversationDTO $conversationDTO,
        private AwsService $awsService,
        private Tools $tools,
    ) {}

    /**
     * Retourne la liste des conversation de l'utilisateur
     *
     * @param ConversationRepository $conversationRepo
     * @return Response
     */
    #[Route('/api/getConversationsByUser', name: 'app_get_conversation_by_user')]
    public function getConversationsByUser(ConversationRepository $conversationRepo): Response
    {
        $listeConversation = $conversationRepo->findBy(['user' => $this->getUser()], ["updated_at" => "DESC"]);
        return $this->json($listeConversation, 200, [], ['groups' => 'conversation_by_user']);
    }

    /**
     * Retourne le nombre de messages non lus
     *
     */
    #[Route('/api/getNombreMessagesNonLus', name: 'app_get_nombre_messages_non_lus')]
    public function getNombreMessagesNonLus(ConversationRepository $conversationRepo): Response
    {
        $result = count($conversationRepo->findBy(['user' => $this->getUser(), 'lu' => false]));
        return $this->json($result);
    }

    /**
     * Poste un nouveau message dans une conversation
     */
    #[Route('/api/addNewMessage/{id}', name: 'app_post_new_message')]
    public function postNewMessage(Conversation $conversation, Request $request): Response
    {
        if (!$this->tools->identifierConversationUser($this->getUser(), $conversation->getId())) {
            return new JsonResponse(['errors' => 'Unauthorized user conversation'], 401);
        }
        $this->messageDTO->conversationId = $conversation->getId();
        $this->messageDTO->contenu = $request->request->get('message') ?? null;
        $this->messageDTO->createdDate = new DateTimeImmutable();
        $this->messageDTO->auteur = 1; // 1 = message utilisateur
        $this->messageDTO->files = $request->files->all() ?? null;


        $result = $this->messagerieManager->createMessage($this->messageDTO);


        if (isset($result['errors'])) {
            return $this->json(['errors' => $result['errors']], 400);
        } else {

            return $this->json($result['conversation'], 200, [], ['groups' => 'conversation_by_user']);
        }
    }

    /**
     * Créé une nouvelle conversation
     */
    #[Route('/api/createNewConversation', name: 'app_create_new_conversation')]
    public function createConversation(Request $request): response
    {
        $valeurs = json_decode($request->getPayload()->get('form'), true);

        $this->conversationDTO->user = $this->getUser() ?? null;
        $this->conversationDTO->service = $this->serviceRepo->find($valeurs['service']) ?? null;
        $this->conversationDTO->titre = $valeurs['sujet'] ?? null;
        $this->conversationDTO->createdDate = new DateTimeImmutable();
        $this->conversationDTO->commercialId = 0;
        $this->conversationDTO->lu = true;
        $this->conversationDTO->luByCommercial = false;

        $resultConversation = $this->messagerieManager->createConversation($this->conversationDTO);

        if (isset($resultConversation['errors'])) {
            return $this->json(['errors' => $resultConversation['errors']], 400);
        }

        $this->messageDTO->conversationId = $resultConversation['conversation']->getId();
        $this->messageDTO->contenu = $valeurs['message'] ?? null;
        $this->messageDTO->createdDate = new DateTimeImmutable();
        $this->messageDTO->auteur = 1; // 1 = message utilisateur
        $this->messageDTO->files = $request->files->all() ?? null;

        $resultMessage = $this->messagerieManager->createMessage($this->messageDTO);

        if (isset($resultMessage['errors'])) {
            return $this->json(['errors' => $resultMessage['errors']], 400);
        } else {
            return $this->json(['success' => 1], 200);
        }
    }



    /**
     * Marque une conversation comme lu
     *
     */
    #[Route('/api/markConversationAsRead/{id}', name: 'app_mark_conversation_read')]
    public function markConversationRead(Conversation $conversation): Response
    {
        $result = $this->messagerieManager->markConversationRead($conversation, 'user');

        if (isset($result['errors'])) {
            return $this->json(['errors' => $result['errors']], 400);
        } else {
            return $this->json(['success' => 1], 200);
        }
    }

    /**
     * Récupérer un fichier depuis AWS S3 et générer une URL pré-signée pour le téléchargement
     */
    #[Route('/api/download-file', name: 'download_file', methods: ['POST'])]
    public function downloadFileForMessage(Request $request)
    {
        $data = json_decode($request->getContent(), true);

        $converationId = $data['conversation_id'] ?? null;
        $messageId = $data['message_id'] ?? null;
        $filenameId = $data['filename_id'] ?? null;
        $filenameExtention = $data['file_extension'] ?? null;

        // Verifier que l'utilisateur est bien le propriétaire de la conversation
        $result = $this->tools->identifierConversationUser($this->getUser(), $converationId);

        if ($result) {
            return $this->awsService->getFileSinceAwsBucket($converationId, $messageId, $filenameId, $filenameExtention);
        } else {
            return new JsonResponse(['errors' => 'Unauthorized user conversation'], 401);
        }
    }
}
