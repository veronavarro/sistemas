<?php
require_once '../vendor/autoload.php'; // Include Guzzle
require_once '../classes/PokemonAPI.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $name = isset($_GET['name']) ? trim($_GET['name']) : '';
    
    if (empty($name)) {
        http_response_code(400);
        echo json_encode(['error' => 'Name parameter is required']);
        exit;
    }
    
    $api = new PokemonAPI();
    $result = $api->getPokemonByName($name);
    
    if ($result) {
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Pokemon not found']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}