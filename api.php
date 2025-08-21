<?php

// Este sería el punto de entrada principal para todas las peticiones a la API.
// Un servidor web (como Apache o Nginx) se configuraría para redirigir
// todas las peticiones de la API (ej. /api/*) a este script.

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods, Authorization, X-Requested-With');

// Manejar petición OPTIONS pre-vuelo para CORS
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Analizar la URL para determinar el recurso solicitado
$request_uri = explode('?', $_SERVER['REQUEST_URI'], 2);
// Quitamos el prefijo '/api/' si existe para simplificar el enrutamiento
$path = str_replace('/api/', '', trim($request_uri[0], '/'));
$segments = explode('/', $path);

$resource = $segments[0] ?? '';

// Cargar el archivo de rutas correspondiente al recurso
switch ($resource) {
    case 'usuarios':
        // Para que el enrutador interno funcione, necesitamos re-simular la ruta sin el prefijo 'api'
        // Esto es una simplificación. Un enrutador real manejaría esto de forma más elegante.
        $_SERVER['REQUEST_URI'] = str_replace('/api', '', $_SERVER['REQUEST_URI']);
        include __DIR__ . '/src/routes/usuarios.php';
        break;

    // Aquí se podrían añadir más casos para otros recursos como 'productos', 'pedidos', etc.
    case 'categorias':
        $_SERVER['REQUEST_URI'] = str_replace('/api/categorias', '', $_SERVER['REQUEST_URI']);
        include __DIR__ . '/src/routes/categorias.php';
        break;

    case 'productos':
        $_SERVER['REQUEST_URI'] = str_replace('/api/productos', '', $_SERVER['REQUEST_URI']);
        include __DIR__ . '/src/routes/productos.php';
        break;

    case 'carrito':
        $_SERVER['REQUEST_URI'] = str_replace('/api/carrito', '', $_SERVER['REQUEST_URI']);
        include __DIR__ . '/src/routes/carrito.php';
        break;

    case 'pedidos':
        $_SERVER['REQUEST_URI'] = str_replace('/api/pedidos', '', $_SERVER['REQUEST_URI']);
        include __DIR__ . '/src/routes/pedidos.php';
        break;

    default:
        http_response_code(404);
        echo json_encode(['message' => 'Recurso no encontrado']);
        break;
}
