<?php

class Producto {
    private $conn;
    private $table = 'productos';

    // Propiedades
    public $id;
    public $nombre;
    public $descripcion;
    public $precio;
    public $stock;
    public $categoria_id;
    public $categoria_nombre; // Para joins

    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtener productos
    public function leer() {
        $query = 'SELECT
                c.nombre as categoria_nombre,
                p.id,
                p.nombre,
                p.descripcion,
                p.precio,
                p.stock,
                p.categoria_id,
                p.fecha_creacion
            FROM
                ' . $this->table . ' p
            LEFT JOIN
                categorias c ON p.categoria_id = c.id
            ORDER BY
                p.fecha_creacion DESC';

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Obtener un producto
    public function leer_uno() {
        $query = 'SELECT
                c.nombre as categoria_nombre,
                p.id,
                p.nombre,
                p.descripcion,
                p.precio,
                p.stock,
                p.categoria_id,
                p.fecha_creacion
            FROM
                ' . $this->table . ' p
            LEFT JOIN
                categorias c ON p.categoria_id = c.id
            WHERE
                p.id = ?
            LIMIT 1';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->nombre = $row['nombre'];
            $this->descripcion = $row['descripcion'];
            $this->precio = $row['precio'];
            $this->stock = $row['stock'];
            $this->categoria_id = $row['categoria_id'];
            $this->categoria_nombre = $row['categoria_nombre'];
        }
    }

    // Crear producto
    public function crear() {
        $query = 'INSERT INTO ' . $this->table . '
            SET
                nombre = :nombre,
                descripcion = :descripcion,
                precio = :precio,
                stock = :stock,
                categoria_id = :categoria_id';

        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
        $this->precio = htmlspecialchars(strip_tags($this->precio));
        $this->stock = htmlspecialchars(strip_tags($this->stock));
        $this->categoria_id = htmlspecialchars(strip_tags($this->categoria_id));

        // Vincular parámetros
        $stmt->bindParam(':nombre', $this->nombre);
        $stmt->bindParam(':descripcion', $this->descripcion);
        $stmt->bindParam(':precio', $this->precio);
        $stmt->bindParam(':stock', $this->stock);
        $stmt->bindParam(':categoria_id', $this->categoria_id);

        if ($stmt->execute()) {
            return true;
        }
        printf("Error: %s.\n", $stmt->error);
        return false;
    }

    // Actualizar producto
    public function actualizar() {
        $query = 'UPDATE ' . $this->table . '
            SET
                nombre = :nombre,
                descripcion = :descripcion,
                precio = :precio,
                stock = :stock,
                categoria_id = :categoria_id
            WHERE
                id = :id';

        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
        $this->precio = htmlspecialchars(strip_tags($this->precio));
        $this->stock = htmlspecialchars(strip_tags($this->stock));
        $this->categoria_id = htmlspecialchars(strip_tags($this->categoria_id));

        // Vincular parámetros
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':nombre', $this->nombre);
        $stmt->bindParam(':descripcion', $this->descripcion);
        $stmt->bindParam(':precio', $this->precio);
        $stmt->bindParam(':stock', $this->stock);
        $stmt->bindParam(':categoria_id', $this->categoria_id);

        if ($stmt->execute()) {
            return true;
        }
        printf("Error: %s.\n", $stmt->error);
        return false;
    }

    // Eliminar producto
    public function eliminar() {
        $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        printf("Error: %s.\n", $stmt->error);
        return false;
    }
}
