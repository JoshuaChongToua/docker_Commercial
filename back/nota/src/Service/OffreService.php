<?php

namespace App\Service;

use App\Entity\Etude;
use App\Repository\OffreRepository;

class OffreService
{
    public function __construct(private OffreRepository $offreRepo)
    {}

    function checkNombreOffresEnCours(Etude $etude, string $type){

        return count($this->offreRepo->findBy([
            'etude'=>$etude,
            'etat'=> 1,
            'type' => $type
        ]));
    }

}
