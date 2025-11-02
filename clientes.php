<?php
// Incluimos la conexión
include 'includes/conexion.php';

// Inicializamos el mensaje de estado
$mensaje_estado = "";

// Lógica para AÑADIR Cliente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'registrar') {
    
    // 1. Obtener y sanear los datos (IMPORTANTE)
    $nombre = trim($_POST['nombre'] ?? '');
    $rfc = trim($_POST['rfc'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $score_crediticio = (int)($_POST['score_crediticio'] ?? 0);

    // 2. Validación simple (ajusta según tus reglas de negocio)
    if (empty($nombre) || empty($rfc) || empty($email) || empty($telefono)) {
        $mensaje_estado = "<p class='error'>Error: Todos los campos son obligatorios.</p>";
    } else {
        try {
            // 3. Insertar en la BD
            $stmt = $conexion->prepare("INSERT INTO cliente (nombre, rfc, email, telefono, score_crediticio) 
                                        VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssid", $nombre, $rfc, $email, $telefono, $score_crediticio);
            
            if ($stmt->execute()) {
                $mensaje_estado = "<p class='exito'>Cliente '$nombre' registrado con éxito.</p>";
            } else {
                $mensaje_estado = "<p class='error'>Error al registrar: " . $stmt->error . "</p>";
            }
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            // Capturar error de RFC/Email duplicado (UNIQUE en tu BD)
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                 $mensaje_estado = "<p class='error'>Error: El RFC o Email ya están registrados.</p>";
            } else {
                 $mensaje_estado = "<p class='error'>Error de BD: " . $e->getMessage() . "</p>";
            }
        }
    }
}

// Lógica para ELIMINAR Cliente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
    $id_cliente_eliminar = (int)($_POST['id_cliente'] ?? 0);
    
    // Antes de eliminar, verifica que no tenga ventas o cotizaciones vinculadas
    // Esto es vital por las llaves foráneas. Por ahora, solo eliminamos.
    
    $stmt = $conexion->prepare("DELETE FROM cliente WHERE id_cliente = ?");
    $stmt->bind_param("i", $id_cliente_eliminar);
    
    if ($stmt->execute()) {
        $mensaje_estado = "<p class='exito'>Cliente ID $id_cliente_eliminar eliminado con éxito.</p>";
    } else {
        $mensaje_estado = "<p class='error'>Error al eliminar. Asegúrese de que no tenga ventas o cotizaciones activas.</p>";
    }
    $stmt->close();
}


// 4. Consultar y obtener la lista de clientes registrados
$clientes = [];
$sql_clientes = "SELECT id_cliente, nombre, rfc, email, telefono, score_crediticio FROM cliente ORDER BY nombre";
$resultado_clientes = $conexion->query($sql_clientes);

if ($resultado_clientes->num_rows > 0) {
    while($fila = $resultado_clientes->fetch_assoc()) {
        $clientes[] = $fila;
    }
}

// Cerramos la conexión al final del script PHP
$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Clientes</title>
    <link rel="stylesheet" href="css/styles.css"> 
</head>
<body>
    <header class="main-header">
        <nav class="main-nav">
            <a href="index.php" class="logo">NISSAN</a> 
            <ul>
               <li><a href="clientes.php" class="active">Clientes</a></li> 
               <li><a href="empleados.php">Empleados</a></li> 
            </ul>
        </nav>
    </header>

<main class="detalle-container">
    <section class="clientes-gestion">
        <h2>Clientes</h2>
        
        <?php echo $mensaje_estado; ?> <div class="formulario-cliente">
            <form action="clientes.php" method="POST">
                <input type="hidden" name="accion" value="registrar">
                
                <div class="campos-registro">
                    <input type="text" name="nombre" placeholder="Nombre completo" required>
                    <input type="text" name="rfc" placeholder="RFC" required>
                    <input type="email" name="email" placeholder="ejemplo@email.com" required>
                    <input type="text" name="telefono" placeholder="Teléfono" required>
                    <input type="number" name="score_crediticio" placeholder="Score crediticio: ej. 750" min="0" max="999">
                    <button type="submit" class="btn-registrar">Registrar</button>
                </div>
            </form>
        </div>
        
        <h3 class="titulo-lista">Clientes Registrados (<?php echo count($clientes); ?>)</h3>
        <div class="tabla-clientes-responsive">
            <table class="tabla-clientes">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>RFC</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Score crediticio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($clientes)): ?>
                        <tr><td colspan="7">No hay clientes registrados.</td></tr>
                    <?php else: ?>
                        <?php foreach ($clientes as $cliente): ?>
                        <tr>
                            <td><?php echo $cliente['id_cliente']; ?></td>
                            <td><?php echo htmlspecialchars($cliente['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['rfc']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['telefono']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['score_crediticio'] ?? 'N/A'); ?></td>
                            <td class="acciones">
                               <button class="btn-accion editar btn-editar-cliente" title="Editar Información" data-id="<?php echo $cliente['id_cliente']; ?>">&#9998;</button>
                                
                                <form action="clientes.php" method="POST" onsubmit="return confirm('¿Está seguro de eliminar a <?php echo htmlspecialchars($cliente['nombre']); ?>?');" style="display:inline;">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id_cliente" value="<?php echo $cliente['id_cliente']; ?>">
                                    <button type="submit" class="btn-accion eliminar" title="Eliminar Cliente">&#128465;</button>
                                </form>
                            </td>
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
<?php include 'modal_editar_cliente.php'; ?> <script src="js/main.js"></script>
</body>
</html>