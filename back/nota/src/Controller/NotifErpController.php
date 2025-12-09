<?php

namespace App\Controller;

use App\DataFixtures\fakeDonnees;
use App\Entity\Erp;
use App\Events\ErpCreatedEvent;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

class NotifErpController extends AbstractController
{

    public function __construct(private EventDispatcherInterface $dispatcher, private UserRepository $userRepo, private EntityManagerInterface $em) {}

    /**
     * Route API pour la création d'un nouvel objet Erp avec des données simulées.
     *
     * Cette méthode génère aléatoirement un ensemble de données à l'aide de la classe `fakeDonnees`,
     * initialise un objet Erp avec ces données, et persiste cet objet dans la base de données.
     * Un événement `ErpCreatedEvent` est également déclenché après la sauvegarde.
     *
     * @return JsonResponse Retourne une réponse JSON indiquant le succès de l'opération.
     */
    #[Route('/api/testNotif', name: 'app_test_notif_erp')]
    public function routeTestNotif()
    {
        $fake = new fakeDonnees();
        $testErp = (new Erp())
            ->setUser($this->getUser())
            ->setType(round(rand(1, 2)))
            ->setEtat(round(rand(1, 4)))
            ->setCle($fake->genereCle())
            ->setReferenceDossier($fake->genereRefDossier())
            ->setNom($fake->getNoms()[round(rand(0, count($fake->getNoms()) - 1))])
            ->setBeneficiaire($fake->getPrenoms()[round(rand(0, count($fake->getPrenoms()) - 1))])
            ->setAdresse($fake->getAdresses()[round(rand(0, count($fake->getAdresses()) - 1))])
            ->setCp($fake->getCodesPostaux()[round(rand(0, count($fake->getCodesPostaux()) - 1))])
            ->setVille($fake->getVilles()[round(rand(0, count($fake->getVilles()) - 1))])
            ->setCodeInsee($fake->getCodesPostaux()[round(rand(0, count($fake->getCodesPostaux()) - 1))])
            ->setCommentaire($fake->getCommentaires()[round(rand(0, count($fake->getCommentaires()) - 1))])
            // ->setDateRenouvellement()
            // ->setDateRenouvellementGratuit()
            // ->setDateMajPrefectorale()
            ->setCreatedAt(new \DateTimeImmutable())
            ->setGeneratedAt(new \DateTimeImmutable());

        $this->em->persist($testErp);
        $this->em->flush();

        $this->dispatcher->dispatch(new ErpCreatedEvent($testErp));


        return $this->json('OK');
    }
}
