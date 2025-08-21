<?php
include_once __DIR__ . '/Carrito.php';

class Pedido {
    private $conn;
    private $tabla_pedidos = 'pedidos';
    private $tabla_detalles = 'pedido_detalles';

    // Propiedades
    public $id;
    public $usuario_id;
    public $direccion_envio;
    public $total;
    public $metodo_pago;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function crearDesdeCarrito() {
        $this->conn->beginTransaction();

        try {
            // 1. Obtener el carrito y sus detalles
            $carrito = new Carrito($this->conn);
            $carrito->usuario_id = $this->usuario_id;
            $carrito_id = $carrito->obtenerOCrearPorUsuario();
            $detalles_stmt = $carrito->obtenerDetalles($carrito_id);
            $detalles = $detalles_stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($detalles) === 0) {
                throw new Exception("El carrito está vacío.");
            }

            // 2. Calcular el total
            $this->total = array_reduce($detalles, function ($sum, $item) {
                return $sum + $item['subtotal'];
            }, 0);

            // 3. Crear el pedido en la tabla `pedidos`
            $query_pedido = 'INSERT INTO ' . $this->tabla_pedidos . ' (usuario_id, direccion_envio, total) VALUES (:usuario_id, :direccion_envio, :total)';
            $stmt_pedido = $this->conn->prepare($query_pedido);
            $stmt_pedido->bindParam(':usuario_id', $this->usuario_id);
            $stmt_pedido->bindParam(':direccion_envio', $this->direccion_envio);
            $stmt_pedido->bindParam(':total', $this->total);
            $stmt_pedido->execute();
            $pedido_id = $this->conn->lastInsertId();

            // 4. Insertar detalles del pedido y actualizar stock
            $query_detalle = 'INSERT INTO ' . $this->tabla_detalles . ' (pedido_id, producto_id, cantidad, precio_unitario) VALUES (:pedido_id, :producto_id, :cantidad, :precio_unitario)';
            $query_stock = 'UPDATE productos SET stock = stock - :cantidad WHERE id = :producto_id AND stock >= :cantidad';

            foreach ($detalles as $item) {
                // Insertar detalle
                $stmt_detalle = $this->conn->prepare($query_detalle);
                $stmt_detalle->bindParam(':pedido_id', $pedido_id);
                $stmt_detalle->bindParam(':producto_id', $item['producto_id']);
                $stmt_detalle->bindParam(':cantidad', $item['cantidad']);
                $stmt_detalle->bindParam(':precio_unitario', $item['precio_unitario']);
                $stmt_detalle->execute();

                // Actualizar stock
                $stmt_stock = $this->conn->prepare($query_stock);
                $stmt_stock->bindParam(':cantidad', $item['cantidad']);
                $stmt_stock->bindParam(':producto_id', $item['producto_id']);
                $stmt_stock->execute();

                // Si la actualización de stock falla (ej. no hay suficiente), lanzar excepción
                if ($stmt_stock->rowCount() === 0) {
                    throw new Exception("Stock insuficiente para el producto ID: " . $item['producto_id']);
                }
            }

            // 5. Crear el registro de pago
            $query_pago = 'INSERT INTO pagos (pedido_id, monto, metodo_pago, estado_pago) VALUES (:pedido_id, :monto, :metodo_pago, "completado")';
            $stmt_pago = $this->conn->prepare($query_pago);
            $stmt_pago->bindParam(':pedido_id', $pedido_id);
            $stmt_pago->bindParam(':monto', $this->total);
            $stmt_pago->bindParam(':metodo_pago', $this->metodo_pago);
            $stmt_pago->execute();

            // 6. Vaciar el carrito
            $carrito->vaciar($carrito_id);

            // 7. Si todo fue bien, confirmar la transacción
            $this->conn->commit();
            $this->id = $pedido_id;
            return true;

        } catch (Exception $e) {
            // 8. Si algo falla, revertir la transacción
            $this->conn->rollBack();
            // Opcional: registrar el error $e->getMessage()
            return false;
        }
    }
}
