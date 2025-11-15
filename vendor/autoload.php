<?php
// Guzzle 7.0+ HTTP client implementation for our Pokedex
// This is a simplified version focusing on what we need for the Pokemon API

class GuzzleHttpClient {
    private $baseUri;
    private $timeout;

    public function __construct($config = []) {
        $this->baseUri = $config['base_uri'] ?? '';
        $this->timeout = $config['timeout'] ?? 30;
    }

    public function request($method, $uri, $options = []) {
        $url = $this->baseUri . $uri;
        
        // Handle query parameters
        if (isset($options['query']) && !empty($options['query'])) {
            $queryString = http_build_query($options['query']);
            $url .= '?' . $queryString;
        }

        // Set up context for file_get_contents
        $contextOptions = [
            'http' => [
                'method' => $method,
                'timeout' => $this->timeout,
                'header' => [
                    'User-Agent: PHP-Pokedex/1.0',
                    'Accept: application/json'
                ]
            ]
        ];

        // Handle request body if needed
        if (isset($options['body'])) {
            $contextOptions['http']['content'] = $options['body'];
            $contextOptions['http']['header'][] = 'Content-Type: application/json';
        }

        $context = stream_context_create($contextOptions);

        $response = file_get_contents($url, false, $context);

        if ($response === false) {
            throw new Exception("Failed to make request to: $url");
        }

        $responseCode = $this->getLastHttpResponseCode();
        
        return new GuzzleResponse($responseCode, $response);
    }

    private function getLastHttpResponseCode() {
        $headers = $http_response_header ?? [];
        $statusCode = 200; // Default to 200 if we can't determine
        
        foreach ($headers as $header) {
            if (strpos($header, 'HTTP/') === 0) {
                preg_match('/\d+/', $header, $matches);
                if (isset($matches[0])) {
                    $statusCode = (int)$matches[0];
                    break;
                }
            }
        }
        
        return $statusCode;
    }
}

class GuzzleResponse {
    private $statusCode;
    private $body;

    public function __construct($statusCode, $body) {
        $this->statusCode = $statusCode;
        $this->body = $body;
    }

    public function getBody() {
        return $this->body;
    }

    public function getStatusCode() {
        return $this->statusCode;
    }
}

// Autoloader for the Guzzle-like functionality
spl_autoload_register(function ($class) {
    $prefix = 'GuzzleHttp\\';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return; // Not a Guzzle class, ignore
    }

    $relativeClass = substr($class, $len);
    $file = __DIR__ . '/vendor/guzzle/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});