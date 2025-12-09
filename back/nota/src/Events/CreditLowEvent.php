<?php

namespace App\Events;

use App\Entity\Credit;

class CreditLowEvent 
{
    

    public function __construct(
        private Credit $credit
        ){}
    

    public function getCredit()
    {
        return $this->credit;
    }

}
