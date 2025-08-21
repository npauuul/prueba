<?php

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

include_once __DIR__ . '/../controllers/ProductoController.php';

$request_uri = explode('?', $_SERVER['REQUEST_URI'], 2);
$path = trim($request_uri[0], '/');
$segments = explode('/', $path);

$resource = $segments[0] ?? '';
$id = $segments[1] ?? null;

$controller = new ProductoController();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $controller->leer();
        break;
    case 'POST':
        $controller->crear();
        break;
    case 'PUT':
        if ($id) {
            $controller->actualizar($id);
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Se requiere un ID de producto para actualizar.']);
        }
        break;
    case 'DELETE':
        if ($id) {
            $controller->eliminar($id);
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Se requiere un ID de producto para eliminar.']);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['message' => 'Método no permitido.']);
        break;
}
