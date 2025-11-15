<?php
require_once '../vendor/autoload.php'; // Include Guzzle
require_once '../classes/PokemonAPI.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 24;
    
    $api = new PokemonAPI();
    $result = $api->getPokemonList($offset, $limit);
    
    if ($result) {
        echo json_encode($result);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch Pokemon data']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}