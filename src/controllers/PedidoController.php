<?php
include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/../models/Pedido.php';

class PedidoController {

    private $db;
    private $pedido;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->pedido = new Pedido($this->db);
    }

    // Simula la autenticación
    private function obtenerUsuarioId() {
        return $_REQUEST['usuario_id'] ?? null;
    }

    public function crear() {
        $data = json_decode(file_get_contents("php://input"));
        $usuario_id = $this->obtenerUsuarioId();

        if (!$usuario_id) {
            http_response_code(401);
            echo json_encode(['message' => 'No autorizado. Se requiere usuario_id.']);
            return;
        }

        if (!empty($data->direccion_envio) && !empty($data->metodo_pago)) {
            $this->pedido->usuario_id = $usuario_id;
            $this->pedido->direccion_envio = $data->direccion_envio;
            $this->pedido->metodo_pago = $data->metodo_pago;

            if ($this->pedido->crearDesdeCarrito()) {
                http_response_code(201);
                echo json_encode([
                    'message' => 'Pedido creado exitosamente.',
                    'pedido_id' => $this->pedido->id
                ]);
            } else {
                http_response_code(503);
                // El mensaje de error podría ser más específico
                echo json_encode(['message' => 'No se pudo crear el pedido. Verifique el stock o el contenido del carrito.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Datos incompletos. Se requiere direccion_envio y metodo_pago.']);
        }
    }
}
