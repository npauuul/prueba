<?php
include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/../models/Producto.php';

class ProductoController {

    private $db;
    private $producto;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->producto = new Producto($this->db);
    }

    public function leer() {
        $result = $this->producto->leer();
        $num = $result->rowCount();

        if ($num > 0) {
            $productos_arr = array();
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $producto_item = array(
                    'id' => $id,
                    'nombre' => $nombre,
                    'descripcion' => $descripcion,
                    'precio' => $precio,
                    'stock' => $stock,
                    'categoria_id' => $categoria_id,
                    'categoria_nombre' => $categoria_nombre
                );
                array_push($productos_arr, $producto_item);
            }
            http_response_code(200);
            echo json_encode($productos_arr);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'No se encontraron productos.']);
        }
    }

    public function crear() {
        $data = json_decode(file_get_contents("php://input"));

        if (
            !empty($data->nombre) &&
            !empty($data->precio) &&
            isset($data->stock) &&
            !empty($data->categoria_id)
        ) {
            $this->producto->nombre = $data->nombre;
            $this->producto->descripcion = !empty($data->descripcion) ? $data->descripcion : null;
            $this->producto->precio = $data->precio;
            $this->producto->stock = $data->stock;
            $this->producto->categoria_id = $data->categoria_id;

            if ($this->producto->crear()) {
                http_response_code(201);
                echo json_encode(['message' => 'Producto creado.']);
            } else {
                http_response_code(503);
                echo json_encode(['message' => 'No se pudo crear el producto.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Datos incompletos.']);
        }
    }

    public function actualizar($id) {
        $data = json_decode(file_get_contents("php://input"));

        if (
            !empty($id) &&
            !empty($data->nombre) &&
            !empty($data->precio) &&
            isset($data->stock) &&
            !empty($data->categoria_id)
        ) {
            $this->producto->id = $id;
            $this->producto->nombre = $data->nombre;
            $this->producto->descripcion = !empty($data->descripcion) ? $data->descripcion : null;
            $this->producto->precio = $data->precio;
            $this->producto->stock = $data->stock;
            $this->producto->categoria_id = $data->categoria_id;

            if ($this->producto->actualizar()) {
                http_response_code(200);
                echo json_encode(['message' => 'Producto actualizado.']);
            } else {
                http_response_code(503);
                echo json_encode(['message' => 'No se pudo actualizar el producto.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Datos incompletos.']);
        }
    }

    public function eliminar($id) {
        if (!empty($id)) {
            $this->producto->id = $id;
            if ($this->producto->eliminar()) {
                http_response_code(200);
                echo json_encode(['message' => 'Producto eliminado.']);
            } else {
                http_response_code(503);
                echo json_encode(['message' => 'No se pudo eliminar el producto.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'ID de producto no proporcionado.']);
        }
    }
}
