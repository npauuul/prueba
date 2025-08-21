<?php
// Este script está diseñado para ser ejecutado desde la línea de comandos (CLI)
// o mediante un cron job.
// Ejemplo de ejecución: php scripts/verificar_inventario.php

// Incluir la configuración de la base de datos
include_once __DIR__ . '/../src/config/database.php';

function verificarInventarioBajo() {
    // Definir el umbral de bajo inventario
    define('UMBRAL_BAJO_STOCK', 10);

    echo "Iniciando la verificación de inventario bajo (umbral: " . UMBRAL_BAJO_STOCK . " unidades)...\n";

    $database = new Database();
    $db = $database->connect();

    if (!$db) {
        echo "Error: No se pudo conectar a la base de datos.\n";
        return;
    }

    try {
        $query = 'SELECT id, nombre, stock FROM productos WHERE stock <= :umbral ORDER BY stock ASC';
        $stmt = $db->prepare($query);
        $umbral = UMBRAL_BAJO_STOCK;
        $stmt->bindParam(':umbral', $umbral, PDO::PARAM_INT);
        $stmt->execute();

        $productos_bajos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($productos_bajos) > 0) {
            echo "--------------------------------------------------\n";
            echo "¡Alerta! Se encontraron productos con bajo stock:\n";
            echo "--------------------------------------------------\n";
            foreach ($productos_bajos as $producto) {
                echo "ID: " . $producto['id'] . "\t | Producto: " . $producto['nombre'] . "\t | Stock restante: " . $producto['stock'] . "\n";
            }
            echo "--------------------------------------------------\n";
            // En una aplicación real, aquí se enviaría un email o una notificación.
            // Ejemplo: enviarEmailAdmin("Alerta de bajo inventario", $productos_bajos);
        } else {
            echo "Inventario en niveles saludables. No se encontraron productos con bajo stock.\n";
        }

    } catch (PDOException $e) {
        echo "Error durante la consulta a la base de datos: " . $e->getMessage() . "\n";
    }
}

// Ejecutar la función
verificarInventarioBajo();
