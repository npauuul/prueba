<?php
include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/../models/Categoria.php';

class CategoriaController {

    private $db;
    private $categoria;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->categoria = new Categoria($this->db);
    }

    public function leer() {
        $result = $this->categoria->leer();
        $num = $result->rowCount();

        if ($num > 0) {
            $categorias_arr = array();
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $categoria_item = array(
                    'id' => $id,
                    'nombre' => $nombre,
                    'descripcion' => $descripcion
                );
                array_push($categorias_arr, $categoria_item);
            }
            http_response_code(200);
            echo json_encode($categorias_arr);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'No se encontraron categorías.']);
        }
    }

    public function crear() {
        $data = json_decode(file_get_contents("php://input"));

        if (!empty($data->nombre)) {
            $this->categoria->nombre = $data->nombre;
            $this->categoria->descripcion = !empty($data->descripcion) ? $data->descripcion : null;

            if ($this->categoria->crear()) {
                http_response_code(201);
                echo json_encode(['message' => 'Categoría creada.']);
            } else {
                http_response_code(503);
                echo json_encode(['message' => 'No se pudo crear la categoría.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Datos incompletos.']);
        }
    }

    public function actualizar($id) {
        $data = json_decode(file_get_contents("php://input"));

        if (!empty($id) && !empty($data->nombre)) {
            $this->categoria->id = $id;
            $this->categoria->nombre = $data->nombre;
            $this->categoria->descripcion = !empty($data->descripcion) ? $data->descripcion : null;

            if ($this->categoria->actualizar()) {
                http_response_code(200);
                echo json_encode(['message' => 'Categoría actualizada.']);
            } else {
                http_response_code(503);
                echo json_encode(['message' => 'No se pudo actualizar la categoría.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Datos incompletos.']);
        }
    }

    public function eliminar($id) {
        if (!empty($id)) {
            $this->categoria->id = $id;
            if ($this->categoria->eliminar()) {
                http_response_code(200);
                echo json_encode(['message' => 'Categoría eliminada.']);
            } else {
                http_response_code(503);
                echo json_encode(['message' => 'No se pudo eliminar la categoría.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'ID de categoría no proporcionado.']);
        }
    }
}
