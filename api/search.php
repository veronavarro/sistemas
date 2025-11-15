<?php
require_once '../vendor/autoload.php'; // Include Guzzle
require_once '../classes/PokemonAPI.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $query = isset($_GET['q']) ? trim($_GET['q']) : '';
    
    if (empty($query)) {
        http_response_code(400);
        echo json_encode(['error' => 'Query parameter is required']);
        exit;
    }
    
    $api = new PokemonAPI();
    $result = $api->searchPokemon($query);
    
    echo json_encode($result);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}