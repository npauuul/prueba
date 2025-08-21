<?php
$db_file = 'asistencia.db';
$db_exists = file_exists($db_file);

try {
    $pdo = new PDO('sqlite:' . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (!$db_exists) {
        $query = "
        CREATE TABLE asistencias (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nombre_empleado TEXT NOT NULL,
            fecha TEXT NOT NULL,
            hora_entrada TEXT,
            hora_salida TEXT,
            estado TEXT
        );
        ";
        $pdo->exec($query);
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    die();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Asistencia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Control de Asistencia</h1>
        <form action="registrar.php" method="post">
            <label for="nombre_empleado">Nombre del Empleado:</label>
            <input type="text" id="nombre_empleado" name="nombre_empleado" required>

            <button type="submit" name="accion" value="entrada">Registrar Entrada</button>
            <button type="submit" name="accion" value="salida">Registrar Salida</button>
        </form>
        <a href="registros.php" class="view-records">Ver Registros de Asistencia</a>
    </div>
</body>
</html>
