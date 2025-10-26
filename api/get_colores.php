<?php
// Este archivo devuelve los COLORES basado en una VERSIÓN

include '../includes/conexion.php'; 

$id_version = $_GET['id_version'] ?? 0;

if ($id_version > 0) {
    // Esta consulta usa un JOIN para conectar 'version_color' con la tabla 'color'
    // y obtener los nombres de los colores.
    $sql = "SELECT c.id_color, c.nombre 
            FROM version_color AS vc
            JOIN color AS c ON vc.id_color = c.id_color
            WHERE vc.id_version = ? 
            ORDER BY c.nombre";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_version);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $colores = [];
    while($fila = $resultado->fetch_assoc()) {
        $colores[] = $fila;
    }
    
    $stmt->close();
    
    header('Content-Type: application/json');
    echo json_encode($colores);

} else {
    header('Content-Type: application/json');
    echo json_encode([]);
}

$conexion->close();
?>