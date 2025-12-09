<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Représentation des données d'une conversation.
 *
 * Cette classe contient diverses propriétés validées qui définissent
 * les caractéristiques d'une conversation, telles que l'utilisateur impliqué,
 * le service concerné, et les métadonnées associées à la conversation.
 */
class ConversationDTO
{
    #[Assert\NotBlank(message: "L'utilisateur ne doit pas être vide.")]
    public $user;

    #[Assert\NotBlank(message: "Le service ne doit pas être vide.")]

    public $service;

    #[Assert\NotBlank(message: "Le titre de la conversation ne doit pas être vide.")]
    #[Assert\Type(
        type: 'string',
        message: "Le titre de la conversation doit être une chaîne de caractères."
    )]
    public $titre;

    #[Assert\NotBlank(message: "L'id du commercial ne doit pas être vide.")]
    #[Assert\Type(
        type: 'integer',
        message: "L'id du commercial doit être un entier."
    )]
    public $commercialId;

    #[Assert\Type(
        type: 'bool',
        message: "La conversation doit être de type booleans."
    )]
    public $lu;

    #[Assert\Type(
        type: 'bool',
        message: "La conversation doit être de type booleans."
    )]
    public $luByCommercial;

    #[Assert\NotBlank(message: "La date de création de la conversation ne doit pas être vide.")]
    public $createdDate;
}
