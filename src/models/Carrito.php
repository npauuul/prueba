<?php

class Carrito {
    private $conn;
    private $tabla_carritos = 'carritos';
    private $tabla_detalles = 'carrito_detalles';

    // Propiedades
    public $id;
    public $usuario_id;
    public $producto_id;
    public $cantidad;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtener o crear un carrito para un usuario
    public function obtenerOCrearPorUsuario() {
        // Primero, intentar obtener el carrito existente
        $query = 'SELECT id FROM ' . $this->tabla_carritos . ' WHERE usuario_id = :usuario_id LIMIT 1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $this->usuario_id);
        $stmt->execute();

        $carrito = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($carrito) {
            return $carrito['id'];
        } else {
            // Si no existe, crear uno nuevo
            $query_create = 'INSERT INTO ' . $this->tabla_carritos . ' (usuario_id) VALUES (:usuario_id)';
            $stmt_create = $this->conn->prepare($query_create);
            $stmt_create->bindParam(':usuario_id', $this->usuario_id);
            if ($stmt_create->execute()) {
                return $this->conn->lastInsertId();
            }
            return false;
        }
    }

    // Agregar producto al carrito
    public function agregarProducto($carrito_id) {
        // Verificar si el producto ya está en el carrito
        $query_check = 'SELECT id, cantidad FROM ' . $this->tabla_detalles . ' WHERE carrito_id = :carrito_id AND producto_id = :producto_id';
        $stmt_check = $this->conn->prepare($query_check);
        $stmt_check->bindParam(':carrito_id', $carrito_id);
        $stmt_check->bindParam(':producto_id', $this->producto_id);
        $stmt_check->execute();
        $item_existente = $stmt_check->fetch(PDO::FETCH_ASSOC);

        // Obtener el precio del producto
        $query_precio = 'SELECT precio FROM productos WHERE id = :producto_id';
        $stmt_precio = $this->conn->prepare($query_precio);
        $stmt_precio->bindParam(':producto_id', $this->producto_id);
        $stmt_precio->execute();
        $producto = $stmt_precio->fetch(PDO::FETCH_ASSOC);
        if (!$producto) {
            return false; // El producto no existe
        }
        $precio_unitario = $producto['precio'];

        if ($item_existente) {
            // Si existe, actualizar la cantidad
            $nueva_cantidad = $item_existente['cantidad'] + $this->cantidad;
            $query_update = 'UPDATE ' . $this->tabla_detalles . ' SET cantidad = :cantidad WHERE id = :id';
            $stmt_update = $this->conn->prepare($query_update);
            $stmt_update->bindParam(':cantidad', $nueva_cantidad);
            $stmt_update->bindParam(':id', $item_existente['id']);
            return $stmt_update->execute();
        } else {
            // Si no existe, insertar un nuevo detalle
            $query_insert = 'INSERT INTO ' . $this->tabla_detalles . ' (carrito_id, producto_id, cantidad, precio_unitario) VALUES (:carrito_id, :producto_id, :cantidad, :precio_unitario)';
            $stmt_insert = $this->conn->prepare($query_insert);
            $stmt_insert->bindParam(':carrito_id', $carrito_id);
            $stmt_insert->bindParam(':producto_id', $this->producto_id);
            $stmt_insert->bindParam(':cantidad', $this->cantidad);
            $stmt_insert->bindParam(':precio_unitario', $precio_unitario);
            return $stmt_insert->execute();
        }
    }

    // Obtener detalles del carrito
    public function obtenerDetalles($carrito_id) {
        $query = 'SELECT
                cd.id,
                cd.producto_id,
                p.nombre as producto_nombre,
                cd.cantidad,
                cd.precio_unitario,
                (cd.cantidad * cd.precio_unitario) as subtotal
            FROM
                ' . $this->tabla_detalles . ' cd
            JOIN
                productos p ON cd.producto_id = p.id
            WHERE
                cd.carrito_id = :carrito_id';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':carrito_id', $carrito_id);
        $stmt->execute();
        return $stmt;
    }

    // Eliminar un producto del carrito
    public function eliminarProducto($detalle_id) {
        $query = 'DELETE FROM ' . $this->tabla_detalles . ' WHERE id = :id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $detalle_id);
        return $stmt->execute();
    }

    // Vaciar carrito
    public function vaciar($carrito_id) {
        $query = 'DELETE FROM ' . $this->tabla_detalles . ' WHERE carrito_id = :carrito_id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':carrito_id', $carrito_id);
        return $stmt->execute();
    }
}
