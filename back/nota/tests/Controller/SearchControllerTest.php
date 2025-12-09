<?php

namespace App\Tests\Controller;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SearchControllerTest extends WebTestCase
{

    public function testRechercheAvanceeSuccess(): void
    {
        $client = static::createClient();

        $postData = [
            "departement" => ["31", "917"]
        ];
        $client->request('POST', '/commercial/recherche-avancee', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($postData));

        // Vérifier que la réponse est un succès (200 OK)
        $this->assertResponseIsSuccessful();

        // Vérifier que la réponse est bien en JSON
        $this->assertResponseHeaderSame('content-type', 'application/json');

        // Vérifier le contenu de la réponse
        $responseContent = $client->getResponse()->getContent();
        $data = json_decode($responseContent, true);

        // Vérifier qu'on reçoit un tableau de résultats
        $this->assertIsArray($data);

        // Vérifier qu'au moins un élément est retourné
        $this->assertNotEmpty($data);

        $this->assertArrayNotHasKey('empty', $data);
    }


    public function testRechercheAvanceeNoResults(): void
    {
        $client = static::createClient();

        $postData = [
            'departement' => ['99']
        ];
        $client->request('POST', '/commercial/recherche-avancee', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($postData));

        // Vérifier que la réponse est un succès (200)
        $this->assertResponseIsSuccessful();

        $responseContent = $client->getResponse()->getContent();
        $data = json_decode($responseContent, true);

        // Vérifier que la réponse indique un tableau vide
        $this->assertEquals(["empty" => true], $data);
    }

    public function testRechercheAvanceeInvalide(): void
    {
        $client = static::createClient();
        $postData = [];
        $client->request('POST', '/commercial/recherche-avancee', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($postData));

        $this->assertResponseStatusCodeSame(400);

        $responseContent = $client->getResponse()->getContent();
        $data = json_decode($responseContent, true);

        $this->assertIsArray($data);
        $this->assertArrayHasKey('success', $data);

        $this->assertNotEmpty($data);

        $this->assertContains(false,$data);

    }

}
