<?php
// Este archivo devuelve los autos en INVENTARIO
// basado en una VERSIÓN y un COLOR

include '../includes/conexion.php'; 

// Obtenemos ambos IDs
$id_version = $_GET['id_version'] ?? 0;
$id_color = $_GET['id_color'] ?? 0;

if ($id_version > 0 && $id_color > 0) {
    // Buscamos en la tabla 'vehiculo'
    // Queremos solo los que están 'En stock'
    $sql = "SELECT vin, anio 
            FROM vehiculo
            WHERE id_version = ? 
              AND id_color = ?
              AND status = 'En stock'
            ORDER BY vin";
    
    $stmt = $conexion->prepare($sql);
    // Vinculamos ambos parámetros ("i" = integer)
    $stmt->bind_param("ii", $id_version, $id_color);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $inventario = [];
    while($fila = $resultado->fetch_assoc()) {
        $inventario[] = $fila;
    }
    
    $stmt->close();
    
    header('Content-Type: application/json');
    echo json_encode($inventario);

} else {
    header('Content-Type: application/json');
    echo json_encode([]);
}

$conexion->close();
?>