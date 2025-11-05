<?php
include '../includes/conexion.php';

$datos = json_decode(file_get_contents('php://input'), true);
$respuesta = ['success' => false, 'message' => 'Error desconocido.'];

$conexion->begin_transaction();

try {
    // === 1. VALIDAR Y OBTENER DATOS ===
    $stmt_cliente = $conexion->prepare("SELECT id_cliente FROM cliente WHERE rfc = ?");
    $stmt_cliente->bind_param("s", $datos['rfc_cliente']);
    $stmt_cliente->execute();
    $id_cliente = $stmt_cliente->get_result()->fetch_assoc()['id_cliente'] ?? null;
    $stmt_cliente->close();

    if (!$id_cliente) throw new Exception("Cliente no encontrado con ese RFC.");

    $id_vendedor = (int)$datos['id_vendedor'];
    if ($id_vendedor == 0) throw new Exception("Vendedor no seleccionado.");
    $vin = $datos['vin'];
    if (empty($vin)) throw new Exception("Vehículo no seleccionado del inventario.");
    $metodo_pago = $datos['metodo_pago'];
    if (empty($metodo_pago)) throw new Exception("Método de pago no seleccionado.");

    // ¡NUEVO! Obtenemos el ID de cotización (puede ser NULL)
    $id_cotizacion = empty($datos['id_cotizacion']) ? NULL : (int)$datos['id_cotizacion'];

    // === 2. RE-CALCULAR PRECIOS (POR SEGURIDAD) ===
    $stmt_precio = $conexion->prepare("SELECT precio_base FROM version_transmision WHERE id_version = ? LIMIT 1");
    $stmt_precio->bind_param("i", $datos['id_version']);
    $stmt_precio->execute();
    $precio_final = $stmt_precio->get_result()->fetch_assoc()['precio_base'] ?? 0;
    $stmt_precio->close();
    if ($precio_final == 0) throw new Exception("Error al obtener el precio del vehículo.");

    $monto_pago_final = $precio_final; 

    // === 3. INSERTAR VENTA ===
    // ¡MODIFICADO! Añadimos el id_cotizacion
    $stmt_venta = $conexion->prepare("INSERT INTO venta (vin_vehiculo, id_cliente, id_vendedor, fecha_venta, precio_final, id_cotizacion) 
                                      VALUES (?, ?, ?, NOW(), ?, ?)");
    $stmt_venta->bind_param("siidi", $vin, $id_cliente, $id_vendedor, $precio_final, $id_cotizacion);
    $stmt_venta->execute();
    $id_venta_nueva = $conexion->insert_id;
    $stmt_venta->close();

    if ($id_venta_nueva == 0) throw new Exception("No se pudo registrar la venta.");

    // === 4. (CONDICIONAL) INSERTAR FINANCIAMIENTO ===
    if (!empty($datos['id_plazo'])) {
        $stmt_plazo = $conexion->prepare("SELECT * FROM plazo_financiero WHERE id_plazo_financiero = ?");
        $stmt_plazo->bind_param("i", $datos['id_plazo']);
        $stmt_plazo->execute();
        $terminos = $stmt_plazo->get_result()->fetch_assoc();
        $stmt_plazo->close();
        if (!$terminos) throw new Exception("Plazo de financiamiento no válido.");
        
        $tasa_anual = (float)$terminos['tasa_interes_anual'];
        $plazo_meses = (int)$terminos['plazo_meses'];
        $comision_pct = (float)$terminos['comision_apertura_porcentaje'];
        $enganche_pct = (float)$terminos['enganche_minimo_porcentaje'];
        $enganche_monto = $precio_final * ($enganche_pct / 100);
        $comision_monto = $precio_final * ($comision_pct / 100);
        $pago_inicial = $enganche_monto + $comision_monto;
        $monto_pago_final = $pago_inicial; 

        // Obtenemos el ID del plazo seleccionado del formulario
        $id_plazo_seleccionado = (int)($datos['id_plazo'] ?? 0); 
        if ($id_plazo_seleccionado == 0) throw new Exception("ID de plazo financiero no recibido.");

        // Insertamos en la tabla financiamiento, incluyendo el ID del plazo
        $stmt_fin = $conexion->prepare("INSERT INTO financiamiento (id_venta, id_plazo_financiero, enganche, plazo_meses, tasa_interes) 
                                        VALUES (?, ?, ?, ?, ?)");
        // "i" para id_plazo_financiero, "d" para enganche, "i" para plazo, "d" para tasa
        $stmt_fin->bind_param("iidid", $id_venta_nueva, $id_plazo_seleccionado, $enganche_monto, $plazo_meses, $tasa_anual); 
        $stmt_fin->execute();
        $stmt_fin->close();
    }

    // === 5. INSERTAR PAGO (OBLIGATORIO) ===
    $stmt_pago = $conexion->prepare("INSERT INTO pago (id_venta, monto, fecha_pago, metodo_pago) VALUES (?, ?, NOW(), ?)");
    $stmt_pago->bind_param("ids", $id_venta_nueva, $monto_pago_final, $metodo_pago);
    $stmt_pago->execute();
    $stmt_pago->close();

    // === 6. ACTUALIZAR INVENTARIO ===
    $stmt_update_vehiculo = $conexion->prepare("UPDATE vehiculo SET status = 'Vendido' WHERE vin = ?");
    $stmt_update_vehiculo->bind_param("s", $vin);
    $stmt_update_vehiculo->execute();
    $stmt_update_vehiculo->close();

    // === 7. ACTUALIZAR ESTADO DE COTIZACIÓN ===
    // Si esta venta vino de una cotización, la marcamos como 'Convertida'
    if ($id_cotizacion) {
        $stmt_update_coti = $conexion->prepare("UPDATE cotizacion SET status = 'Convertida' WHERE id_cotizacion = ?");
        $stmt_update_coti->bind_param("i", $id_cotizacion);
        $stmt_update_coti->execute();
        $stmt_update_coti->close();
    }

   // === 8. FINALIZAR TRANSACCIÓN ===
    // Si llegamos aquí sin errores, guardamos todos los cambios
    $conexion->commit();
    $respuesta['success'] = true;
    $respuesta['message'] = "¡Venta registrada con éxito! ID de Venta: " . $id_venta_nueva;
    $respuesta['id_venta'] = $id_venta_nueva;

} catch (Exception $e) {
    $conexion->rollback();
    $respuesta['message'] = "Error al registrar la venta: " . $e->getMessage();
}

header('Content-Type: application/json');
echo json_encode($respuesta);
$conexion->close();
?>