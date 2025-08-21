<?php

class Usuario {
    private $conn;
    private $table = 'usuarios';

    // Propiedades del usuario
    public $id;
    public $nombre;
    public $email;
    public $contrasena;
    public $direccion;
    public $telefono;
    public $rol;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Crear un nuevo usuario
    public function crear() {
        $query = 'INSERT INTO ' . $this->table . '
            SET
                nombre = :nombre,
                email = :email,
                contrasena = :contrasena,
                direccion = :direccion,
                telefono = :telefono,
                rol = :rol';

        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->contrasena = htmlspecialchars(strip_tags($this->contrasena));
        $this->direccion = htmlspecialchars(strip_tags($this->direccion));
        $this->telefono = htmlspecialchars(strip_tags($this->telefono));
        $this->rol = htmlspecialchars(strip_tags($this->rol));

        // Hash de la contraseña
        $this->contrasena = password_hash($this->contrasena, PASSWORD_BCRYPT);

        // Vincular parámetros
        $stmt->bindParam(':nombre', $this->nombre);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':contrasena', $this->contrasena);
        $stmt->bindParam(':direccion', $this->direccion);
        $stmt->bindParam(':telefono', $this->telefono);
        $stmt->bindParam(':rol', $this->rol);

        if ($stmt->execute()) {
            return true;
        }

        // Imprimir error si algo sale mal
        printf("Error: %s.\n", $stmt->error);

        return false;
    }

    // Obtener usuario por email
    public function obtenerPorEmail($email) {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE email = :email LIMIT 1';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
