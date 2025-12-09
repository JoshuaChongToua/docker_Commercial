<?php

namespace App\Events;

use App\Entity\Urbanisme;

class UrbaCreatedEvent
{

    public function __construct(private Urbanisme $urba) {}

    public function getUrba()
    {
        return $this->urba;
    }
}
