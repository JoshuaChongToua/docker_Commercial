<?php

namespace App\DataFixtures;



use App\Entity\TypeNotification;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use App\Repository\NotificationRepository;
use App\Repository\PreferenceNotificationRepository;



class TypeNotificationFixtures extends Fixture //implements DependentFixtureInterface
{
  public function __construct(private NotificationRepository $notifRepo, private PreferenceNotificationRepository $prefNotifRepo)
  {
  }

    /**
     * Charge les données initiales dans l'objet de gestion des entités.
     *
     * Cette méthode initialise une liste de catégories de notifications,
     * génère pour chacune un slug basé sur le libellé et persiste ces
     * entités dans la base de données via l'ObjectManager fourni.
     *
     * @param ObjectManager $manager Le gestionnaire d'entités.
     *
     * @return void
     */
    public function load(ObjectManager $manager):void
  {

    $categories = [
      "Demande Erp notif",
      "Mises à jour Erp notif",
      "Demande Urbanisme notif",
      "Administration notif",
      "Information notif",
      "Demande Erp mail",
      "Mises à jour Erp mail",
      "Demande Urbanisme mail",
      "Administration mail",
      "Information mail",
    ];

    foreach ($categories as $key => $categorie) {

    //   $dernierSpace = strrpos($categorie, ' ');
    //   $slug = '';
    //   if ($dernierSpace !== false) {
    //     $slug = substr($categorie, 0, $dernierSpace);
       
    //   }else{
        $slug=$categorie;
    //   }
      $manager->persist((new TypeNotification())
          ->setLibelle($categorie)
          ->setSlug($slug)
            );
      $manager->flush();
    }
  }
}
