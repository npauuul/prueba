<?php

// Incluir archivos necesarios
include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {

    public function registrar() {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Methods: POST');

        $database = new Database();
        $db = $database->connect();

        $usuario = new Usuario($db);

        // Obtener datos del POST
        $data = json_decode(file_get_contents("php://input"));

        if (
            !empty($data->nombre) &&
            !empty($data->email) &&
            !empty($data->contrasena)
        ) {
            // Asignar valores
            $usuario->nombre = $data->nombre;
            $usuario->email = $data->email;
            $usuario->contrasena = $data->contrasena;
            $usuario->direccion = !empty($data->direccion) ? $data->direccion : null;
            $usuario->telefono = !empty($data->telefono) ? $data->telefono : null;
            $usuario->rol = !empty($data->rol) ? $data->rol : 'cliente';

            // Verificar si el email ya existe
            if ($usuario->obtenerPorEmail($usuario->email)) {
                http_response_code(400); // Bad Request
                echo json_encode(['message' => 'El email ya está registrado.']);
                return;
            }

            // Crear el usuario
            if ($usuario->crear()) {
                http_response_code(201); // Created
                echo json_encode(['message' => 'Usuario creado exitosamente.']);
            } else {
                http_response_code(503); // Service Unavailable
                echo json_encode(['message' => 'No se pudo crear el usuario.']);
            }
        } else {
            http_response_code(400); // Bad Request
            echo json_encode(['message' => 'Datos incompletos. Por favor, proporcione nombre, email y contraseña.']);
        }
    }

    public function login() {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Methods: POST');

        $database = new Database();
        $db = $database->connect();

        $usuario = new Usuario($db);

        $data = json_decode(file_get_contents("php://input"));

        if (!empty($data->email) && !empty($data->contrasena)) {
            $user_data = $usuario->obtenerPorEmail($data->email);

            if ($user_data && password_verify($data->contrasena, $user_data['contrasena'])) {
                // En una aplicación real, aquí se generaría y devolvería un token JWT.
                http_response_code(200);
                echo json_encode([
                    'message' => 'Inicio de sesión exitoso.',
                    'usuario' => [
                        'id' => $user_data['id'],
                        'nombre' => $user_data['nombre'],
                        'email' => $user_data['email'],
                        'rol' => $user_data['rol']
                    ]
                ]);
            } else {
                http_response_code(401); // Unauthorized
                echo json_encode(['message' => 'Credenciales incorrectas.']);
            }
        } else {
            http_response_code(400); // Bad Request
            echo json_encode(['message' => 'Datos incompletos. Por favor, proporcione email y contraseña.']);
        }
    }
}
