<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;
class UserDTO {

    public $id;
    
    #[Assert\Email]
    public $username;

    #[Assert\NoSuspiciousCharacters]
    public $nom;
    #[Assert\NoSuspiciousCharacters]
    public $prenom;

    public $password;

    #[Assert\NotNull]
    public $roles;
    public $secteur_id;

    public $compte_bloque;

}