<?php

namespace App\EventsSubscriber;

use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Mailer\Event\MessageEvent;
use Symfony\Component\Mailer\Event\SentMessageEvent;


class MailSentSubscriber implements EventSubscriberInterface
{
    public function __construct(private LoggerInterface $logger) {}


    /**
     *
     */ 
    public static function getSubscribedEvents(): array
    {
        // On écoute les événements avant et après l'envoi
        return [
            MessageEvent::class => 'onMessage',       // Avant l'envoi
            SentMessageEvent::class => 'onMessageSent', // Après l'envoi
        ];
    }

    // Avant l'envoi de l'email, on enregistre seulement les informations

    /**
     *
     * Gère l'événement MessageEvent.
     *
     * @param MessageEvent $event L'événement contenant le message.
     *
     * Si le message n'est pas une instance de TemplatedEmail, la méthode se termine.
     * Parcourt les pièces jointes du courriel et enregistre un avertissement dans les logs
     * pour chaque pièce jointe trouvée, en indiquant son nom de fichier.
     */
    public function onMessage(MessageEvent $event): void
    {
        $email = $event->getMessage();
        if (!$email instanceof TemplatedEmail) {
            return;
        }

        $attachments = $email->getAttachments();
        foreach ($attachments as $attachment) {
            $filename = $attachment->getFilename();
            $this->logger->warning("Attachment found: " . $filename);
        }
    }

    // Après l'envoi de l'email, on supprime la pièce jointe

    /**
     * Gère l'événement déclenché après l'envoi d'un message.
     *
     * @param SentMessageEvent $event L'événement contenant les informations sur le message envoyé.
     *
     * Cette méthode vérifie si le message envoyé est une instance de TemplatedEmail.
     * Elle parcourt les pièces jointes du courriel pour identifier les fichiers PDF,
     * puis tente de les supprimer du système de fichiers si un chemin correspondant est trouvé.
     * En cas d'erreur lors de la suppression, un message d'avertissement est enregistré dans le logger.
     */
    public function onMessageSent(SentMessageEvent $event): void
    {
        $email = $event->getMessage()->getOriginalMessage();
        if (!$email instanceof TemplatedEmail) {
            return;
        }
        $attachments = $email->getAttachments();

        foreach ($attachments as $attachment) {
            $subtype = $attachment->getMediaSubtype();
            // echo 'coucou le subtype: ' . $subtype . ' ' . PHP_EOL;
            $filename = $attachment->getFilename();
            if ($filename) {
                $filePath = __DIR__ . '/../Service/tmp/' . $filename;
                if (file_exists($filePath) && $subtype == 'pdf') {
                    try {
                        unlink($filePath);
                        $this->logger->info("Fichier supprimé : " . $filePath);
                    } catch (\Exception $e) {
                        $this->logger->warning("Erreur lors de la suppression de la pièce jointe : " . $e->getMessage());
                    }
                }
            }
        }
    }
}
