<?php

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

include_once __DIR__ . '/../controllers/UsuarioController.php';

// Analizar la URL para determinar la acción
$request_uri = explode('?', $_SERVER['REQUEST_URI'], 2);
$path = trim($request_uri[0], '/');
$segments = explode('/', $path);

// El endpoint de registro sería algo como 'api/usuarios/registrar'
// Asumimos que un re-direccionamiento (ej. .htaccess) quitará 'api'
// y dirigirá a un script principal que incluya este archivo.
// Por simplicidad, aquí manejaremos la ruta 'usuarios/registrar'

$resource = $segments[0] ?? '';
$action = $segments[1] ?? '';

if ($resource === 'usuarios' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new UsuarioController();
    if ($action === 'registrar') {
        $controller->registrar();
    } elseif ($action === 'login') {
        $controller->login();
    } else {
        http_response_code(404);
        echo json_encode(['message' => 'Endpoint no encontrado']);
    }
} else {
    // Si no es una ruta de usuarios, se podría incluir otro archivo de rutas
    // o simplemente devolver un 404.
    http_response_code(404);
    echo json_encode(['message' => 'Ruta no encontrada']);
}
