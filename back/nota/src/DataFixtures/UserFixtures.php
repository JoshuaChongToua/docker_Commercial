<?php

namespace App\DataFixtures;

use App\Entity\ParametresCompte;
use App\Entity\User;
use App\Repository\EtudeRepository;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private UserPasswordHasherInterface $hasher, private EtudeRepository $etudeRepo)
    {
        $this->hasher = $hasher;
    }

    /**
     * Charge les données initiales dans la base de données pour l'application Symfony.
     *
     * Ce code crée différents types d'utilisateurs (super admin, admin, comptable, notaire) avec des paramètres
     * de compte prédéfinis pour chaque étude récupérée à partir du repository `etudeRepo`.
     *
     * - Chaque rôle correspond à des informations spécifiques (nom, prénom, email, etc.).
     * - Les paramètres de compte incluent des propriétés telles que la validation du compte,
     *   l'activation, les moyens de paiement, et d'autres options.
     *
     * La méthode persiste chaque utilisateur ainsi que ses paramètres de compte associés
     * dans la base SQLite via l'EntityManager `ObjectManager`.
     *
     * @param ObjectManager $manager Le gestionnaire d'entités qui facilite la persistance des objets.
     */
    public function load(ObjectManager $manager): void
    {
        $listeEtude = $this->etudeRepo->findAll();

        foreach ($listeEtude as $key => $etude) {
            $fake = new fakeDonnees();
            $paramCompte = new ParametresCompte();

            if ($key == 0) {
                $paramCompte->setCompteValide(1);
                $paramCompte->setActif(true);
                $paramCompte->setJoindreGeorisques(true);
                $paramCompte->setDoublonCRPCEN(false);
                $manager->persist($paramCompte);

                $user = new User();
                $user->setRoles(['ROLE_SUPER_ADMIN']);
                $user->setNom('admin');
                $user->setPrenom('adm in');
                $user->setCivilite(1);
                $user->setPassword($this->hasher->hashPassword($user, 'admin'));
                $user->setEmail('super-admin@media-immo.fr');
                $user->setEmailCommunication('super-admin_communication@media-immo.fr');
                $user->setPasswordPasserelle($this->hasher->hashPassword($user, 'passerelle'));
                $user->setEtude($etude);
                $user->setTelephone1('0102030405');
                $user->setTelephone2('0908070605');
                $user->setCreatedAt(new DateTimeImmutable());
                $user->setParametresCompte($paramCompte);
                $manager->persist($user);

                $paramCompte = new ParametresCompte();
                $paramCompte->setCompteValide(1);
                $paramCompte->setActif(true);
                $paramCompte->setJoindreGeorisques(true);
                $paramCompte->setDoublonCRPCEN(false);
                $manager->persist($paramCompte);

                $user = new User();
                $user->setRoles(['ROLE_ADMIN']);
                $user->setNom($fake->getNoms()[round(rand(0, 19))]);
                $user->setPrenom($fake->getPrenoms()[round(rand(0, 19))]);
                $user->setCivilite(round(rand(1, 2)));
                $user->setPassword($this->hasher->hashPassword($user, 'admin'));
                $user->setEmail('admin@media-immo.fr');
                $user->setEmailCommunication('admin-communication@media-immo.fr');
                $user->setPasswordPasserelle($this->hasher->hashPassword($user, 'passerelle'));
                $user->setEtude($etude);
                $user->setTelephone1($fake->getNumerosTelephone()[round(rand(0, 19))]);
                $user->setTelephone2($fake->getNumerosMobiles()[round(rand(0, 19))]);
                $user->setCreatedAt(new DateTimeImmutable());
                $user->setParametresCompte($paramCompte);
                $manager->persist($user);


                $paramCompte = new ParametresCompte();
                $paramCompte->setCompteValide(1);
                $paramCompte->setActif(true);
                $paramCompte->setJoindreGeorisques(true);
                $paramCompte->setDoublonCRPCEN(false);
                $manager->persist($paramCompte);

                $user = new User();
                $user->setRoles(['ROLE_COMPTABLE']);
                $user->setNom($fake->getNoms()[round(rand(0, 19))]);
                $user->setPrenom($fake->getPrenoms()[round(rand(0, 19))]);
                $user->setCivilite(round(rand(1, 2)));
                $user->setPassword($this->hasher->hashPassword($user, 'admin'));
                $user->setEmail('comptable@media-immo.fr');
                $user->setEmailCommunication('comptable-communication@media-immo.fr');
                $user->setPasswordPasserelle($this->hasher->hashPassword($user, 'passerelle'));
                $user->setEtude($etude);
                $user->setTelephone1($fake->getNumerosTelephone()[round(rand(0, 19))]);
                $user->setTelephone2($fake->getNumerosMobiles()[round(rand(0, 19))]);
                $user->setCreatedAt(new DateTimeImmutable());
                $user->setParametresCompte($paramCompte);
                $manager->persist($user);


                $paramCompte = new ParametresCompte();
                $paramCompte->setCompteValide(1);
                $paramCompte->setActif(true);
                $paramCompte->setJoindreGeorisques(true);
                $paramCompte->setDoublonCRPCEN(false);
                $manager->persist($paramCompte);


                $user = new User();
                $user->setRoles(['ROLE_NOTAIRE']);
                $user->setNom($fake->getNoms()[round(rand(0, 19))]);
                $user->setPrenom($fake->getPrenoms()[round(rand(0, 19))]);
                $user->setCivilite(round(rand(1, 2)));
                $user->setPassword($this->hasher->hashPassword($user, 'admin'));
                $user->setEmail('user@media-immo.fr');
                $user->setEmailCommunication('user-communication@media-immo.fr');
                $user->setPasswordPasserelle($this->hasher->hashPassword($user, 'passerelle'));
                $user->setEtude($etude);
                $user->setTelephone1($fake->getNumerosTelephone()[round(rand(0, 19))]);
                $user->setTelephone2($fake->getNumerosMobiles()[round(rand(0, 19))]);
                $user->setCreatedAt(new DateTimeImmutable());
                $user->setParametresCompte($paramCompte);
                $manager->persist($user);

                $manager->flush();
            } else {

                $paramCompte->setCompteValide(1);
                $paramCompte->setActif(true);
                $paramCompte->setJoindreGeorisques(true);
                $paramCompte->setDoublonCRPCEN(false);
                $manager->persist($paramCompte);

                $user = new User();
                $user->setRoles(['ROLE_SUPER_ADMIN']);
                $user->setNom('admin');
                $user->setPrenom('adm in');
                $user->setCivilite(1);
                $user->setPassword($this->hasher->hashPassword($user, 'admin'));
                $user->setEmail('super-admin-' . $key . '@media-immo.fr');
                $user->setEmailCommunication('super-admin_communication@media-immo.fr');
                $user->setPasswordPasserelle($this->hasher->hashPassword($user, 'passerelle'));
                $user->setEtude($etude);
                $user->setTelephone1('0102030405');
                $user->setTelephone2('0908070605');
                $user->setCreatedAt(new DateTimeImmutable());
                $user->setParametresCompte($paramCompte);
                $manager->persist($user);

                $paramCompte = new ParametresCompte();
                $paramCompte->setCompteValide(1);
                $paramCompte->setActif(true);
                $paramCompte->setJoindreGeorisques(true);
                $paramCompte->setDoublonCRPCEN(false);
                $manager->persist($paramCompte);

                $user = new User();
                $user->setRoles(['ROLE_ADMIN']);
                $user->setNom($fake->getNoms()[round(rand(0, 19))]);
                $user->setPrenom($fake->getPrenoms()[round(rand(0, 19))]);
                $user->setCivilite(round(rand(1, 2)));
                $user->setPassword($this->hasher->hashPassword($user, 'admin'));
                $user->setEmail('admin-' . $key . '@media-immo.fr');
                $user->setEmailCommunication('admin-communication@media-immo.fr');
                $user->setPasswordPasserelle($this->hasher->hashPassword($user, 'passerelle'));
                $user->setEtude($etude);
                $user->setTelephone1($fake->getNumerosTelephone()[round(rand(0, 19))]);
                $user->setTelephone2($fake->getNumerosMobiles()[round(rand(0, 19))]);
                $user->setCreatedAt(new DateTimeImmutable());
                $user->setParametresCompte($paramCompte);
                $manager->persist($user);


                $paramCompte = new ParametresCompte();
                $paramCompte->setCompteValide(1);
                $paramCompte->setActif(true);
                $paramCompte->setJoindreGeorisques(true);
                $paramCompte->setDoublonCRPCEN(false);
                $manager->persist($paramCompte);

                $user = new User();
                $user->setRoles(['ROLE_COMPTABLE']);
                $user->setNom($fake->getNoms()[round(rand(0, 19))]);
                $user->setPrenom($fake->getPrenoms()[round(rand(0, 19))]);
                $user->setCivilite(round(rand(1, 2)));
                $user->setPassword($this->hasher->hashPassword($user, 'admin'));
                $user->setEmail('comptable-' . $key . '@media-immo.fr');
                $user->setEmailCommunication('comptable-communication@media-immo.fr');
                $user->setPasswordPasserelle($this->hasher->hashPassword($user, 'passerelle'));
                $user->setEtude($etude);
                $user->setTelephone1($fake->getNumerosTelephone()[round(rand(0, 19))]);
                $user->setTelephone2($fake->getNumerosMobiles()[round(rand(0, 19))]);
                $user->setCreatedAt(new DateTimeImmutable());
                $user->setParametresCompte($paramCompte);
                $manager->persist($user);


                $paramCompte = new ParametresCompte();
                $paramCompte->setCompteValide(1);
                $paramCompte->setActif(true);
                $paramCompte->setJoindreGeorisques(true);
                $paramCompte->setDoublonCRPCEN(false);
                $manager->persist($paramCompte);


                $user = new User();
                $user->setRoles(['ROLE_NOTAIRE']);
                $user->setNom($fake->getNoms()[round(rand(0, 19))]);
                $user->setPrenom($fake->getPrenoms()[round(rand(0, 19))]);
                $user->setCivilite(round(rand(1, 2)));
                $user->setPassword($this->hasher->hashPassword($user, 'admin'));
                $user->setEmail('user-' . $key . '@media-immo.fr');
                $user->setEmailCommunication('user-communication@media-immo.fr');
                $user->setPasswordPasserelle($this->hasher->hashPassword($user, 'passerelle'));
                $user->setEtude($etude);
                $user->setTelephone1($fake->getNumerosTelephone()[round(rand(0, 19))]);
                $user->setTelephone2($fake->getNumerosMobiles()[round(rand(0, 19))]);
                $user->setCreatedAt(new DateTimeImmutable());
                $user->setParametresCompte($paramCompte);
                $manager->persist($user);

                $manager->flush();
            }
        }
    }



    public function getDependencies(): array
    {
        return [EtudeFixtures::class];
    }
}
