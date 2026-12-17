<?php
header('Content-Type: application/json; charset=utf-8');

function responder($codigo, $datos)
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    responder(405, ['ok' => false, 'mensaje' => 'Método no permitido.']);
}

$entrada = $_POST;
if (empty($entrada)) {
    $json = json_decode(file_get_contents('php://input'), true);
    $entrada = is_array($json) ? $json : [];
}

$entrada = array_change_key_case($entrada, CASE_LOWER);

function campo($entrada, $clave)
{
    return isset($entrada[$clave]) && is_string($entrada[$clave]) ? trim($entrada[$clave]) : '';
}

$nombre  = campo($entrada, 'nombre');
$email   = campo($entrada, 'email');
$mensaje = campo($entrada, 'mensaje');

$errores = [];

if ($nombre === '') {
    $errores['nombre'] = 'El nombre es obligatorio.';
} elseif (mb_strlen($nombre, 'UTF-8') > 100) {
    $errores['nombre'] = 'El nombre no puede superar los 100 caracteres.';
}

if ($email !== '') {
    if (mb_strlen($email, 'UTF-8') > 150) {
        $errores['email'] = 'El email no puede superar los 150 caracteres.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = 'Correo electrónico inválido.';
    }
}

if ($mensaje === '') {
    $errores['mensaje'] = 'El mensaje es obligatorio.';
} elseif (mb_strlen($mensaje, 'UTF-8') > 2000) {
    $errores['mensaje'] = 'El mensaje no puede superar los 2000 caracteres.';
}

if ($errores) {
    responder(422, ['ok' => false, 'mensaje' => 'Revisa los datos.', 'errores' => $errores]);
}

try {
    require __DIR__ . '/connection.php';

    $stmt = $pdo->prepare(
        'INSERT INTO Contactos (nombre, email, mensaje)
         VALUES (:nombre, :email, :mensaje)'
    );
    $stmt->execute([
        ':nombre'  => $nombre,
        ':email'   => $email === '' ? null : $email,
        ':mensaje' => $mensaje,
    ]);
} catch (PDOException $e) {
    if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
        responder(409, [
            'ok'      => false,
            'mensaje' => 'Revisa los datos.',
            'errores' => ['email' => 'Este email ya fue registrado.'],
        ]);
    }
    error_log('Error al guardar contacto: ' . $e->getMessage());
    responder(500, ['ok' => false, 'mensaje' => 'No se pudo guardar el mensaje. Intenta más tarde.']);
}

responder(201, ['ok' => true, 'mensaje' => 'Mensaje enviado correctamente.']);