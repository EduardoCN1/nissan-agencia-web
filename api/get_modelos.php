<?php
// Este archivo devuelve los MODELOS basado en un TIPO de vehículo

include '../includes/conexion.php'; // Sube un nivel para encontrar la conexión

$id_tipo = $_GET['id_tipo'] ?? 0; // Obtenemos el ID que envió JavaScript

if ($id_tipo > 0) {
    $sql = "SELECT id_modelo, nombre FROM modelo WHERE id_tipo_vehiculo = ? ORDER BY nombre";
    
    // Usamos sentencias preparadas para seguridad
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_tipo); // "i" significa que es un entero
    $stmt->execute();
    $resultado = $stmt->get_result();

    $modelos = [];
    while($fila = $resultado->fetch_assoc()) {
        $modelos[] = $fila; // Guardamos cada fila en un array
    }
    
    $stmt->close();
    
    // Respondemos con un JSON que JavaScript puede entender
    header('Content-Type: application/json');
    echo json_encode($modelos);

} else {
    // Respondemos con un JSON vacío si no hay ID
    header('Content-Type: application/json');
    echo json_encode([]);
}

$conexion->close();
?>