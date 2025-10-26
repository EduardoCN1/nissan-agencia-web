<?php
include 'includes/conexion.php';

$modelo_nombre = $_GET['modelo_nombre'] ?? '';
$versiones = [];
$id_modelo = 0;
$modelo_nombre_slug = '';

if (!empty($modelo_nombre)) {
    $modelo_nombre_slug = strtolower(str_replace(' ', '-', $modelo_nombre));

    $stmt_modelo = $conexion->prepare("SELECT id_modelo FROM modelo WHERE nombre = ?");
    $stmt_modelo->bind_param("s", $modelo_nombre);
    $stmt_modelo->execute();
    $id_modelo = $stmt_modelo->get_result()->fetch_assoc()['id_modelo'] ?? 0;
    $stmt_modelo->close();

    if ($id_modelo > 0) {
        // *** MODIFIED SQL: Fetch v.id_version ***
        $sql = "SELECT v.id_version, -- <-- Added id_version
                       v.nombre AS version_nombre,
                       vt.precio_base,
                       t.tipo AS transmision_tipo
                FROM version AS v
                JOIN version_transmision AS vt ON v.id_version = vt.id_version
                JOIN transmision AS t ON vt.id_transmision = t.id_transmision
                WHERE v.id_modelo = ?
                ORDER BY vt.precio_base";

        $stmt_versiones = $conexion->prepare($sql);
        $stmt_versiones->bind_param("i", $id_modelo);
        $stmt_versiones->execute();
        $resultado_versiones = $stmt_versiones->get_result();

        if ($resultado_versiones->num_rows > 0) {
            while ($fila = $resultado_versiones->fetch_assoc()) {
                $version_nombre_slug = strtolower(str_replace(' ', '-', $fila['version_nombre']));
                $ruta_imagen_version = "images/modelos/{$modelo_nombre_slug}-{$version_nombre_slug}.jpg";
                $ruta_imagen_fallback = "images/modelos/{$modelo_nombre_slug}.jpg";
                $fila['imagen_tarjeta'] = file_exists($ruta_imagen_version) ? $ruta_imagen_version : $ruta_imagen_fallback;
                $versiones[] = $fila;
            }
        }
        $stmt_versiones->close();
    }
}

$ruta_imagen_hero = "images/modelos/{$modelo_nombre_slug}-hero.jpg";
$ruta_imagen_principal_fallback = "images/modelos/{$modelo_nombre_slug}.jpg";
$imagen_principal_modelo = file_exists($ruta_imagen_hero) ? $ruta_imagen_hero : $ruta_imagen_principal_fallback;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nissan <?php echo htmlspecialchars($modelo_nombre); ?> - Catálogo</title>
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
               
            </ul>
        </nav>
    </header>

<main class="detalle-container">

    <?php if (empty($modelo_nombre) || $id_modelo == 0): ?>
        <p>Error: Modelo no especificado o no encontrado.</p>
    <?php else: ?>
        <section class="detalle-hero">
            <div class="detalle-hero-texto">
                <h2>Nissan <?php echo htmlspecialchars($modelo_nombre); ?></h2>
                <p>Hecho en México con tecnología para lo que sigue. El sedán más tecnológico con calidad hecho en México.</p>
            </div>
            <div class="detalle-hero-imagen">
                <img src="<?php echo htmlspecialchars($imagen_principal_modelo); ?>" alt="Nissan <?php echo htmlspecialchars($modelo_nombre); ?>">
            </div>
        </section>

        <section class="versiones-section">
            <h2>Precios y Versiones</h2>
            <div class="versiones-grid">
                <?php if (empty($versiones)): ?>
                    <p>No hay versiones disponibles para <?php echo htmlspecialchars($modelo_nombre); ?>.</p>
                <?php else: ?>
                    <?php foreach ($versiones as $version): ?>
                        <div class="version-card">
                            <img src="<?php echo htmlspecialchars($version['imagen_tarjeta']); ?>" alt="<?php echo htmlspecialchars($version['version_nombre']); ?>">
                            <h3><?php echo htmlspecialchars($version['version_nombre'] . ' ' . $version['transmision_tipo']); ?></h3>
                            <p class="precio-desde">Desde:</p>
                            <p class="precio-monto">$<?php echo number_format($version['precio_base'], 0); ?></p>

                            <a href="#" class="cotizar-link" 
                                data-versionid="<?php echo $version['id_version']; ?>" 
                                data-preciobase="<?php echo $version['precio_base']; ?>"
                                data-nombreversion="<?php echo htmlspecialchars($version['version_nombre'] . ' ' . $version['transmision_tipo']); ?>">Cotízalo</a>
                            <br>
                            
                            <a href="#" class="mostrar-info-link" data-versionid="<?php echo $version['id_version']; ?>">
                                Mostrar información &#9662; </a>

                            <div class="version-details" style="display: none;">
                                <p>Cargando detalles...</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<footer class="main-footer">
    <p>&copy; <?php echo date("Y"); ?> Nissan Agencia.</p>
</footer>
<script src="js/main.js"></script>
<?php 
    include 'modal_vehiculos.php'; 
    include 'modal_cotizacion.php';
    // Mueve el cierre aquí DENTRO de las etiquetas PHP
    if (isset($conexion) && $conexion instanceof mysqli) { // Buena práctica: verificar si la conexión existe y es válida antes de cerrarla
        $conexion->close(); 
    }
?> 
</body> 
</html>