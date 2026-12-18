<?php
/**
 * Endpoint de prueba.
 * Devuelve JSON para demostrar la comunicación entre JavaScript y PHP.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Este endpoint de demostración solo acepta solicitudes GET.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');

    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido. Utiliza GET.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(200);

$response = [
    'success' => true,
    'message' => '¡Conexión correcta! PHP respondió a la petición Fetch.',
    'app' => 'Mi Proyecto Base',
    'timestamp' => date(DATE_ATOM),
];

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
