<?php
include '../includes/conexion.php';

$datos = json_decode(file_get_contents('php://input'), true);
$respuesta = ['success' => false, 'message' => 'Error desconocido al cotizar.'];

try {
    // 1. Validar y obtener datos
    $id_version = (int)($datos['id_version'] ?? 0);
    $precio_cotizado = (float)($datos['precio_cotizado'] ?? 0);
    $rfc_cliente = trim($datos['id_cliente_rfc'] ?? '');
    $id_vendedor = (int)($datos['id_vendedor'] ?? 0);

    if ($id_version == 0) throw new Exception("Versión no válida.");
    if ($precio_cotizado <= 0) throw new Exception("Precio no válido.");
    if (empty($rfc_cliente)) throw new Exception("RFC del cliente es requerido.");
    if ($id_vendedor == 0) throw new Exception("Vendedor no válido.");

    // 2. Buscar ID del cliente por RFC
    $stmt_cliente = $conexion->prepare("SELECT id_cliente FROM cliente WHERE rfc = ?");
    $stmt_cliente->bind_param("s", $rfc_cliente);
    $stmt_cliente->execute();
    $id_cliente = $stmt_cliente->get_result()->fetch_assoc()['id_cliente'] ?? null;
    $stmt_cliente->close();

    if (!$id_cliente) {
        // Podrías decidir crear el cliente aquí o simplemente dar error
        throw new Exception("Cliente con RFC '$rfc_cliente' no encontrado. Debe registrarlo primero.");
    }

    // 3. Insertar la cotización
    // Status por defecto será 'Vigente' (según tu BD)
    $stmt_coti = $conexion->prepare("INSERT INTO cotizacion 
                                        (id_cliente, id_vendedor, id_version, fecha_cotizacion, precio_cotizado) 
                                     VALUES (?, ?, ?, NOW(), ?)");
    $stmt_coti->bind_param("iiid", $id_cliente, $id_vendedor, $id_version, $precio_cotizado);
    
    if ($stmt_coti->execute()) {
        $id_coti_nueva = $conexion->insert_id;
        $respuesta['success'] = true;
        $respuesta['message'] = "Cotización registrada con éxito. ID: " . $id_coti_nueva;
    } else {
        throw new Exception("Error al guardar la cotización: " . $stmt_coti->error);
    }
    $stmt_coti->close();

} catch (Exception $e) {
    $respuesta['message'] = $e->getMessage();
}

header('Content-Type: application/json');
echo json_encode($respuesta);
$conexion->close();
?>