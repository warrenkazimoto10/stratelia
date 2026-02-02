<?php
/**
 * Point d'entrée principal de l'API Stratelia
 * Redirige vers les différents endpoints
 */

header('Content-Type: application/json; charset=utf-8');

$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);

// Router simple
if (strpos($path, '/sous-actions') !== false) {
    require_once __DIR__ . '/sous-actions.php';
} else {
    // Page d'accueil de l'API
    $response = [
        'success' => true,
        'message' => 'API Stratelia - Sous-Actions',
        'version' => '1.0.0',
        'endpoints' => [
            'GET /api/sous-actions' => 'Liste des sous-actions avec pagination',
            'GET /api/sous-actions/hierarchy?code=CODE' => 'Hiérarchie par code',
            'GET /api/sous-actions/hierarchy?id=ID' => 'Hiérarchie par ID'
        ],
        'timestamp' => date('c')
    ];
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
