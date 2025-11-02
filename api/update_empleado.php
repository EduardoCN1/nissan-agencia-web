<?php
include '../includes/conexion.php';
$datos = json_decode(file_get_contents('php://input'), true);
$respuesta = ['success' => false, 'message' => 'Error desconocido.'];

try {
    $id = $datos['id_vendedor'] ?? 0;
    $nombre = $datos['nombre'] ?? '';
    $codigo = $datos['codigo_empleado'] ?? '';
    $telefono = $datos['telefono'] ?? '';
    $email = $datos['email'] ?? '';
    $status = $datos['status'] ?? 'Activo';

    if ($id == 0 || empty($nombre) || empty($codigo) || empty($email)) {
        throw new Exception("Datos incompletos.");
    }

    $stmt = $conexion->prepare("UPDATE vendedor SET 
                                nombre = ?, codigo_empleado = ?, telefono = ?, email = ?, status = ?
                                WHERE id_vendedor = ?");
    $stmt->bind_param("sssssi", $nombre, $codigo, $telefono, $email, $status, $id);

    if ($stmt->execute()) {
        $respuesta['success'] = true;
        $respuesta['message'] = "Empleado actualizado con éxito.";
    } else {
        throw new Exception($stmt->error);
    }
    $stmt->close();

} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
         $respuesta['message'] = "Error: El Código de Empleado o Email ya están registrados.";
    } else {
         $respuesta['message'] = "Error al actualizar: " . $e->getMessage();
    }
}

$conexion->close();
header('Content-Type: application/json');
echo json_encode($respuesta);
?>