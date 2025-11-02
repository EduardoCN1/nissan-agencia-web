<?php
include '../includes/conexion.php';
$datos = json_decode(file_get_contents('php://input'), true);
$respuesta = ['success' => false, 'message' => 'Error desconocido.'];

try {
    $id = $datos['id_cliente'] ?? 0;
    $nombre = $datos['nombre'] ?? '';
    $rfc = $datos['rfc'] ?? '';
    $telefono = $datos['telefono'] ?? '';
    $email = $datos['email'] ?? '';
    $score = $datos['score_crediticio'] ?? 0;

    if ($id == 0 || empty($nombre) || empty($rfc) || empty($email)) {
        throw new Exception("Datos incompletos.");
    }

    $stmt = $conexion->prepare("UPDATE cliente SET 
                                nombre = ?, rfc = ?, telefono = ?, email = ?, score_crediticio = ?
                                WHERE id_cliente = ?");
    $stmt->bind_param("ssssii", $nombre, $rfc, $telefono, $email, $score, $id);

    if ($stmt->execute()) {
        $respuesta['success'] = true;
        $respuesta['message'] = "Cliente actualizado con éxito.";
    } else {
        throw new Exception($stmt->error);
    }
    $stmt->close();

} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
         $respuesta['message'] = "Error: El RFC o Email ya están registrados por otro cliente.";
    } else {
         $respuesta['message'] = "Error al actualizar: " . $e->getMessage();
    }
}

$conexion->close();
header('Content-Type: application/json');
echo json_encode($respuesta);
?>