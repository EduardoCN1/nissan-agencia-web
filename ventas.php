<?php
// Incluimos la conexión
include 'includes/conexion.php';

// Consultar todas las ventas con detalles
$ventas_detalle = [];
$sql_ventas_detalle = "
    SELECT 
        vta.id_venta,
        vta.fecha_venta,
        vta.precio_final,
        cli.nombre AS cliente_nombre,
        vend.nombre AS vendedor_nombre,
        m.nombre AS modelo_nombre,
        ver.nombre AS version_nombre,
        vta.vin_vehiculo,
        fin.plazo_meses,
        fin.tasa_interes,
        fin.enganche,
        pf.nombre AS plan_nombre, -- Obtenido directamente del JOIN
        -- Calculamos la mensualidad
        CASE 
            WHEN fin.id_venta IS NOT NULL AND fin.tasa_interes > 0 THEN 
                ( (vta.precio_final - fin.enganche) * ((fin.tasa_interes / 100 / 12) * POW(1 + (fin.tasa_interes / 100 / 12), fin.plazo_meses)) ) / (POW(1 + (fin.tasa_interes / 100 / 12), fin.plazo_meses) - 1)
            WHEN fin.id_venta IS NOT NULL AND fin.plazo_meses > 0 THEN
                (vta.precio_final - fin.enganche) / fin.plazo_meses
            ELSE 
                0 
        END AS mensualidad_calculada
    FROM venta AS vta
    -- JOINs obligatorios --
    JOIN cliente AS cli ON vta.id_cliente = cli.id_cliente
    JOIN vendedor AS vend ON vta.id_vendedor = vend.id_vendedor
    JOIN vehiculo AS veh ON vta.vin_vehiculo = veh.vin
    JOIN version AS ver ON veh.id_version = ver.id_version
    JOIN modelo AS m ON ver.id_modelo = m.id_modelo
    -- JOINs opcionales para financiamiento usando el ID directo --
    LEFT JOIN financiamiento AS fin ON vta.id_venta = fin.id_venta 
    LEFT JOIN plazo_financiero AS pfin ON fin.id_plazo_financiero = pfin.id_plazo_financiero -- <-- JOIN DIRECTO
    LEFT JOIN plan_financiero AS pf ON pfin.id_plan = pf.id_plan 
    ORDER BY vta.fecha_venta DESC";

$resultado_ventas_detalle = $conexion->query($sql_ventas_detalle);

if ($resultado_ventas_detalle && $resultado_ventas_detalle->num_rows > 0) {
    while($fila = $resultado_ventas_detalle->fetch_assoc()) {
        $ventas_detalle[] = $fila;
    }
}

// Cerramos la conexión al final
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Ventas</title>
    <link rel="stylesheet" href="css/styles.css"> 
</head>
<body>
    <header class="main-header">
        <nav class="main-nav">
            <a href="index.php" class="logo">NISSAN</a> 
            <ul>
               <li><a href="clientes.php">Clientes</a></li> 
               <li><a href="empleados.php">Empleados</a></li> 
               <li><a href="ventas.php" class="active">Ventas</a></li> 
            </ul>
        </nav>
    </header>

    <section class="ventas-historial">
        <h2>Historial de Ventas</h2>
        
        <div class="tabla-ventas-detalle-responsive">
            <table class="tabla-ventas-detalle">
                <thead>
                    <tr>
                        <th>ID Venta</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Vendedor</th>
                        <th>Modelo</th>
                        <th>Versión</th>
                        <th>VIN</th>
                        <th>Precio Final</th>
                        <th>Tipo Plan</th>
                        <th>Enganche</th>
                        <th>Plazo (Meses)</th>
                        <th>Tasa (%)</th>
                        <th>Mensualidad (Aprox.)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ventas_detalle)): ?>
                        <tr><td colspan="13">No hay ventas registradas.</td></tr>
                    <?php else: ?>
                        <?php foreach ($ventas_detalle as $venta): ?>
                        <tr>
                            <td><?php echo $venta['id_venta']; ?></td>
                            <td><?php echo date('Y-m-d', strtotime($venta['fecha_venta'])); ?></td>
                            <td><?php echo htmlspecialchars($venta['cliente_nombre']); ?></td>
                            <td><?php echo htmlspecialchars($venta['vendedor_nombre']); ?></td>
                            <td><?php echo htmlspecialchars($venta['modelo_nombre']); ?></td>
                            <td><?php echo htmlspecialchars($venta['version_nombre']); ?></td>
                            <td><?php echo htmlspecialchars($venta['vin_vehiculo']); ?></td>
                            <td>$<?php echo number_format($venta['precio_final'], 0); ?></td>
                         <td><?php echo htmlspecialchars($venta['plan_nombre']); ?></td>
                            <td><?php echo ($venta['enganche'] !== null) ? '$' . number_format($venta['enganche'], 0) : 'N/A'; ?></td>
                            <td><?php echo ($venta['plazo_meses'] !== null) ? $venta['plazo_meses'] : 'N/A'; ?></td>
                            <td><?php echo ($venta['tasa_interes'] !== null) ? number_format($venta['tasa_interes'], 2) . '%' : 'N/A'; ?></td>
                            <td><?php echo ($venta['mensualidad_calculada'] > 0) ? '$' . number_format($venta['mensualidad_calculada'], 2) : 'N/A'; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<footer class="main-footer">
    <p>&copy; <?php echo date("Y"); ?> Nissan Agencia.</p>
</footer>
<?php 
    // Cerramos la conexión
    if (isset($conexion) && $conexion instanceof mysqli) { 
        $conexion->close(); 
    }
?> 
</body>
</html>