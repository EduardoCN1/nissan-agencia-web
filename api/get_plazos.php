<?php
// Devuelve los plazos (12, 24, 36 meses...) basado en un plan (Crédito o Selectiviti)
include '../includes/conexion.php'; 

$id_plan = $_GET['id_plan'] ?? 0; // El ID del plan (1 o 2, según tu BD)

if ($id_plan > 0) {
    $sql = "SELECT id_plazo_financiero, plazo_meses, tasa_interes_anual 
            FROM plazo_financiero 
            WHERE id_plan = ? 
            ORDER BY plazo_meses";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_plan);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $plazos = [];
    while($fila = $resultado->fetch_assoc()) {
        $plazos[] = $fila;
    }
    
    $stmt->close();
    
    header('Content-Type: application/json');
    echo json_encode($plazos);

} else {
    header('Content-Type: application/json');
    echo json_encode([]);
}
$conexion->close();
?>