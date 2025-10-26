<?php
// Incluimos la conexión para poder consultar las cotizaciones
include 'includes/conexion.php'; 

// 1. Consultar las últimas 10 cotizaciones realizadas
$cotizaciones = [];
$sql_cotizaciones = "
    SELECT 
        c.id_cotizacion, 
        c.fecha_cotizacion, 
        c.precio_cotizado, 
        c.status,
        v.nombre AS vendedor_nombre,
        cli.nombre AS cliente_nombre,
        m.nombre AS modelo_nombre,
        ver.nombre AS version_nombre
    FROM cotizacion AS c
    JOIN vendedor AS v ON c.id_vendedor = v.id_vendedor
    JOIN cliente AS cli ON c.id_cliente = cli.id_cliente
    JOIN version AS ver ON c.id_version = ver.id_version
    JOIN modelo AS m ON ver.id_modelo = m.id_modelo
    ORDER BY c.fecha_cotizacion DESC
    LIMIT 10"; // Solo mostramos las 10 más recientes

    // 2. Consultar vehículos en stock
$stock = [];
$sql_stock = "
    SELECT 
        veh.vin, 
        veh.anio,
        m.nombre AS modelo_nombre,
        ver.nombre AS version_nombre,
        col.nombre AS color_nombre
    FROM vehiculo AS veh
    JOIN version AS ver ON veh.id_version = ver.id_version
    JOIN modelo AS m ON ver.id_modelo = m.id_modelo
    JOIN color AS col ON veh.id_color = col.id_color
    WHERE veh.status = 'En stock'
    ORDER BY m.nombre, ver.nombre
    LIMIT 10"; // Mostramos hasta 10

    // 3. Consultar las últimas 5 ventas realizadas
$ventas = [];
$sql_ventas = "
    SELECT 
        vta.id_venta,
        vta.fecha_venta,
        vta.precio_final,
        cli.nombre AS cliente_nombre,
        vend.nombre AS vendedor_nombre,
        m.nombre AS modelo_nombre,
        ver.nombre AS version_nombre
    FROM venta AS vta
    JOIN cliente AS cli ON vta.id_cliente = cli.id_cliente
    JOIN vendedor AS vend ON vta.id_vendedor = vend.id_vendedor
    JOIN vehiculo AS veh ON vta.vin_vehiculo = veh.vin
    JOIN version AS ver ON veh.id_version = ver.id_version
    JOIN modelo AS m ON ver.id_modelo = m.id_modelo
    ORDER BY vta.fecha_venta DESC
    LIMIT 5";

$resultado_ventas = $conexion->query($sql_ventas);
if ($resultado_ventas && $resultado_ventas->num_rows > 0) {
    while($fila_venta = $resultado_ventas->fetch_assoc()) {
        $ventas[] = $fila_venta;
    }
}
$resultado_stock = $conexion->query($sql_stock);
if ($resultado_stock && $resultado_stock->num_rows > 0) {
    while($fila_stock = $resultado_stock->fetch_assoc()) {
        $stock[] = $fila_stock;
    }
}

$resultado_cotizaciones = $conexion->query($sql_cotizaciones);

if ($resultado_cotizaciones && $resultado_cotizaciones->num_rows > 0) {
    while($fila = $resultado_cotizaciones->fetch_assoc()) {
        $cotizaciones[] = $fila;
    }
}
// La conexión se cerrará en el footer
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nissan Agencia - Dashboard</title>
    <link rel="stylesheet" href="css/styles.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body>
    
    <header class="main-header">
        <nav class="main-nav">
            <a href="index.php" class="logo">NISSAN</a> 
            <ul>
               <li><a href="#" id="btnAbrirModalVehiculos">Vehículos</a></li>
               <li><a href="clientes.php">Clientes</a></li>
               <li><a href="empleados.php">Empleados</a></li>
               <li><a href="ventas.php">Ventas</a></li>
            </ul>
        </nav>
    </header>

   <main>
        <section class="hero-financiamiento">
            <div class="hero-content">
              <div class="hero-text">
                    <h1>Encuentra el mejor plan de financiamiento para tu vehiculo</h1>
                    
                    <div class="botones-accion">
                        <button type="button" class="boton-index-venta" id="btnAbrirModalVenta">VENTA</button>
                        <button type="button" class="boton-index-busqueda" id="btnAbrirModalBusquedaCotizacion">REVISAR COTIZACIÓN</button>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="images/nissan-kicks-rojo.jpeg" alt="Nissan Kicks Roja">
                </div>
            </div>
        </section>

        <section class="cotizaciones-dashboard">
            <h2>Últimas Cotizaciones Realizadas</h2>

            <div class="tabla-cotizaciones-responsive">
                <table class="tabla-cotizaciones">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Modelo</th>
                            <th>Versión</th>
                            <th>Precio Cotizado</th>
                            <th>Vendedor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($cotizaciones)): ?>
                            <tr><td colspan="7">No hay cotizaciones registradas recientemente.</td></tr>
                        <?php else: ?>
                            <?php foreach ($cotizaciones as $coti): ?>
                            <tr>
                                <td><?php echo $coti['id_cotizacion']; ?></td>
                                <td><?php echo date('Y-m-d', strtotime($coti['fecha_cotizacion'])); ?></td>
                                <td><?php echo htmlspecialchars($coti['cliente_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($coti['modelo_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($coti['version_nombre']); ?></td>
                                <td>$<?php echo number_format($coti['precio_cotizado'], 0); ?></td>
                                <td><?php echo htmlspecialchars($coti['vendedor_nombre']); ?></td>
                                <td class="status-<?php echo strtolower(str_replace(' ', '-', $coti['status'])); ?>">
                                    <?php echo htmlspecialchars($coti['status']); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
<section class="ventas-dashboard">
            <h2>Últimas Ventas Realizadas</h2>
            <div class="tabla-ventas-responsive">
                <table class="tabla-ventas">
                    <thead>
                        <tr>
                            <th>ID Venta</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Modelo</th>
                            <th>Versión</th>
                            <th>Vendedor</th>
                            <th>Precio Final</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($ventas)): ?>
                            <tr><td colspan="7">No hay ventas registradas recientemente.</td></tr>
                        <?php else: ?>
                            <?php foreach ($ventas as $venta): ?>
                            <tr>
                                <td><?php echo $venta['id_venta']; ?></td>
                                <td><?php echo date('Y-m-d', strtotime($venta['fecha_venta'])); ?></td>
                                <td><?php echo htmlspecialchars($venta['cliente_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($venta['modelo_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($venta['version_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($venta['vendedor_nombre']); ?></td>
                                <td>$<?php echo number_format($venta['precio_final'], 0); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="stock-dashboard">
            <h2>Modelos en Stock</h2>
            <div class="tabla-stock-responsive">
                <table class="tabla-stock">
                    <thead>
                        <tr>
                            <th>VIN</th>
                            <th>Modelo</th>
                            <th>Versión</th>
                            <th>Color</th>
                            <th>Año</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($stock)): ?>
                            <tr><td colspan="5">No hay vehículos en stock actualmente.</td></tr>
                        <?php else: ?>
                            <?php foreach ($stock as $vehiculo): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($vehiculo['vin']); ?></td>
                                <td><?php echo htmlspecialchars($vehiculo['modelo_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($vehiculo['version_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($vehiculo['color_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($vehiculo['anio']); ?></td>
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

    <?php include 'modal_cotizacion_busqueda.php'; ?>
    <?php include 'modal_vehiculos.php'; ?>
    <?php include 'modal_venta.php'; ?>
    <?php include 'modal_cotizacion.php'; ?>
    
    <script src="js/main.js"></script>

    <?php 
        // Cerramos la conexión después de que todos los archivos la hayan usado
        if (isset($conexion) && $conexion instanceof mysqli) { 
            $conexion->close(); 
        }
    ?> 

</body>
</html>