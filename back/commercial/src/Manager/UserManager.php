<?php

namespace App\Manager;
use App\Dto\UserDTO;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UserManager{
    public function __construct(private EntityManagerInterface $em, private ValidatorInterface $validator)
    {}

    public function editUser($user, $newData):bool{

        $dto = $this->createDtoWithData($newData);

        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            return false;
        }
        try{
            $user->setNom($dto->nom);
            $user->setPrenom($dto->prenom);
            $user->setUsername($dto->username);
            $user->setRoles([$dto->roles]);
            $this->em->flush();
            return true;
        }catch (\Exception $e){
            return false;
        }

    }

    public function createUser($newData): bool | User
    {
        $dto = $this->createDtoWithData($newData);

        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            return false;
        }
        try{
            $userCommercial = new User();
            $userCommercial->setNom($dto->nom);
            $userCommercial->setPrenom($dto->prenom);
            $userCommercial->setUsername($dto->username);
            $userCommercial->setRoles([$dto->roles]);
            $userCommercial->setPassword(password_hash('@completementIntrouvable@', PASSWORD_DEFAULT));
            $this->em->persist($userCommercial);
            $this->em->flush();
            return $userCommercial;
        }catch (\Exception $e){
            return false;
        }
    }

    public function createDtoWithData($newData):UserDTO{
        $u = new UserDTO();
        $u->nom = $newData['nom'];
        $u->prenom = $newData['prenom'];
        $u->username = $newData['email'];
        $u->roles = $newData['roles'];

        return $u;
    }
}