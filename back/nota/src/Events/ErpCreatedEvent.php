<?php

namespace App\Events;

use App\Entity\Erp;

class ErpCreatedEvent
{

    public function __construct(private Erp $erp) {}

    public function getErp()
    {
        return $this->erp;
    }
}
