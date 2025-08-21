<?php

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

include_once __DIR__ . '/../controllers/CategoriaController.php';

$request_uri = explode('?', $_SERVER['REQUEST_URI'], 2);
$path = trim($request_uri[0], '/');
$segments = explode('/', $path);

$resource = $segments[0] ?? '';
$id = $segments[1] ?? null;

$controller = new CategoriaController();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // No se necesita ID para listar todas las categorías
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
            echo json_encode(['message' => 'Se requiere un ID de categoría para actualizar.']);
        }
        break;
    case 'DELETE':
        if ($id) {
            $controller->eliminar($id);
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Se requiere un ID de categoría para eliminar.']);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['message' => 'Método no permitido.']);
        break;
}
