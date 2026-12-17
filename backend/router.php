<?php
$origen = getenv('FRONTEND_ORIGIN') ?: '*';
header("Access-Control-Allow-Origin: $origen");
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    return true;
}

$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$endpoints = [
    '/api/contacto' => __DIR__ . '/server.php',
];

if (isset($endpoints[$ruta])) {
    require $endpoints[$ruta];
    return true;
}

header('Content-Type: application/json; charset=utf-8');
http_response_code(404);
echo json_encode(['ok' => false, 'mensaje' => 'Endpoint no encontrado.'], JSON_UNESCAPED_UNICODE);
return true;
