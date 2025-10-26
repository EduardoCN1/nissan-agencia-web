<?php
// Devuelve todos los detalles de una cotización por ID
include '../includes/conexion.php'; 

$id_cotizacion = $_GET['id_coti'] ?? 0;
$respuesta = ['encontrado' => false, 'datos' => null];

if ($id_cotizacion > 0) {
    // Consulta AVANZADA con JOINs para obtener los nombres completos Y FECHA Y MODELO
    $sql = "SELECT 
                c.id_cotizacion,
                c.fecha_cotizacion,      -- <-- AÑADIDO
                c.precio_cotizado,
                c.status,
                cli.nombre AS cliente_nombre,
                cli.rfc,
                ver.nombre AS version_nombre,
                m.nombre   AS modelo_nombre,   -- <-- AÑADIDO (necesita JOIN con modelo)
                vend.nombre AS vendedor_nombre
            FROM cotizacion AS c
            JOIN cliente AS cli ON c.id_cliente = cli.id_cliente
            JOIN version AS ver ON c.id_version = ver.id_version
            JOIN vendedor AS vend ON c.id_vendedor = vend.id_vendedor
            JOIN modelo AS m ON ver.id_modelo = m.id_modelo -- <-- AÑADIDO JOIN con modelo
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