<?php
namespace App\Events;

use App\Entity\Message;



class MessageSentToCommercialEvent
{
 public function __construct(private Message $message){}
 
 public function getMessageToCommercial()
    {
        return $this->message;
    }



}