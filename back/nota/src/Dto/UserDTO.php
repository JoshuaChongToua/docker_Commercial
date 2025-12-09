<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Classe représentant les données utilisateur.
 *
 * @property ?string $nom Nom de l'utilisateur. Doit être non vide, contenir entre 2 et 50 caractères, et ne pas inclure de chiffres.
 * @property ?string $prenom Prénom de l'utilisateur. Doit être non vide, contenir entre 2 et 50 caractères, et ne pas inclure de chiffres.
 * @property ?string $email Adresse email valide de l'utilisateur.
 * @property string $tel_mobile Numéro de téléphone mobile valide au format international.
 * @property ?array $roles Liste des rôles utilisateur. Chaque rôle doit correspondre à une des valeurs autorisées : ROLE_USER, ROLE_ADMIN, ROLE_SUPER_ADMIN, ROLE_NOTAIRE, ROLE_COMPTABLE.
 * @property ?string $newPassword Nouveau mot de passe de l'utilisateur. Non validé pour l'instant.
 * @property ?string $currentPassword Mot de passe actuel de l'utilisateur.
 * @property ?string $confirmNewPassword Confirmation du nouveau mot de passe.
 */
class UserDTO
{
    #[Assert\NotBlank(message: "Le nom est obligatoire.")]
    #[Assert\Length(min: 2, max: 50, minMessage: "Le nom doit avoir minimum {{ limit }} caractères.", maxMessage: "Le nom doit avoir maximum {{ limit }} caractères.")]
    #[Assert\Regex(
        pattern: "/^[^\d]*$/",
        message: "Le nom ne doit pas contenir de chiffres."
    )]
    public ?string $nom = null;

    #[Assert\NotBlank(message: "Le prenom est obligatoire.")]
    #[Assert\Length(min: 2, max: 50, minMessage: "Le prenom doit avoir minimum {{ limit }} caractères.", maxMessage: "Le prenom doit avoir maximum {{ limit }} caractères.")]
    #[Assert\Regex(
        pattern: "/^[^\d]*$/",
        message: "Le nom ne doit pas contenir de chiffres."
    )]
    public ?string $prenom = null;

    #[Assert\Email(message: "Veuillez entrer un email valide.")]
    public ?string $email = null;

    #[Assert\Regex(pattern: "/^\+?[0-9]{10,15}$/",message: "Le numéro de téléphone n'est pas valide.")]
    public $tel_mobile;

    #[Assert\All([new Assert\Length(min: 1),
    new Assert\Choice(choices: ["ROLE_USER", "ROLE_ADMIN", "ROLE_SUPER_ADMIN", "ROLE_NOTAIRE", "ROLE_COMPTABLE"], message: "Le rôle ne correspond pas au valeurs attendues")]
    )]
    public ?array $roles = null;

    // #[Assert\PasswordStrength(min: 8,minMessage: "Le mot de passe doit contenir au moins 8 caractères.",requireLetters: true,
    //     requireNumbers: true,requireCaseDiff: true,requireSpecialCharacter: true,message: "Le mot de passe n'est pas assez sécurisé."
    // )]
    public ?string $newPassword = null;

    public ?string $currentPassword = null;

    public ?string $confirmNewPassword = null;


}