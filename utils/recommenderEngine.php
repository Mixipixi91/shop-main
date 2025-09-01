<?php

require_once("vendor/autoload.php");
require_once("models/Product.php");

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

$dotenv = Dotenv\Dotenv::createImmutable(".");
$dotenv->load();

class RecommenderEngine
{
    private $client;
    private $url;

    function __construct()
    {
        $this->url = $_ENV['RECOMMENDATION_URL'];

        $this->client = new Client([
            'base_uri' => $this->url,
            'verify' => false,
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ]);
    }

    function getRecommendations(string $webId): ?array
    {
        try {
            $response = $this->client->post('/recommend/similar', [
                'json' => ['productId' => $webId]
            ]);

            $data = json_decode($response->getBody(), true);

            if (empty($data["recommendations"])) {
                return null;
            }

            // Anta att svaret innehåller en array av webids
            $recommendedProducts = [];

            foreach ($data["recommendations"] as $item) {
                $prod = new Product();
                $prod->id = $item["webid"];
                $prod->title = $item["title"];
                $prod->imageURL = $item["imageURL"];
                $prod->description = $item["description"];
                $prod->price = $item["price"];
                $prod->gameVersion = $item["gameVersion"];
                $prod->stockLevel = $item["stockLevel"];
                $recommendedProducts[] = $prod;
            }

            return $recommendedProducts;
        } catch (RequestException $e) {
            echo "Recommender error: " . $e->getMessage();
            return null;
        }
    }
}
