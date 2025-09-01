<?php

require_once("vendor/autoload.php");
require_once("models/Product.php");

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

require_once("models/Database.php");
//  :: en STATIC funktion
$dotenv = Dotenv\Dotenv::createImmutable("."); // . is  current folder for the PAGE
$dotenv->load();


class SearchEngine
{
    private $accessKey;
    private $secretKey;
    private $url;
    private $index_name;

    private $client;

    function __construct()
    {
        $this->accessKey = $_ENV['ACCESSKEY'];
        $this->secretKey = $_ENV['SECRETKEY'];
        $this->url = $_ENV['URL'];
        $this->index_name = $_ENV['INDEXNAME'];

        $this->client = new Client([
            'base_uri' => $this->url,
            'verify' => false,
            'headers' => [
                'Authorization' => 'Basic ' . base64_encode($this->accessKey . ':' . $this->secretKey),
                'Content-Type' => 'application/json'
            ]
        ]);

    }

    function getDocumentIdOrUndefined(string $webId): ?string
    {
        $query = [
            'query' => [
                'term' => [
                    'webid' => $webId
                ]
            ]
        ];

        try {
            $response = $this->client->post("/api/index/v1/{$this->index_name}/_search", [
                'json' => $query
            ]);

            $data = json_decode($response->getBody(), true);

            if (empty($data['hits']['total']['value'])) {
                return null;
            }

            return $data['hits']['hits'][0]['_id'];
        } catch (RequestException $e) {
            // Hantera eventuella fel här
            echo $e->getMessage();
            return null;
        }
    }

    // Integration med tredjepartssystem: REST/JSON, Filer (XML mot Prisjakt) - språk/regelverk att förhålla sig till

    function search(string $query, string $sortCol, string $sortOrder, int $pageNo, int $pageSize)
    {

        $q = $query . '*';

        $query = [
            'query' => [
                'query_string' => [
                    'query' => $q,
                ]
            ],
            'from' => ($pageNo - 1) * $pageSize,
            'size' => $pageSize,
            'sort' => [
                $sortCol => [
                    'order' => $sortOrder
                ]
            ],
            'aggs' => [
                'facets' => [
                    'nested' => [
                        'path' => 'string_facet',

                    ],
                    'aggs' => [
                        'names' => [
                            'terms' => [
                                'field' => 'string_facet.facet_name',
                                'size' => 10
                            ],
                            'aggs' => [
                                'values' => [
                                    'terms' => [
                                        'field' => 'string_facet.facet_value',
                                        'size' => 10
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
            ]
        ];

        try {
            $response = $this->client->post("/api/index/v1/{$this->index_name}/_search", [
                'json' => $query
            ]);

            $data = json_decode($response->getBody(), true);

            // data.hits.total.value
            if (empty($data['hits']['total']['value'])) {
                return null;
            }
            //print_r($data["aggregations"]["facets"]['names']['buckets'] );

            $data["hits"]["hits"] = $this->convertSearchEngineArrayToProduct($data["hits"]["hits"]);
            $pages = ceil($data["hits"]["total"]["value"] / $pageSize);

            return [
                "data" => $data["hits"]["hits"],
                "num_pages" => $pages,
                "aggregations" => $data["aggregations"]["facets"]['names']['buckets']
            ];
        } catch (RequestException $e) {
            // Hantera eventuella fel här

            echo $e->getMessage();
            return null;
        }
    }


    function convertSearchEngineArrayToProduct($searchengineResults)
    {
        $newarray = [];
        foreach ($searchengineResults as $hit) {
            // echo "MUUU";
            // var_dump($hit);
            $prod = new Product();
            $prod->id = $hit["_source"]["webid"];
            $prod->title = $hit["_source"]["title"];
            $prod->imageURL = $hit["_source"]["imageURL"];
            $prod->description = $hit["_source"]["description"];
            $prod->price = $hit["_source"]["price"];
            $prod->gameVersion = $hit["_source"]["gameVersion"];
            $prod->stockLevel = $hit["_source"]["stockLevel"];

            array_push($newarray, $prod);
        }
        return $newarray;


    }
}
?>