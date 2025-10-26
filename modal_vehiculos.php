<?php
// Incluimos la conexión (si no está ya incluida)
if (!isset($conexion)) {
    include 'includes/conexion.php';
}

// 1. Preparamos los arrays para cada tipo de vehículo
$vehiculos = [
    'autos' => [], // id_tipo_vehiculo 1 (Sedán) y 3 (Hatchback)
    'suvs' => [],  // id_tipo_vehiculo 2 (SUV)
    'pickups' => [] // id_tipo_vehiculo 4 (Pick-up)
];

// 2. Consultamos TODOS los modelos
// (Asumimos que necesitas una imagen por modelo, puedes añadir esa columna a tu tabla `modelo`
// o crear una lógica de nombres, ej: 'images/modelos/sentra.png')
$sql = "SELECT id_tipo_vehiculo, nombre FROM modelo";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    while ($modelo = $resultado->fetch_assoc()) {
        // Asumimos una ruta de imagen estándar basada en el nombre del modelo
        $modelo['imagen'] = 'images/modelos/' . strtolower(str_replace(' ', '-', $modelo['nombre'])) . '.jpg';

        // 3. Clasificamos cada modelo en su grupo
        switch ($modelo['id_tipo_vehiculo']) {
            case 1: // Sedán
            case 3: // Hatchback
                $vehiculos['autos'][] = $modelo;
                break;
            case 2: // SUV
                $vehiculos['suvs'][] = $modelo;
                break;
            case 4: // Pick-up
                $vehiculos['pickups'][] = $modelo;
                break;
        }
    }
}

/**
 * Función para imprimir la tarjeta de un vehículo
 */
function imprimirVehiculo($modelo) {
    // Generamos el enlace a la nueva página de detalles
    $url_modelo = 'modelo_detalle.php?modelo_nombre=' . urlencode($modelo['nombre']);
    
    echo '<a href="' . $url_modelo . '" class="vehiculo-card-link">';
    echo '<div class="vehiculo-card">';
    // Añadimos la imagen
    echo '<img src="' . htmlspecialchars($modelo['imagen']) . '" alt="' . htmlspecialchars($modelo['nombre']) . '">';
    echo '<h4>' . htmlspecialchars(strtoupper($modelo['nombre'])) . '</h4>';
    echo '</div>';
    echo '</a>';
}
?>

<div class="modal-overlay" id="modalVehiculos">
    <div class="vehiculos-container">
        
        <div class="vehiculos-header">
            <nav class="vehiculos-tabs">
                <ul>
                    <li><a href="#" class="tab-link active" data-target="#panel-autos">Autos</a></li>
                    <li><a href="#" class="tab-link" data-target="#panel-suvs">SUVS</a></li>
                    <li><a href="#" class="tab-link" data-target="#panel-pickups">PICK-UPS</a></li>
                </ul>
            </nav>
            <button class="modal-close" id="btnCerrarModalVehiculos">Cerrar &times;</button>
        </div>

        <div class="vehiculos-body">
            
            <div class="vehiculos-panel active" id="panel-autos">
                <?php
                if (empty($vehiculos['autos'])) {
                    echo "<p>No hay modelos de autos disponibles.</p>";
                } else {
                    foreach ($vehiculos['autos'] as $modelo) {
                        imprimirVehiculo($modelo);
                    }
                }
                ?>
            </div>
            
            <div class="vehiculos-panel" id="panel-suvs">
                <?php
                if (empty($vehiculos['suvs'])) {
                    echo "<p>No hay modelos de SUVs disponibles.</p>";
                } else {
                    foreach ($vehiculos['suvs'] as $modelo) {
                        imprimirVehiculo($modelo);
                    }
                }
                ?>
            </div>

            <div class="vehiculos-panel" id="panel-pickups">
                <?php
                // Tu base de datos tiene el tipo 4 "Pick-up"
                // pero no tiene ningún modelo (como Frontier) asignado a él.
                // Este código mostrará "No hay modelos..." lo cual es correcto.
                if (empty($vehiculos['pickups'])) {
                    echo "<p>No hay modelos de Pick-ups disponibles.</p>";
                } else {
                    foreach ($vehiculos['pickups'] as $modelo) {
                        imprimirVehiculo($modelo);
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>