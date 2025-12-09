<?php

namespace App\Controller;

use App\DataFixtures\fakeDonnees;
use App\Entity\Urbanisme;
use App\Events\UrbaCreatedEvent;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

class NotifUrbaController extends AbstractController
{

    public function __construct(private EventDispatcherInterface $dispatcher, private UserRepository $userRepo, private EntityManagerInterface $em) {}

    /**
     * Cette méthode gère une route d'API permettant de tester la création de notifications urbanistiques.
     *
     * Elle génère aléatoirement un objet Urbanisme avec des données factices, persiste cet objet en base
     * de données via l'EntityManager, et déclenche un événement UrbaCreatedEvent. La méthode renvoie
     * une réponse JSON avec le statut "OK".
     */
    #[Route('/api/testNotifUrba', name: 'app_test_notif_urba')]
    public function routeTestNotif()
    {
        $fake = new fakeDonnees();
        $user = $this->userRepo->findAll()[round(rand(0, count($this->userRepo->findAll()) - 1))];
        $facture = $user->getFactures()[0];

        $testUrba = (new Urbanisme())
            ->setUser($user)
            ->setFacture($facture)
            ->setEtat(round(rand(1, 4)))
            ->setCle($fake->genereCle())
            ->setCreatedAt(new \DateTimeImmutable())
            ->setCp($fake->getCodesPostaux()[round(rand(0, 19))])
            ->setVille($fake->getVilles()[round(rand(0, 19))])
            ->setAdresse($fake->getAdresses()[round(rand(0, 19))])
            ->setAcquereur($fake->getNoms()[round(rand(0, 19))])
            ->setVendeur($fake->getNoms()[round(rand(0, 19))])
            ->setType(round(rand(1, 8)))
            ->setGeneratedAt(new \DateTimeImmutable())
            ->setReferenceDossier('ref' . (string)$user->getId());

        $this->em->persist($testUrba);
        $this->em->flush();

        $this->dispatcher->dispatch(new UrbaCreatedEvent($testUrba));


        return $this->json('OK');
    }
}
