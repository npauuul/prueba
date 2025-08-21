<?php

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

include_once __DIR__ . '/../controllers/CarritoController.php';

$request_uri = explode('?', $_SERVER['REQUEST_URI'], 2);
$path = trim($request_uri[0], '/');
$segments = explode('/', $path); // ej: ['carrito', '123', 'item', '45']

$controller = new CarritoController();
$method = $_SERVER['REQUEST_METHOD'];

// Este enrutador es una simplificación.
// GET /carrito -> ver()
// POST /carrito/agregar -> agregar()
// DELETE /carrito/item/{detalle_id} -> eliminar(detalle_id)

$action = $segments[1] ?? 'ver'; // Por defecto, la acción es 'ver'
$param = $segments[2] ?? null;

switch ($method) {
    case 'GET':
        $controller->ver();
        break;
    case 'POST':
        if ($action === 'agregar') {
            $controller->agregar();
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Acción no encontrada.']);
        }
        break;
    case 'DELETE':
        // Asume una ruta como /carrito/item/{detalle_id}
        if ($action === 'item' && $param) {
            $controller->eliminar($param);
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Se requiere un ID de item para eliminar.']);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['message' => 'Método no permitido.']);
        break;
}
