<?php
include '../includes/conexion.php';
$id = $_GET['id'] ?? 0;
$respuesta = ['success' => false, 'data' => null];

if ($id > 0) {
    // Usamos la tabla 'vendedor'
    $stmt = $conexion->prepare("SELECT * FROM vendedor WHERE id_vendedor = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows > 0) {
        $respuesta['success'] = true;
        $respuesta['data'] = $resultado->fetch_assoc();
    }
    $stmt->close();
}
$conexion->close();
header('Content-Type: application/json');
echo json_encode($respuesta);
?>