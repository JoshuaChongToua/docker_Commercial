<?php

namespace App\Controller\commercial;

use App\Service\AwsService;
use Exception;
use App\Entity\Etude;
use DateTimeImmutable;
use App\Dto\MessageDTO;
use App\Dto\ConversationDTO;
use App\Entity\Conversation;
use Psr\Log\LoggerInterface;
use App\Service\EmailingService;
use App\Manager\MessagerieManager;
use App\Repository\UserRepository;
use App\Repository\MessageRepository;
use App\Repository\ServiceRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Events\ConversationAvailableEvent;
use App\Repository\ConversationRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class MessagerieController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private LoggerInterface $logger,
        private MessagerieManager $messagerieManager,
        private MessageDTO $messageDTO,
        private ConversationDTO $conversationDTO,
        private ServiceRepository $serviceRepo,
        private UserRepository $userRepo,
        private MessageRepository $messageRepo,
        private ConversationRepository $convRepo,
        private AwsService $awsService,
    ) {}

    #[Route('/commercial/getAllConversations', name: 'app_commercial_get_all_conversations', methods: ['GET'])]
    public function getAllConversations(ConversationRepository $conversationRepository)
    {
        try {
//            return $this->json($conversationRepository->findby([], ['updated_at' => 'DESC']), 200, [], ['groups' => 'conversation_by_user']);
            $listeConv = $conversationRepository->getAllConversationsSinceOneWeek();
            $listeConversations = [];
            foreach ($listeConv as $conversation) {
                $auteurPresent = false;
                $commercialPresent = false;
                $firstMessage = $conversation->getMessages()[0];
                if ($firstMessage->isAuteur()) {
                    $listeConversations[] = $conversation;
                } elseif (count($conversation->getMessages()) > 1) {
                    foreach ($conversation->getMessages() as $msg) {
                        if ($msg->isAuteur()) {
                            $auteurPresent = true;
                        } else {
                            $commercialPresent = true;
                        }

                        if ($auteurPresent && $commercialPresent) {
                            $listeConversations[] = $conversation;
                            break;
                        }
                    }
                }
            }

            return $this->json($listeConversations, 200, [], ['groups' => 'conversation_by_user']);
        } catch (Exception $e) {
            return $this->json($e->getMessage());
        }
    }

    #[Route('/commercial/getConversations/{id}', name: 'app_commercial_get_conversations', methods: ['GET'])]
    public function getConversations(Etude $etude, ConversationRepository $conversationRepository)
    {
        if (!$etude) {
            return $this->json('etude introuvable', 404);
        }
        try {
            return $this->json($conversationRepository->getConversationParEtude($etude->getId()), 200, [], ['groups' => 'conversation_by_user']);
        } catch (Exception $e) {
            return $this->json($e->getMessage());
        }
    }

    /**
     * Reçoit un message via l'API et l'enregistre en base de données
     *
     */
    #[Route('/commercial/addMessage/{id}', name: 'app_commercial_add_message', methods: ['POST'])]
    public function addMessage(Conversation $conversation, Request $request, EventDispatcherInterface $dispatcher, EmailingService $emailingService): Response
    {
        if (!$conversation) {
            return $this->json('conversation introuvable', 404);
        }

        $contenu = $request->request->get('contenu');
        $commercialId = $request->request->get('commercialId');
        // $pj_1 = $request->files->get('files-0') ?? null;
        // $pj_2 = $request->files->get('files-1') ?? null;
        // $pj_3 = $request->files->get('files-2') ?? null;
        // $pj_4 = $request->files->get('files-3') ?? null;
        // $pj_5 = $request->files->all();
        $this->messageDTO->conversationId = $conversation->getId() ?? null;
        $this->messageDTO->contenu = $contenu ?? null;
        $this->messageDTO->commercialId = $commercialId ?? null;
        $this->messageDTO->createdDate = new DateTimeImmutable();
        $this->messageDTO->auteur = 0; // 0 = message commercial
        $this->messageDTO->files = $request->files->all() ?? null;

        $result = $this->messagerieManager->receiveMessage($this->messageDTO);

        if (isset($result['errors'])) {
            return $this->json(['errors' => $result['errors']], 400);
        }

        $dispatcher->dispatch(new ConversationAvailableEvent($result['conversation']));

        $convUser = $result['conversation']->getUser();
        $emailingService->sendMailNouveauMessage($convUser);
        return $this->json($conversation, 200, [], ['groups' => 'conversation_by_user']);
    }

    #[Route('/commercial/getListeServices', name: 'app_commercial_get_liste_services')]
    public function getListeServices(ServiceRepository $serviceRepo): Response
    {
        return $this->json($serviceRepo->findAll(), 200, [], ['groups' => 'services_list']);
    }

    /**
     * Créé une nouvelle conversation
     */
    #[Route('/commercial/createNewConversation', name: 'app_commercial_create_new_conversation')]
    public function createConversation(Request $request, EventDispatcherInterface $dispatcher): response
    {
        $valeurs = json_decode($request->getPayload()->get('form'), true);
        $utilisateur = $this->userRepo->find($valeurs['destinataire']);

        if (!$utilisateur) {
            return $this->json('destinataire du message introuvable', 404);
        }

        $this->conversationDTO->user = $utilisateur;
        $this->conversationDTO->service = $this->serviceRepo->find($valeurs['service']) ?? null;
        $this->conversationDTO->titre = $valeurs['sujet'] ?? null;
        $this->conversationDTO->createdDate = new DateTimeImmutable();
        $this->conversationDTO->commercialId = 0;
        $this->conversationDTO->lu = false;
        $this->conversationDTO->luByCommercial = true;

        $resultConversation = $this->messagerieManager->createConversation($this->conversationDTO);

        if (isset($resultConversation['errors'])) {
            return $this->json(['errors' => $resultConversation['errors']], 400);
        }

        $this->messageDTO->conversationId = $resultConversation['conversation']->getId();
        $this->messageDTO->contenu = $valeurs['message'] ?? null;
        $this->messageDTO->createdDate = new DateTimeImmutable();
        $this->messageDTO->auteur = 0;
        $this->messageDTO->files = $request->files->all() ?? null;

        $resultMessage = $this->messagerieManager->createMessage($this->messageDTO);

        if (isset($resultMessage['errors'])) {
            return $this->json(['errors' => $resultMessage['errors']], 400);
        } else {
             $dispatcher->dispatch(new ConversationAvailableEvent($resultMessage['conversation']));
            return $this->json(['success' => 1], 200);
        }
    }

    /**
     * Marque une conversation comme lu
     *
     */
    #[Route('/commercial/markConversationAsRead/{id}', name: 'app_commercial_mark_conversation_read')]
    public function markConversationRead(Conversation $conversation): Response
    {
        $result = $this->messagerieManager->markConversationRead($conversation, 'commercial');

        if (isset($result['errors'])) {
            return $this->json(['errors' => $result['errors']], 400);
        } else {
            return $this->json(['success' => true, 'conversationId' => $result['conversation'] ], 200);
        }
    }
 #[Route('/commercial/initCompteurMessage', name: 'app_commercial_init_compteur_message')]
    public function initCompteurMessage(): Response
    {
        $messagesSemaine= $this->convRepo->findMessagesSemaineGlisante();

        $compteurNotifsMessagesSemaine=count($messagesSemaine);
        return $this->json( $compteurNotifsMessagesSemaine, 200);
    }


    #[Route('/commercial/download-file', name: 'download_file_commercial', methods: ['POST'])]
    public function downloadFileForMessage(Request $request)
    {
        $data = json_decode($request->getContent(), true);

        $converationId = $data['conversation_id'] ?? null;
        $messageId = $data['message_id'] ?? null;
        $filenameId = $data['filename_id'] ?? null;
        $filenameExtention = $data['file_extension'] ?? null;
        $commercialId = $data['commercial_id'] ?? null;

        if ($commercialId) {
            return $this->awsService->getFileSinceAwsBucket($converationId, $messageId, $filenameId, $filenameExtention);
        } else {
            return new JsonResponse(['errors' => 'Unauthorized user conversation'], 401);
        }
    }
}
