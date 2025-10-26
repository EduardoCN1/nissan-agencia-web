<?php
// Este archivo devuelve las VERSIONES basado en un MODELO

include '../includes/conexion.php'; 

$id_modelo = $_GET['id_modelo'] ?? 0;

if ($id_modelo > 0) {
    $sql = "SELECT id_version, nombre FROM version WHERE id_modelo = ? ORDER BY nombre";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_modelo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $versiones = [];
    while($fila = $resultado->fetch_assoc()) {
        $versiones[] = $fila;
    }
    
    $stmt->close();
    
    header('Content-Type: application/json');
    echo json_encode($versiones);

} else {
    header('Content-Type: application/json');
    echo json_encode([]);
}

$conexion->close();
?>