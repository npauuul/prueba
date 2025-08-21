<?php
include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/../models/Carrito.php';

class CarritoController {

    private $db;
    private $carrito;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->carrito = new Carrito($this->db);
    }

    // Método para obtener el usuario_id. Simula la autenticación.
    // En una app real, se obtendría del token JWT o de la sesión.
    private function obtenerUsuarioId() {
        // Para este ejemplo, lo leeremos de un header o un parámetro GET/POST
        // Esto NO es seguro para producción.
        return $_REQUEST['usuario_id'] ?? null;
    }

    public function ver() {
        $this->carrito->usuario_id = $this->obtenerUsuarioId();
        if (!$this->carrito->usuario_id) {
            http_response_code(401);
            echo json_encode(['message' => 'No autorizado. Se requiere usuario_id.']);
            return;
        }

        $carrito_id = $this->carrito->obtenerOCrearPorUsuario();
        if (!$carrito_id) {
            http_response_code(500);
            echo json_encode(['message' => 'No se pudo obtener o crear el carrito.']);
            return;
        }

        $result = $this->carrito->obtenerDetalles($carrito_id);
        $num = $result->rowCount();

        if ($num > 0) {
            $detalles_arr = [];
            $total_carrito = 0;
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $detalle_item = [
                    'detalle_id' => $id,
                    'producto_id' => $producto_id,
                    'producto_nombre' => $producto_nombre,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio_unitario,
                    'subtotal' => $subtotal
                ];
                $total_carrito += $subtotal;
                array_push($detalles_arr, $detalle_item);
            }
            http_response_code(200);
            echo json_encode(['detalles' => $detalles_arr, 'total' => $total_carrito]);
        } else {
            http_response_code(200);
            echo json_encode(['detalles' => [], 'total' => 0, 'message' => 'El carrito está vacío.']);
        }
    }

    public function agregar() {
        $this->carrito->usuario_id = $this->obtenerUsuarioId();
        if (!$this->carrito->usuario_id) {
            http_response_code(401);
            echo json_encode(['message' => 'No autorizado. Se requiere usuario_id.']);
            return;
        }

        $data = json_decode(file_get_contents("php://input"));

        if (!empty($data->producto_id) && !empty($data->cantidad) && $data->cantidad > 0) {
            $carrito_id = $this->carrito->obtenerOCrearPorUsuario();
            $this->carrito->producto_id = $data->producto_id;
            $this->carrito->cantidad = $data->cantidad;

            if ($this->carrito->agregarProducto($carrito_id)) {
                http_response_code(200);
                echo json_encode(['message' => 'Producto agregado al carrito.']);
            } else {
                http_response_code(503);
                echo json_encode(['message' => 'No se pudo agregar el producto.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Datos incompletos o inválidos.']);
        }
    }

    public function eliminar($detalle_id) {
        $this->carrito->usuario_id = $this->obtenerUsuarioId();
        if (!$this->carrito->usuario_id) {
            http_response_code(401);
            echo json_encode(['message' => 'No autorizado. Se requiere usuario_id.']);
            return;
        }

        if (!empty($detalle_id)) {
            // Aquí faltaría una validación para asegurar que el detalle_id
            // pertenece al carrito del usuario autenticado.
            if ($this->carrito->eliminarProducto($detalle_id)) {
                http_response_code(200);
                echo json_encode(['message' => 'Producto eliminado del carrito.']);
            } else {
                http_response_code(503);
                echo json_encode(['message' => 'No se pudo eliminar el producto.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'ID de detalle no proporcionado.']);
        }
    }
}
