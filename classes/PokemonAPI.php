<?php
class PokemonAPI {
    private $baseUrl = 'https://pokeapi.co/api/v2';

    public function __construct() {
        // Using file_get_contents instead of Guzzle since it's not available
    }

    // Make an HTTP request using file_get_contents
    private function makeRequest($endpoint, $params = []) {
        $url = $this->baseUrl . $endpoint;
        
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: PHP-Pokedex/1.0\r\n" .
                           "Accept: application/json\r\n",
                'timeout' => 10
            ]
        ]);

        $response = file_get_contents($url, false, $context);
        
        if ($response === false) {
            throw new Exception("Failed to fetch data from API: $url");
        }
        
        return json_decode($response, true);
    }

    public function getPokemonList($offset = 0, $limit = 24) {
        try {
            $data = $this->makeRequest('/pokemon', [
                'offset' => $offset,
                'limit' => $limit
            ]);
            
            $pokemonList = [];
            foreach ($data['results'] as $pokemon) {
                // Get Pokemon ID from URL
                $id = $this->extractIdFromUrl($pokemon['url']);
                
                $pokemonList[] = [
                    'name' => $pokemon['name'],
                    'id' => $id,
                    'image' => "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{$id}.png",
                    'url' => $pokemon['url']
                ];
            }
            
            return [
                'count' => $data['count'],
                'next' => $data['next'],
                'previous' => $data['previous'],
                'results' => $pokemonList
            ];
        } catch (\Exception $e) {
            error_log("Error fetching Pokemon list: " . $e->getMessage());
            return null;
        }
    }

    public function searchPokemon($query) {
        try {
            // First try to get exact match by name
            $data = $this->makeRequest("/pokemon/{$query}");
            
            $pokemon = $this->formatPokemonData($data);
            return [$pokemon];
        } catch (\Exception $e) {
            // If not found by name, try to search by ID
            if (is_numeric($query)) {
                try {
                    $data = $this->makeRequest("/pokemon/{$query}");
                    
                    $pokemon = $this->formatPokemonData($data);
                    return [$pokemon];
                } catch (\Exception $e2) {
                    // Pokemon not found by name or ID
                    return [];
                }
            } else {
                // Name not found, return empty array
                return [];
            }
        }
    }

    public function getPokemonById($id) {
        try {
            $data = $this->makeRequest("/pokemon/{$id}");
            return $this->formatPokemonDetailData($data);
        } catch (\Exception $e) {
            error_log("Error fetching Pokemon by ID: " . $e->getMessage());
            return null;
        }
    }

    public function getPokemonByName($name) {
        try {
            $data = $this->makeRequest("/pokemon/{$name}");
            return $this->formatPokemonDetailData($data);
        } catch (\Exception $e) {
            error_log("Error fetching Pokemon by name: " . $e->getMessage());
            return null;
        }
    }

    private function extractIdFromUrl($url) {
        $parts = explode('/', rtrim($url, '/'));
        return (int) end($parts);
    }

    private function formatPokemonData($data) {
        $id = $data['id'];
        return [
            'name' => $data['name'],
            'id' => $id,
            'image' => "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{$id}.png",
            'types' => array_map(function($type) {
                return $type['type']['name'];
            }, $data['types'])
        ];
    }

    private function formatPokemonDetailData($data) {
        $id = $data['id'];
        return [
            'name' => $data['name'],
            'id' => $id,
            'image' => "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{$id}.png",
            'height' => $data['height'],
            'weight' => $data['weight'],
            'types' => array_map(function($type) {
                return [
                    'name' => $type['type']['name'],
                    'url' => $type['type']['url']
                ];
            }, $data['types']),
            'abilities' => array_map(function($ability) {
                return [
                    'name' => $ability['ability']['name'],
                    'url' => $ability['ability']['url']
                ];
            }, $data['abilities']),
            'stats' => array_map(function($stat) {
                return [
                    'name' => $stat['stat']['name'],
                    'value' => $stat['base_stat']
                ];
            }, $data['stats'])
        ];
    }
}