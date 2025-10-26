<?php
// Devuelve los datos de un cliente basado en su RFC
include '../includes/conexion.php'; 

// Usamos 'trim' para quitar espacios en blanco al inicio o final
$rfc = trim($_GET['rfc'] ?? '');

// Preparamos un array para la respuesta
$respuesta = [
    'encontrado' => false,
    'datos' => null
];

if (!empty($rfc)) {
    $sql = "SELECT nombre, telefono, email, score_crediticio 
            FROM cliente 
            WHERE rfc = ?";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $rfc); // "s" significa que es un string
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        // Cliente encontrado
        $respuesta['encontrado'] = true;
        $respuesta['datos'] = $resultado->fetch_assoc();
    }
    
    $stmt->close();
}

// Devolvemos la respuesta (sea encontrado o no) como JSON
header('Content-Type: application/json');
echo json_encode($respuesta);

$conexion->close();
?>