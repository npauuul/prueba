<?php

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

include_once __DIR__ . '/../controllers/PedidoController.php';

$method = $_SERVER['REQUEST_METHOD'];
$controller = new PedidoController();

switch ($method) {
    case 'POST':
        // La acción por defecto es crear un pedido
        $controller->crear();
        break;

    // Aquí se podrían añadir rutas GET para ver pedidos
    // case 'GET':
    //     // Lógica para ver pedidos...
    //     break;

    default:
        http_response_code(405);
        echo json_encode(['message' => 'Método no permitido.']);
        break;
}
