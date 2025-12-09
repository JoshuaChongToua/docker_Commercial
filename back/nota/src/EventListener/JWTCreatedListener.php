<?php

// src/EventListener/JWTCreatedListener.php

namespace App\EventListener;

use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTCreatedEvent;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

class JWTCreatedListener
{
    /**
     * Gère l'événement de création d'un JWT.
     * Vérifie si le compte utilisateur est valide et activé avant de permettre la génération du token.
     * Lance une exception si le compte est bloqué ou invalide.
     *
     * @param JWTCreatedEvent $event Événement de création du JWT contenant les informations de l'utilisateur.
     * @throws AccessDeniedException Si le compte utilisateur n'est pas actif.
     */
    public function onJWTCreated(JWTCreatedEvent $event)
    {
        $user = $event->getUser();
        if (
            $user->getParametresCompte()->isCompteValide() &&
            $user->getParametresCompte()->isActif() &&
            !($user->getParametresCompte()->isCompteBloque())
        ) {
            return;
        } else {
            throw new AccessDeniedException('Votre compte n\'est pas actif et/ou bloqué');
        }
    }
}
