<?php
echo "<h1>Pokedex Application Test</h1>";

// Test if files exist and are accessible
$required_files = [
    'index.php',
    'vendor/autoload.php',
    'classes/PokemonAPI.php',
    'api/pokemon.php',
    'api/search.php',
    'api/pokemon_detail.php',
    'js/main.js',
    'css/style.css'
];

echo "<h2>Checking required files:</h2>";
foreach ($required_files as $file) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✓ $file exists</p>";
    } else {
        echo "<p style='color: red;'>✗ $file missing</p>";
    }
}

echo "<br><h2>Testing Pokemon API connection:</h2>";
try {
    require_once 'vendor/autoload.php';
    require_once 'classes/PokemonAPI.php';
    
    $api = new PokemonAPI();
    
    // Test fetching a single Pokemon to validate API connection
    $charizard = $api->getPokemonByName('charizard');
    if ($charizard) {
        echo "<p style='color: green;'>✓ API connection successful! Retrieved: " . $charizard['name'] . "</p>";
        echo "<p>Type(s): " . implode(', ', array_column($charizard['types'], 'name')) . "</p>";
    } else {
        echo "<p style='color: orange;'>? API connection - Pokemon data not retrieved (could be network issue)</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ API connection failed: " . $e->getMessage() . "</p>";
}

echo "<br><h2>Project Structure:</h2>";
echo "<pre>";
$dir = new RecursiveDirectoryIterator('.');
$iterator = new RecursiveIteratorIterator($dir);
foreach ($iterator as $file) {
    if ($file->isFile()) {
        $relPath = substr($file->getPathname(), strlen(getcwd()) + 1);
        echo $relPath . "\n";
    }
}
echo "</pre>";