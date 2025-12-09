<?php

namespace App\Controller;

use App\Entity\Facture;
use App\Entity\RecapitulatifImpayes;
use App\Entity\SuiviCredit;
use App\Repository\StatutPaiementRepository;
use App\Service\AchatService;
use App\Service\SystemPayService;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class SystemPayController extends AbstractController
{

    public function __construct(private readonly LoggerInterface $logger, private readonly SystemPayService $systemPayService, private readonly EntityManagerInterface $em)
    {
    }

    /**
     * Point d'entrée pour l'IPN (Instant Payment Notification) du système de paiement.
     *
     * Cette méthode est appelée par le fournisseur de service de paiement pour notifier
     * un paiement, et retourne une réponse de confirmation.
     *
     * @return Response Réponse JSON confirmant le traitement.
     */
    #[Route('/api/system-pay/ipn', name: 'app_system_pay_ipn')]
    public function index(): Response
    {
        return $this->json('paiement !');
    }

    /**
     * Route pour la création d'un paiement à l'aide du service SystemPay.
     *
     * Cette méthode reçoit une requête contenant les données nécessaires pour
     * générer un token de formulaire via l'API SystemPay. Une fois le token généré
     * avec succès, une instance de SuiviCredit est créée et persistée dans la base
     * de données.
     *
     * En cas d'erreur lors de l'appel à l'API ou des traitements, une réponse JSON
     * contenant un message d'erreur est retournée.
     *
     * @param Request $request Requête HTTP contenant les données d'entrée.
     * @param EntityManagerInterface $em Gestionnaire d'entité pour les opérations en base de données.
     *
     * @return Response Réponse JSON indiquant le succès ou l'échec de l'opération,
     *                  avec le token de formulaire si l'opération a réussi.
     */
    #[Route('/api/system-pay/createPayment', name: 'app_create_payment')]
    public function createPayment(Request $request, EntityManagerInterface $em): Response
    {

        $dataFromFront = json_decode($request->getContent(), true);

        $dataCreatedForToken = $this->systemPayService->createMetadata($dataFromFront, $dataFromFront['orderId']);

        try {
            $responseContent = $this->systemPayService->postDataToCreateFormToken('/api-payment/V4/Charge/CreatePayment', $dataCreatedForToken);


            if (!isset($responseContent['answer']['formToken'])) {
                return $this->json(['success' => 0, 'message' => 'Une erreur est survenue' . $responseContent['answer']['formToken']], 500);
            }

            $formToken = $responseContent['answer']['formToken'];

            return $this->json(['success' => 1, 'formToken' => $formToken]);
        } catch (\Exception $e) {
            return $this->json(['success' => 0, 'message' => 'Payment creation failed.'], 500);
        }
    }


    /**
     * Créée un paiement Urba en générant un jeton de formulaire via le service System Pay.
     *
     * @param Request $request La requête HTTP contenant les données nécessaires pour le paiement.
     * @param EntityManagerInterface $em Gestionnaire d'entité pour les opérations sur la base de données.
     *
     * @return Response Retourne une réponse JSON avec le statu du processus et le jeton de formulaire en cas de succès.
     *
     * @throws \Exception Si une erreur se produit lors de la communication avec le service externe System Pay.
     */
    #[Route('/api/system-pay/createUrbaPayment', name: 'app_create_urba_payment')]
    public function createUrbaPayment(Request $request, EntityManagerInterface $em): Response
    {

        $dataFromFront = json_decode($request->getContent(), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->json(['success' => 0, 'message' => json_last_error_msg()], 400);
        }

        $idRecapImpayee = $this->addNewRecapImpayee($dataFromFront['idFacturesChoisies']);

        $createDataForToken = $this->systemPayService->createMetadata($dataFromFront, $idRecapImpayee);

        try {
            $responseContent = $this->systemPayService->postDataToCreateFormToken('/api-payment/V4/Charge/CreatePayment', $createDataForToken);

            if (!isset($responseContent['answer']['formToken'])) {
                return $this->json(['success' => 0, 'message' => 'Une erreur est survenue'], 500);
            }

            return $this->json(['success' => 1, 'formToken' => $responseContent['answer']['formToken']]);
        } catch (\Exception $e) {
            return $this->json(['success' => 0, 'message' => 'Payment creation failed.'], 500);
        }
    }

    /**
     * Ajoute un nouveau récapitulatif des impayés pour un ensemble de factures spécifiées.
     *
     * @param array $factures Liste des identifiants des factures à inclure dans le récapitulatif.
     *
     * @return int|null Retourne l'identifiant du nouveau récapitulatif des impayés, ou null en cas d'échec.
     */
    function addNewRecapImpayee(array $factures): int|null
    {
        $factures = $this->em->getRepository(Facture::class)->findBy(['id' => $factures]);


        $newRecapImpayee = new RecapitulatifImpayes();
        $newRecapImpayee->setCreatedAt(new DateTimeImmutable());
        $newRecapImpayee->setUser($this->getUser());
        foreach ($factures as $facture) {

            $newRecapImpayee->addFacture($facture);
        }
        $this->em->persist($newRecapImpayee);
        $this->em->flush();
        return $newRecapImpayee->getId();
    }


    /**
     * Traite la réponse IPN (Instant Payment Notification) reçue après un paiement via le service SystemPay.
     *
     * Cette méthode vérifie la validité du hash des données reçues, récupère le type d'achat associé à la facture,
     * valide le statut du paiement et effectue les mises à jour nécessaires en conséquence.
     *
     * - Si le hash est incorrect, une réponse d'erreur est retournée et un message est journalisé.
     * - Si les données JSON ne peuvent pas être décodées ou si le statut de la commande n'est pas "PAID",
     *   une réponse d'erreur est également générée.
     * - En cas de type "factureUrba", les mises à jour des factures urbaines sont effectuées.
     * - Pour d'autres types de facture, un devis est récupéré et le processus d'achat est déclenché.
     *
     * @param Request $request Données de la requête HTTP contenant la réponse IPN.
     * @param AchatService $achatService Service utilisé pour traiter les achats.
     * @param StatutPaiementRepository $statutPaiementRepository Référentiel pour accéder aux statuts de paiement.
     *
     * @return Response Réponse JSON indiquant le succès ou l'échec de l'opération.
     */
    #[Route('/paiementResponse', name: 'app_paiement_response', methods: ['POST'])]
    public function systemPayPaiementResponse(Request $request, AchatService $achatService, StatutPaiementRepository $statutPaiementRepository): Response
    {

        $ipnData = $request->request->all();


        if (!$this->systemPayService->checkHash($ipnData)) {
            $this->logger->warning("Hash incorrect reçu pour le paiement.", ['ipnData' => $ipnData]);
            return $this->json(['success' => 0], 500);
        }

        $data = json_decode($ipnData['kr-answer'], true);
        $typeFacture = $data['transactions'][0]['metadata']['typeAchat'];

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->logger->error("Erreur lors du décodage JSON dans la réponse IPN.", [
                'ipnData' => $ipnData,
                'jsonError' => json_last_error_msg()
            ]);
            return $this->json(['success' => 0], 500);
        }

        if ($data['orderStatus'] != 'PAID') {
            $this->logger->error("Facture impayée", [
                'dataResponse' => $ipnData['kr-answer'],
                'jsonError' => json_last_error_msg()
            ]);
            return $this->json(['success' => 0], 500);
        }
        if ($typeFacture == 'factureUrba') {
            try {

                $this->systemPayService->updatePaiementFacturesUrba($data['transactions'][0]['metadata']);
                return $this->json(['success' => 1], 200);
            } catch (\Exception $e) {
                $this->logger->error("Erreur lors de l'update en base des factures", [
                    'message' => $e->getMessage(),
                    'recapitulatif_impayee' => $data['transactions'][0]['metadata']['orderId'],
                ]);
                return $this->json(['success' => 0, 'message' => $e->getMessage()], 500);
            }
        } else {

            $devis = $statutPaiementRepository->find($data['orderDetails']['orderId']);
            if (!$devis) {
                $this->logger->error("Aucun devis trouvé pour l'orderId spécifié.", ['orderId' => $data['orderDetails']['orderId']]);
                return $this->json(['success' => 0], 500);
            }


            try {
                $montantTTC = $data['transactions'][0]['metadata']['montantTTC'] / 100;
                $achatService->achat($data['transactions'][0]['metadata'], $devis, $montantTTC);
                return $this->json(['success' => 1], 200);

            } catch (\Exception $e) {
                $this->logger->error("Erreur lors du traitement de l'achat", [
                    'message' => $e->getMessage(),
                    'ipnData' => $ipnData,
                    'devis' => $devis->getId(),
                ]);
                return $this->json(['success' => 0, 'message' => $e->getMessage()], 500);
            }
        }
    }
}
