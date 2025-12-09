<?php

namespace App\Controller;

use App\Entity\RecapitulatifImpayes;
use App\Repository\FactureRepository;
use App\Repository\RecapitulatifImpayesRepository;
use App\Repository\TvaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RecapitulatifImpayeController extends AbstractController
{

    public function __construct(private readonly EntityManagerInterface $em,private readonly LoggerInterface $logger)
    {
    }

    /**
     * Récupère les récapitulatifs des impayés non générés et associe les taux de TVA
     * correspondant aux codes postaux des études des factures.
     *
     * @param RecapitulatifImpayesRepository $recapitulatifImpayesRepository Repository pour les récapitulatifs d'impayés.
     * @param TvaRepository $tvaRepository Repository pour les informations de TVA par code postal.
     *
     * @return Response Renvoie une réponse JSON contenant les données des récapitulatifs
     *                  et les taux de TVA associés.
     */
    #[Route('/genere-document/getRecapitulatifsImpayes', name: 'app_get_recapitulatifs_impayes', methods: ['GET'])]
    public function getRecapitulatifsImpayes(RecapitulatifImpayesRepository $recapitulatifImpayesRepository, TvaRepository $tvaRepository): Response
    {

        $recaps = $recapitulatifImpayesRepository->findBy(['generated_at' => null]);
        $dataRecap = [];
        foreach ($recaps as $index => $recap) {
            $cpEtude = $recap->getFacture()[0]->getEtude()->getCp();
            $tva = $tvaRepository->findByCodePostal($cpEtude);
            $dataRecap[] = [
                'recap' => $recap,
                'tauxTva' => $tva->getTaux(),
            ];
        }

        return $this->json($dataRecap, 200, [], ['groups' => 'data_pour_bon_commande']);

    }

    /**
     * Met à jour un récapitulatif impayé avec la date de génération actuelle.
     *
     * @param RecapitulatifImpayes $recapitulatif L'entité du récapitulatif impayé à modifier.
     * @param TvaRepository $tvaRepository Le repository permettant de gérer les données de TVA.
     *
     * @return Response Retourne une réponse JSON indiquant le statut de l'opération.
     *
     * En cas de succès, retourne un message confirmant la modification.
     * En cas d'erreur ou si le récapitulatif n'est pas trouvé, renvoie une réponse JSON avec un code d'erreur approprié.
     */
    #[Route('genere-document/updateRecapitulatif/{id}', name: 'app_update_recapitulatif', methods: ['PATCH'])]
    public function updateRecapitulatif(RecapitulatifImpayes $recapitulatif, TvaRepository $tvaRepository): Response
    {

        if (!$recapitulatif) {
            return new JsonResponse(['message' => 'Recapitulatif impaye not found'], 404);
        }
        try {
            $recapitulatif->setGeneratedAt(new \DateTimeImmutable());
            $this->em->flush();
            return $this->json(['message'=>'Récapitulatif modifié.'], 200, []);

        }catch (\Exception $exception){
            return new JsonResponse(['message' => $exception->getMessage()], 500);
        }


    }

    /**
     * Génère un récapitulatif des impayés à partir des factures spécifiées.
     *
     * @param Request $request La requête contenant les données nécessaires pour créer le récapitulatif.
     * @param FactureRepository $factureRepository Le dépôt des factures pour récupérer les données des factures.
     *
     * @return Response Une réponse JSON indiquant la réussite ou l'échec de l'opération.
     *
     * @throws \Exception Lorsque l'opération échoue, une erreur est enregistrée et une réponse d'erreur est renvoyée.
     */
    #[Route('/api/generateRecapitulatifImpayes', name: 'app_generate_recapitulatif', methods: 'POST')]
    public function generateRecapitulatifImpayes(Request $request,FactureRepository $factureRepository): Response
    {

        $data = json_decode($request->getContent(), true);
        try {
            $factures = $factureRepository->findBy(['id' => $data]);

            $newRecap = new RecapitulatifImpayes();
            $newRecap->setCreatedAt(new \DateTimeImmutable());
            $newRecap->setUser($this->getUser());

            foreach ($factures as $facture) {
                $newRecap->addFacture($facture);
            }
            $this->em->persist($newRecap);
            $this->em->flush();
            return $this->json(['success'=>true,'message'=>'Le récapitulatif a bien été enregistré'], 200);
        }catch (\Exception $e) {
            $this->logger->error($e->getMessage());
            return new JsonResponse([
                'success' => false,
                'message' => 'Erreur lors de la création du recapitulatif',
            ], 500);
        }

    }

}
