<?php
date_default_timezone_set('America/Mexico_City'); // Ajusta a tu zona horaria

$db_file = 'asistencia.db';
$pdo = new PDO('sqlite:' . $db_file);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST['accion'])) {
    $nombre_empleado = $_POST['nombre_empleado'];
    $accion = $_POST['accion'];
    $fecha_actual = date('Y-m-d');
    $hora_actual = date('H:i:s');

    if ($accion == 'entrada') {
        // Verificar si ya hay una entrada para este empleado en el mismo día
        $stmt = $pdo->prepare("SELECT * FROM asistencias WHERE nombre_empleado = ? AND fecha = ? AND hora_entrada IS NOT NULL");
        $stmt->execute([$nombre_empleado, $fecha_actual]);
        $entrada_existente = $stmt->fetch();

        if ($entrada_existente) {
            echo "Error: Ya se ha registrado una entrada para este empleado hoy.";
            echo '<br><a href="index.php">Volver</a>';
        } else {
            $hora_limite = '08:00:00';
            $estado = ($hora_actual > $hora_limite) ? 'Tarde' : 'Presente';

            $stmt = $pdo->prepare(
                "INSERT INTO asistencias (nombre_empleado, fecha, hora_entrada, estado) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$nombre_empleado, $fecha_actual, $hora_actual, $estado]);
            header('Location: index.php');
        }
    } elseif ($accion == 'salida') {
        // Buscar la última entrada del día sin hora de salida
        $stmt = $pdo->prepare(
            "SELECT * FROM asistencias WHERE nombre_empleado = ? AND fecha = ? AND hora_salida IS NULL ORDER BY id DESC LIMIT 1"
        );
        $stmt->execute([$nombre_empleado, $fecha_actual]);
        $registro_entrada = $stmt->fetch();

        if ($registro_entrada) {
            $stmt = $pdo->prepare(
                "UPDATE asistencias SET hora_salida = ? WHERE id = ?"
            );
            $stmt->execute([$hora_actual, $registro_entrada['id']]);
            header('Location: index.php');
        } else {
            echo "Error: No se encontró una entrada registrada para este empleado hoy, o la salida ya fue registrada.";
            echo '<br><a href="index.php">Volver</a>';
        }
    }
} else {
    // Si no se especifica una acción, redirigir a la página principal
    header('Location: index.php');
}
exit;
?>
