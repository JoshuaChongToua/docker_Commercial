<?php

namespace App\Dto;

use AllowDynamicProperties;

class CommentaireDTO
{
    public $id_client;
    public $plateforme_client_id;
    public $cree_par;
    public $categorie;
    public $commentaire;
    public $sujet;
    public $created_at;
    public $updated_at;
    public $masquer;
    public $prospect;
}
