<?php
// 1. Incluir la biblioteca FPDF y la conexión
require('fpdf/fpdf.php');
include 'includes/conexion.php';

// 2. Obtener el ID de la Venta desde la URL
$id_venta = $_GET['id_venta'] ?? 0;

if ($id_venta == 0) {
    die("Error: ID de venta no proporcionado.");
}

// 3. Consultar TODA la información de la venta
$sql = "
    SELECT 
        vta.id_venta, vta.fecha_venta, vta.precio_final,
        cli.nombre AS cliente_nombre, cli.rfc AS cliente_rfc, cli.telefono AS cliente_telefono, cli.email AS cliente_email,
        vend.nombre AS vendedor_nombre, vend.email AS vendedor_email,
        m.nombre AS modelo_nombre,
        ver.nombre AS version_nombre,
        vta.vin_vehiculo,
        fin.plazo_meses, fin.tasa_interes, fin.enganche,
        pf.nombre AS plan_nombre,
        (
            CASE 
                WHEN fin.id_venta IS NOT NULL AND fin.tasa_interes > 0 THEN 
                    ( (vta.precio_final - fin.enganche) * ((fin.tasa_interes / 100 / 12) * POW(1 + (fin.tasa_interes / 100 / 12), fin.plazo_meses)) ) / (POW(1 + (fin.tasa_interes / 100 / 12), fin.plazo_meses) - 1)
                ELSE 0 
            END
        ) AS mensualidad_calculada,
        (
            SELECT pfin.comision_apertura_porcentaje 
            FROM plazo_financiero AS pfin 
            WHERE pfin.id_plazo_financiero = fin.id_plazo_financiero
        ) AS comision_pct
    FROM venta AS vta
    JOIN cliente AS cli ON vta.id_cliente = cli.id_cliente
    JOIN vendedor AS vend ON vta.id_vendedor = vend.id_vendedor
    JOIN vehiculo AS veh ON vta.vin_vehiculo = veh.vin
    JOIN version AS ver ON veh.id_version = ver.id_version
    JOIN modelo AS m ON ver.id_modelo = m.id_modelo
    LEFT JOIN financiamiento AS fin ON vta.id_venta = fin.id_venta 
    LEFT JOIN plazo_financiero AS pfin ON fin.id_plazo_financiero = pfin.id_plazo_financiero
    LEFT JOIN plan_financiero AS pf ON pfin.id_plan = pf.id_plan 
    WHERE vta.id_venta = ?
    LIMIT 1";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_venta);
$stmt->execute();
$venta = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conexion->close();

if (!$venta) {
    die("Error: Venta no encontrada.");
}

// 4. Crear el PDF
class PDF extends FPDF
{
    // Cabecera de página
    function Header()
    {
        // Logo (Opcional: si tienes un logo en 'images/logo.png')
        // $this->Image('images/logo.png', 10, 6, 30);
        $this->SetFont('Arial', 'B', 20);
        $this->Cell(80); // Mover a la derecha
        $this->Cell(30, 10, 'NISSAN AGENCIA', 0, 0, 'C');
        $this->Ln(20); // Salto de línea
    }

    // Pie de página
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    // Función para crear títulos de sección
    function TituloSeccion($label)
    {
        $this->SetFont('Arial', 'B', 14);
        $this->SetFillColor(230, 230, 230); // Fondo gris claro
        $this->Cell(0, 8, $label, 0, 1, 'L', true);
        $this->Ln(4);
    }

    // Función para crear filas de datos
    function FilaDato($label, $value)
    {
        $this->SetFont('Arial', 'B', 11);
        $this->Cell(50, 6, utf8_decode($label), 0, 0, 'L');
        $this->SetFont('Arial', '', 11);
        $this->Cell(0, 6, utf8_decode($value), 0, 1, 'L');
    }
}

// 5. Instanciar y dibujar el PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

// --- Título y Fecha ---
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'RESUMEN DE VENTA', 0, 1, 'R');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 7, 'Venta ID: ' . $venta['id_venta'], 0, 1, 'R');
$pdf->Cell(0, 7, 'Fecha: ' . date('Y-m-d', strtotime($venta['fecha_venta'])), 0, 1, 'R');
$pdf->Ln(10);

// --- Datos del Cliente ---
$pdf->TituloSeccion('Datos del Cliente');
$pdf->FilaDato('Nombre:', $venta['cliente_nombre']);
$pdf->FilaDato('RFC:', $venta['cliente_rfc']);
$pdf->FilaDato('Email:', $venta['cliente_email']);
$pdf->FilaDato('Telefono:', $venta['cliente_telefono']);
$pdf->Ln(5);

// --- Datos del Vendedor ---
$pdf->TituloSeccion('Datos del Vendedor');
$pdf->FilaDato('Asesor:', $venta['vendedor_nombre']);
$pdf->FilaDato('Email:', $venta['vendedor_email']);
$pdf->Ln(5);

// --- Datos del Vehículo ---
$pdf->TituloSeccion('Detalles del Vehiculo');
$pdf->FilaDato('Modelo:', $venta['modelo_nombre']);
$pdf->FilaDato('Version:', $venta['version_nombre']);
$pdf->FilaDato('VIN:', $venta['vin_vehiculo']);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Precio Base (Vehiculo): ' . '$' . number_format($venta['precio_final'], 2), 0, 1, 'R');
$pdf->Ln(5);

// --- Resumen Financiero ---
$pdf->TituloSeccion('Resumen del Financiamiento');
if ($venta['plan_nombre']) {
    // Calculamos los montos
    $comision_monto = $venta['precio_final'] * ($venta['comision_pct'] / 100);
    $pago_inicial = $venta['enganche'] + $comision_monto;

    $pdf->FilaDato('Plan Financiero:', $venta['plan_nombre']);
    $pdf->FilaDato('Monto a Financiar:', '$' . number_format($venta['precio_final'] - $venta['enganche'], 2));
    $pdf->FilaDato('Plazo:', $venta['plazo_meses'] . ' meses');
    $pdf->FilaDato('Tasa Anual:', $venta['tasa_interes'] . '%');
    $pdf->Ln(4);
    
    // Total Pago Inicial
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(50, 6, 'Enganche:', 0, 0, 'L');
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 6, '$' . number_format($venta['enganche'], 2), 0, 1, 'L');
    
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(50, 6, 'Comision por Apertura:', 0, 0, 'L');
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 6, '$' . number_format($comision_monto, 2), 0, 1, 'L');
    
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, 'Total Pago Inicial: ' . '$' . number_format($pago_inicial, 2), 0, 1, 'R');
    $pdf->Ln(4);

    // Mensualidad
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->SetFillColor(255, 240, 240); // Fondo rojo claro
    $pdf->Cell(0, 10, 'Mensualidad Aproximada: ' . '$' . number_format($venta['mensualidad_calculada'], 2), 0, 1, 'C', true);

} else {
    $pdf->FilaDato('Tipo de Compra:', 'Contado');
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 10, 'Total Pagado: ' . '$' . number_format($venta['precio_final'], 2), 0, 1, 'R');
}

// 6. Enviar el PDF al navegador
$pdf->Output('I', 'resumen_venta_' . $id_venta . '.pdf');
?>