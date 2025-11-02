<?php
// Devuelve todos los detalles de una cotización por ID
include '../includes/conexion.php'; 

$id_cotizacion = $_GET['id_coti'] ?? 0;
$respuesta = ['encontrado' => false, 'datos' => null];

if ($id_cotizacion > 0) {
    // --- CONSULTA CORREGIDA ---
    // Ahora selecciona los IDs para el modal de Venta 
    // Y los Nombres para el modal de Búsqueda
    $sql = "SELECT 
                c.id_cotizacion,
                c.fecha_cotizacion,
                c.precio_cotizado,
                c.status,
                c.id_vendedor,        -- ID para el modal de Venta
                cli.nombre AS cliente_nombre,
                cli.rfc,
                cli.telefono,         -- Campo para el modal de Venta
                cli.score_crediticio, -- Campo para el modal de Venta
                ver.id_version,       -- ID para el modal de Venta
                ver.nombre AS version_nombre,
                m.id_modelo,          -- ID para el modal de Venta
                m.nombre AS modelo_nombre,
                m.id_tipo_vehiculo,   -- ID para el modal de Venta
                vend.nombre AS vendedor_nombre
            FROM cotizacion AS c
            JOIN cliente AS cli ON c.id_cliente = cli.id_cliente
            JOIN version AS ver ON c.id_version = ver.id_version
            JOIN vendedor AS vend ON c.id_vendedor = vend.id_vendedor
            JOIN modelo AS m ON ver.id_modelo = m.id_modelo
            WHERE c.id_cotizacion = ?";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_cotizacion);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $respuesta['encontrado'] = true;
        $respuesta['datos'] = $resultado->fetch_assoc();
    }
    
    $stmt->close();
}

header('Content-Type: application/json');
echo json_encode($respuesta);
$conexion->close();
?>