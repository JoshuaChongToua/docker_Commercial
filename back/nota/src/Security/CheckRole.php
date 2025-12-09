<?php

namespace App\Security;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class CheckRole extends AbstractController

{
    /**
     * Vérifie si l'utilisateur possède un des rôles spécifiés.
     *
     * @param array $roleArray Tableau contenant les rôles à vérifier.
     *
     * @throws \Symfony\Component\Security\Core\Exception\AccessDeniedException Si aucun des rôles n'est accordé.
     */
    public function checkRole($roleArray)
    {
        foreach ($roleArray as $role) {
            if ($this->isGranted($role)) {
                return;
            }
        }
        throw $this->createAccessDeniedException('Accès non autorisé');

    }
}