<?php

namespace App\Service;


use App\Entity\RecapitulatifImpayes;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Http\Client\RequestExceptionInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class SystemPayService
{
    private string $cle_hash;
    private array $supportedHashAlgorithm = ['sha256_hmac'];
    private string $sys_pay_username;
    private string $sys_pay_password;


    public function __construct(string $cle_hash, string $sys_pay_username, string $sys_pay_password, private readonly HttpClientInterface $syspayClient, private readonly LoggerInterface $logger,private EntityManagerInterface $em)
    {
        $this->cle_hash = $cle_hash;
        $this->sys_pay_username = $sys_pay_username;
        $this->sys_pay_password = $sys_pay_password;
    }

    /**
     * Envoie une requête POST pour créer un jeton de formulaire depuis une URL donnée.
     *
     * @param string $url L'URL où envoyer la requête.
     * @param array $data Les données à envoyer dans la requête.
     *
     * @return array La réponse en tableau après traitement.
     *
     * @throws \Exception En cas d'erreur de transport, d'erreur de requête, ou si le statut de la réponse n'est pas accepté.
     */
    public function postDataToCreateFormToken(string $url, array $data): array
    {
        try {

            $response = $this->syspayClient->request('POST', $url, [
                'auth_basic' => [$this->sys_pay_username, $this->sys_pay_password],
                'json' => $data,
                'timeout' => 45,
            ]);

            $statusCode = $response->getStatusCode();
            if (!in_array($statusCode, [200, 401])) {
                $error = $response->toArray(false)['answer'] ?? null;
                $errorMessage = $error['errorMessage'] ?? 'Unknown error';
                $this->logger->error("SystemPay error $statusCode: $errorMessage");
                throw new \Exception("Error: call to URL $url failed with status $statusCode.");
            }

            return $response->toArray();
        } catch (TransportExceptionInterface $e) {
            $this->logger->error("Transport error: " . $e->getMessage());
            throw new \Exception("Transport error: " . $e->getMessage());
        } catch (RequestExceptionInterface $e) {
            $this->logger->error("Request error: " . $e->getMessage());
            throw new \Exception("Request error: " . $e->getMessage());
        }
    }


    /**
     * Vérifie la validité du hash fourni à partir des données entrantes.
     *
     * @param array $data Tableau contenant les données nécessaires à la vérification,
     *                    incluant l'algorithme de hash et le hash attendu.
     *
     * @return bool Retourne true si le hash calculé correspond au hash fourni,
     *              sinon false.
     */
    public function checkHash(array $data): bool
    {
        $this->logger->warning(print_r($data, true));
        if (!in_array($data['kr-hash-algorithm'], $this->supportedHashAlgorithm)) {
            return false;
        }
        $answer_data = str_replace('\/', '/', $data['kr-answer']);
        $hash = hash_hmac('sha256', $answer_data, $this->sys_pay_password);
        return ($hash === $data['kr-hash']);
    }


    /**
     * Crée un tableau de métadonnées basées sur les données fournies et l'identifiant de commande.
     *
     * @param array $data Données nécessaires à la création des métadonnées, comprenant les informations comme montant TTC, quantité, etc.
     * @param int $orderId Identifiant unique de la commande.
     *
     * @return array Tableau contenant les informations de transaction, y compris le montant, la devise, les métadonnées spécifiques et les informations client.
     */
    public function createMetadata(array $data, int $orderId)
    {
        return array(
            "amount" => $data["montantTTC"],
            "currency" => "EUR",
            "orderId" => $orderId,
            "metadata" => [
                "orderId" => $orderId,
                "montantTTC" => $data["montantTTC"],
                "quantite" => $data["quantite"] ?? 1,
                "prixUnitaire" => $data["prixUnitaire"] ?? null,
                "engagement" => $data["engagement"] ?? null,
                "debutAbo" => $data["debutAbo"] ?? null,
                "prestaId" => $data["prestaId"] ?? null,
                "typeAchat" => $data["typeAchat"]
            ],
            "customer" => [
                "email" => $data['email']
            ]
        );

    }

    /**
     * Met à jour l'état des paiements des factures urbaines associées à un récapitulatif d'impayés.
     *
     * @param array $data Données contenant l'identifiant de la commande (orderId).
     *
     * @return void
     */
    public function updatePaiementFacturesUrba(array $data){
        $factures = $this->em->getRepository(RecapitulatifImpayes::class)->findOneBy(['id'=>$data['orderId']])->getFacture();
        foreach ($factures as $facture){
           $facture->setPaye(1);
        }
       $this->em->flush();

    }
}
