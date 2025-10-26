<?php
include '../includes/conexion.php';

// 1. OBTENER IDs
$id_version = $_GET['id_version'] ?? 0;
$id_plazo = $_GET['id_plazo'] ?? 0;

if ($id_version == 0 || $id_plazo == 0) {
    echo json_encode(['error' => 'Faltan datos']);
    exit;
}

// 2. OBTENER DATOS DE LA BD
// (Nota: Usamos LIMIT 1 por si una versión tiene varios precios/transmisiones)
$stmt_precio = $conexion->prepare("SELECT precio_base FROM version_transmision WHERE id_version = ? LIMIT 1");
$stmt_precio->bind_param("i", $id_version);
$stmt_precio->execute();
$precio_vehiculo = $stmt_precio->get_result()->fetch_assoc()['precio_base'] ?? 0;
$stmt_precio->close();

$stmt_plazo = $conexion->prepare("SELECT * FROM plazo_financiero WHERE id_plazo_financiero = ?");
$stmt_plazo->bind_param("i", $id_plazo);
$stmt_plazo->execute();
$terminos = $stmt_plazo->get_result()->fetch_assoc();
$stmt_plazo->close();

if ($precio_vehiculo == 0 || !$terminos) {
    echo json_encode(['error' => 'Datos no encontrados']);
    exit;
}

// 3. HACER LOS CÁLCULOS
$tasa_anual_pct = (float)$terminos['tasa_interes_anual'];
$plazo_meses = (int)$terminos['plazo_meses'];
$comision_pct = (float)$terminos['comision_apertura_porcentaje'];
$enganche_pct = (float)$terminos['enganche_minimo_porcentaje'];

$enganche_monto = $precio_vehiculo * ($enganche_pct / 100);
$comision_monto = $precio_vehiculo * ($comision_pct / 100); // (Algunos lo calculan sobre el monto a financiar, ajusta si es necesario)
$pago_inicial = $enganche_monto + $comision_monto;
$monto_a_financiar = $precio_vehiculo - $enganche_monto;

// Fórmula de Pago (Mensualidad)
$tasa_mensual = ($tasa_anual_pct / 100) / 12;

$mensualidad = 0;
if ($tasa_mensual > 0) {
    $mensualidad = ($monto_a_financiar * ($tasa_mensual * pow(1 + $tasa_mensual, $plazo_meses))) / (pow(1 + $tasa_mensual, $plazo_meses) - 1);
} else {
    $mensualidad = $monto_a_financiar / $plazo_meses; // En caso de 0% interés
}

// 4. PREPARAR RESPUESTA JSON
$respuesta = [
    'precio_base' => number_format($precio_vehiculo, 2),
    'mensualidad' => number_format($mensualidad, 2),
    'monto_a_financiar' => number_format($monto_a_financiar, 2),
    'pago_inicial' => number_format($pago_inicial, 2),
    'enganche' => number_format($enganche_monto, 2),
    'comision' => number_format($comision_monto, 2),
    'tasa_interes' => $tasa_anual_pct,
    'plazo' => $plazo_meses,
    'cat' => '23.3%' // El CAT es un cálculo complejo, lo dejamos estático por ahora
];

header('Content-Type: application/json');
echo json_encode($respuesta);
$conexion->close();
?>