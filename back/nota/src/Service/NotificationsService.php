<?php

namespace App\Service;

use App\Entity\Erp;
use App\Entity\User;
use App\Entity\Credit;
use App\Entity\Message;
use App\Entity\Urbanisme;
use App\Entity\Conversation;
use App\Entity\Notification;
use App\Repository\MessageRepository;
use App\Events\NotificationCreatedEvent;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\TypeNotificationRepository;
use Psr\EventDispatcher\EventDispatcherInterface;
use App\Repository\PreferenceNotificationRepository;

class NotificationsService
{

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly EventDispatcherInterface $dispatcher,
        private TypeNotificationRepository $typeNotifRepo,
        private PreferenceNotificationRepository $prefNotifs,
        private Tools $tools,
        private MessageRepository $messageRepo
    ) {}

    /**
     * Créé et envoi une notification
     *
     * @param string $channel - Canal de notif
     * @param string $message - Contenu de la notif
     * @param object $entity - Erp ou Urbanisme concerné
     * @return Notification - Objet envoyé
     */
    public function sendNotificationsAll(string $channel, string $message, object $entity): Notification
    {
        $resultPref = [];

        if ($entity instanceof Erp || $entity instanceof Urbanisme) {

            $resultPref = $this->prefNotifs->findBy(['user' => $entity->getUser()]);
        } else if ($entity instanceof Credit) {

            $resultPref = $this->prefNotifs->findBy(['user' => $this->tools->getSuperAdminOfEtude($entity->getEtude())]);
        } else if ($entity instanceof Message) {
            $resultPref = $this->prefNotifs->findBy(['user' => $entity->getConversation()->getUser()]);
        }

        $notifChoosed = [];
        $resultNotifChoosed = [];



        for ($i = 0; $i < count($resultPref); $i++) {
            $notifChoosed[] = $resultPref[$i]->getTypeNotification()->getId();
        }



        $notification = (new Notification())
            ->setContenu($message)
            ->setChannel($channel)
            ->setTarget($entity ? $this->getHash($entity) : null)
            ->setEtat(1)
            ->setCreatedAt(new \DateTimeImmutable())
            ->setExpiredAt(new \DateTimeImmutable())
            ->setLu(false);




        if ($entity instanceof Urbanisme) {
            $rUrb = $this->typeNotifRepo->findAll()[2];
            if (in_array($rUrb->getId(), $notifChoosed)) {
                $notification->setUrbanisme($entity)
                    ->setTypeNotification($this->typeNotifRepo->findAll()[2])
                    ->setUser($entity->getUser())
                    ->setSujet('Demande Urbanisme ' . $entity->getId());
                $this->em->persist($notification);
                $this->em->flush();
                $this->dispatcher->dispatch(new NotificationCreatedEvent($notification));

                return $notification;
            }
        } else if ($entity instanceof Erp) {
            $demandeErp = $this->typeNotifRepo->findAll()[0];
            if (in_array($demandeErp->getId(), $notifChoosed)) {
                $notification->setErp($entity)
                    ->setTypeNotification($this->typeNotifRepo->findAll()[0])
                    ->setUser($entity->getUser())
                    ->setSujet('Demande Erp ' . $entity->getId());
                $this->em->persist($notification);
                $this->em->flush();
                $this->dispatcher->dispatch(new NotificationCreatedEvent($notification));

                return $notification;
            }
            $majErp = $this->typeNotifRepo->findAll()[1];
            if (in_array($majErp->getId(), $notifChoosed)) {
                $notification->setErp($entity)
                    ->setTypeNotification($this->typeNotifRepo->findAll()[1])
                    ->setSujet('Demande Erp ' . $entity->getId());
                $this->em->persist($notification);
                $this->em->flush();
                $this->dispatcher->dispatch(new NotificationCreatedEvent($notification));

                return $notification;
            }
        } else if ($entity instanceof Credit) {
            $creditLow = $this->typeNotifRepo->findAll()[4];
            if (in_array($creditLow->getId(), $notifChoosed)) {

                $notification->setTypeNotification($this->typeNotifRepo->findAll()[4])
                    ->setUser($this->tools->getSuperAdminOfEtude($entity->getEtude()))
                    ->setSujet('Crédits bas pour l\'etude :' .  $entity->getEtude()->getSociete());
                $this->em->persist($notification);
                $this->em->flush();
                $this->dispatcher->dispatch(new NotificationCreatedEvent($notification));
            }
        } else if ($entity instanceof Message || $entity instanceof  Conversation) {

      

            
            if($channel === "http://localhost:8000/new-message-from-Not"){

                $this->dispatcher->dispatch(new NotificationCreatedEvent($notification));
            }else{

            
            $information_notif = $this->typeNotifRepo->findOneBySlug('information_notif');
            $administration_notif = $this->typeNotifRepo->findOneBySlug('administration_notif');
            
            if (in_array($information_notif->getId(), $notifChoosed) || in_array($administration_notif->getId(), $notifChoosed)) {


                $notification->setTypeNotification($this->typeNotifRepo->findOneBySlug('information_notif')?$this->typeNotifRepo->findOneBySlug('information_notif'):$this->typeNotifRepo->findOneBySlug('administration_notif'))
                    ->setUser($entity->getConversation()->getUser())
                    ->setSujet('Nouveau Message')
                    ->setConversation($entity->getConversation());
                $this->em->persist($notification);
                $this->em->flush();
               
                $this->dispatcher->dispatch(new NotificationCreatedEvent($notification));
                }
          
            }
        }


        return $notification;
    }

    /**
     * Formate l'objet pour définir la target de la notification
     *
     * @param object $entity - Objet concerné
     * @return string - Objet formaté
     */
    private function getHash(object $entity): string
    {
        $hash = $entity::class;
        if (method_exists($entity, 'getId')) {
            $hash .= '::' . $entity->getId();
        }
        return $hash;
    }

    /**
     * Vérifie si un utilisateur a refusé une notification spécifique
     *
     * @param User $user - Utilisateur concerné
     * @param mixed $notifAChercher - Notification à vérifier (slug)
     * @return bool - Retourne true si la notification a été refusée, false sinon
     */
    public function userRefusedNotifications(User $user, $notifAChercher): bool
    {
        $preferences = $user->getPreferenceNotifications();
        if ($preferences->isEmpty()) {
            return false;
        }

        foreach ($preferences as $preference) {
            if ($preference->getTypeNotification()->getSlug() == $notifAChercher) {
                return true;
            }
        }
        return false;
    }
}
