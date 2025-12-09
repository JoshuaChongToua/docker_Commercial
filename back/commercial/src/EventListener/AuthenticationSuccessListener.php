<?php
namespace App\EventListener;

use App\Entity\User;

use Symfony\Component\Serializer\SerializerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Event\AuthenticationSuccessEvent;


class AuthenticationSuccessListener
{
     public function __construct( private readonly SerializerInterface $serializer )
     {
        
     }
     
/**
 * @param AuthenticationSuccessEvent $event
 */

 public function onAuthenticationSuccessResponse(AuthenticationSuccessEvent $event )
{
    $data = $event->getData();
    $user = $event->getUser();

    if (!$user instanceof User ){
        return;
    }

    $data['data'] = array(
        // 'roles' => $user->getRoles(),
        'user' => $this->serializer->serialize($user, 'json', [
            'groups' => ['info_user']]
            )
    );
   
  
    $event->setData($data);
}
}