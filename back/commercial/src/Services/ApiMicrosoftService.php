<?php

namespace App\Services;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class ApiMicrosoftService
{
    private HttpClientInterface $httpClient;
    private string $clientId;
    private string $clientSecret;
    private string $tenantId;
    private ?string $accessToken = null;

    public function __construct(HttpClientInterface $httpClient)
    {
        $this->httpClient = $httpClient;

        // Renseigne ces valeurs dans un fichier .env ou paramètres Symfony pour les sécuriser
        $this->clientId = 'b097e61b-bc7f-4b3f-821a-b81cd8e46cd1';
        $this->clientSecret = '';
        $this->tenantId = '570dc86f-32bf-42fa-83fb-f02d491cf023';
    }

    /**
     * Récupère un token OAuth 2.0 depuis Microsoft Graph
     */
    public function getToken(): string
    {
        if ($this->accessToken) {
            return $this->accessToken;
        }

        $url = "https://login.microsoftonline.com/".$this->tenantId."/oauth2/v2.0/token";

        $response = $this->httpClient->request('POST', $url, [
            'headers' => [
                'Content-Type' => 'application/x-www-form-urlencoded',
            ],
            'body' => [
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'scope' => 'https://graph.microsoft.com/.default',
                'grant_type' => 'client_credentials',
            ],
        ]);

        $data = $response->toArray();

        $this->accessToken = $data['access_token'];

        return $this->accessToken;
    }

    /**
     * Récupère l'ID d'un utilisateur à partir de son email
     */
    public function getIdEmail(string $email)
    {
        $url = "https://graph.microsoft.com/v1.0/users?\$filter=mail eq '$email'";

        $response = $this->httpClient->request('GET', $url, [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->getToken(),
            ],
        ]);

        $data = $response->toArray();

        if (isset($data)) {
            return $data['value'][0]['id'];
        }

        return false;
    }


    /**
     * Envoie un événement au calendrier d'un utilisateur via Microsoft Graph.
     *
     * @param string $id Identifiant de l'utilisateur cible.
     * @param string $title Titre de l'événement.
     * @param string $start Date et heure de début de l'événement (format ISO 8601).
     * @param string $end Date et heure de fin de l'événement (format ISO 8601).
     * @param string $lieu Lieu de l'événement.
     *
     * @return array Réponse retournée par Microsoft Graph sous forme de tableau.
     */
    public function sendEvent(string $id, string $title, string $start, string $end, string $lieu)
    {
        $url = "https://graph.microsoft.com/v1.0/users/".$id."/calendar/events";

        $body = [
            'subject' => $title,
            'body' => [
                'contentType' => 'HTML',
                'content' => $title,
            ],
            'start' => [
                'dateTime' => $start,
                'timeZone' => 'Europe/Paris',
            ],
            'end' => [
                'dateTime' => $end,
                'timeZone' => 'Europe/Paris',
            ],
            'location' => [
                'displayName' => $lieu,
            ],
        ];

        $response = $this->httpClient->request('POST', $url, [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->getToken(),
                'Content-Type' => 'application/json',
            ],
            'json' => $body,
        ]);

        return $response->toArray();
    }
}