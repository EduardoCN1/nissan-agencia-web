<?php
include '../includes/conexion.php';

$id_version = $_GET['id_version'] ?? 0;
$respuesta = ['success' => false, 'details' => null];

if ($id_version > 0) {
    // Fetch details from the 'version' table
    $sql = "SELECT sistema_audio, numero_bocinas, tiene_quemacocos 
            FROM version 
            WHERE id_version = ?";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_version);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $respuesta['success'] = true;
        $respuesta['details'] = $resultado->fetch_assoc();
    }
    
    $stmt->close();
}

header('Content-Type: application/json');
echo json_encode($respuesta);
$conexion->close();
?>