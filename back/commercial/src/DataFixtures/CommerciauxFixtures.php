<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class CommerciauxFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}

    private $commerciaux = [
        ['prenom' => 'Alison', 'nom' => 'METAIS', 'email' => 'alison.metais@media-immo.fr'],
        ['prenom' => 'Antoine', 'nom' => 'GONCALVES', 'email' => 'antoine.goncalves@media-immo.fr'],
        ['prenom' => 'Cynthia', 'nom' => 'DOMMANGE', 'email' => 'cynthia.dommange@media-immo.fr'],
        ['prenom' => 'Iléana', 'nom' => 'TRAVANCA', 'email' => 'ileana.travanca@media-immo.fr'],
        ['prenom' => 'Ines', 'nom' => 'GIUSTI', 'email' => 'ines.giusti@media-immo.fr'],
        ['prenom' => 'Juliann', 'nom' => 'FOURNIER', 'email' => 'juliann.fournier@media-immo.fr'],
        ['prenom' => 'Laëtitia', 'nom' => 'LAMOUR', 'email' => 'laetitia.lamour@media-immo.fr'],
        ['prenom' => 'Lorie', 'nom' => 'WEBER', 'email' => 'lorie.weber@media-immo.fr'],
        ['prenom' => 'Morgan', 'nom' => 'GUEGOU', 'email' => 'morgan.guegou@media-immo.fr'],
        ['prenom' => 'Nicolas', 'nom' => 'FERREIRA RIBEIRO', 'email' => 'nicolas.ferreira@media-immo.fr'],
        ['prenom' => 'Thomas', 'nom' => 'BROWNING', 'email' => 'thomas.browning@media-immo.fr'],
        ['prenom' => 'Adm', 'nom' => 'In', 'email' => 'a@a.fr'],
    ];


    public function load(ObjectManager $manager): void
    {

        foreach ($this->commerciaux as $commercial) {

            if ($commercial['email'] == 'nicolas.ferreira@media-immo.fr') {
                $role = ['ROLE_RESPONSABLE_COMMERCIAL'];
            } else {
                $role = ['ROLE_COMMERCIAL'];
            }

            $newCom = new User();
            $manager->persist(
                ($newCom)->setPassword($this->hasher->hashPassword($newCom, 'admin'))
                    ->setUsername($commercial['email'])
                    ->setNom($commercial['nom'])
                    ->setPrenom($commercial['prenom'])
                    ->setRoles($role)
            );
        }

        $manager->flush();
    }
}
