<?php
// Incluimos la conexión
include 'includes/conexion.php';

// Inicializamos el mensaje de estado
$mensaje_estado = "";

// Lógica para AÑADIR Empleado (Vendedor)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'registrar') {
    
    // 1. Obtener y sanear los datos
    $nombre = trim($_POST['nombre'] ?? '');
    $codigo_empleado = trim($_POST['codigo_empleado'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $status = trim($_POST['status'] ?? 'Activo'); // Por defecto 'Activo'

    // 2. Validación simple
    if (empty($nombre) || empty($codigo_empleado) || empty($email)) {
        $mensaje_estado = "<p class='error'>Error: Los campos Nombre, Código y Email son obligatorios.</p>";
    } else {
        try {
            // 3. Insertar en la BD
            // Nota: El campo 'status' en tu BD tiene un DEFAULT de 'Activo'
            $stmt = $conexion->prepare("INSERT INTO vendedor (nombre, codigo_empleado, email, telefono, status) 
                                        VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nombre, $codigo_empleado, $email, $telefono, $status);
            
            if ($stmt->execute()) {
                $mensaje_estado = "<p class='exito'>Empleado '$nombre' registrado con éxito.</p>";
            } else {
                $mensaje_estado = "<p class='error'>Error al registrar: " . $stmt->error . "</p>";
            }
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            // Capturar error de Código de Empleado/Email duplicado (UNIQUE)
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                 $mensaje_estado = "<p class='error'>Error: El Código de Empleado o Email ya están registrados.</p>";
            } else {
                 $mensaje_estado = "<p class='error'>Error de BD: " . $e->getMessage() . "</p>";
            }
        }
    }
}

// Lógica para ELIMINAR Empleado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
    $id_vendedor_eliminar = (int)($_POST['id_vendedor'] ?? 0);
    
    // Vendedor está vinculado a ventas y cotizaciones, la eliminación puede fallar.
    $stmt = $conexion->prepare("DELETE FROM vendedor WHERE id_vendedor = ?");
    $stmt->bind_param("i", $id_vendedor_eliminar);
    
    if ($stmt->execute()) {
        $mensaje_estado = "<p class='exito'>Empleado ID $id_vendedor_eliminar eliminado con éxito.</p>";
    } else {
        $mensaje_estado = "<p class='error'>Error: No se puede eliminar. El vendedor tiene ventas/cotizaciones vinculadas.</p>";
    }
    $stmt->close();
}


// 4. Consultar y obtener la lista de vendedores registrados
$vendedores = [];
$sql_vendedores = "SELECT id_vendedor, nombre, codigo_empleado, email, telefono, status FROM vendedor ORDER BY nombre";
$resultado_vendedores = $conexion->query($sql_vendedores);

if ($resultado_vendedores->num_rows > 0) {
    while($fila = $resultado_vendedores->fetch_assoc()) {
        $vendedores[] = $fila;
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
    <title>Gestión de Empleados</title>
    <link rel="stylesheet" href="css/styles.css"> 
</head>
<body>
    <header class="main-header">
        <nav class="main-nav">
            <a href="index.php" class="logo">NISSAN</a> 
            <ul>
                <li><a href="clientes.php">Clientes</a></li> 
               <li><a href="empleados.php" class="active">Empleados</a></li> 
            </ul>
        </nav>
    </header>

<main class="detalle-container">
    <section class="empleados-gestion">
        <h2>Empleados</h2>
        
        <?php echo $mensaje_estado; ?> <div class="formulario-empleado">
            <form action="empleados.php" method="POST">
                <input type="hidden" name="accion" value="registrar">
                
                <div class="campos-registro">
                    <input type="text" name="nombre" placeholder="Nombre completo" required>
                    <input type="text" name="codigo_empleado" placeholder="Código Empleado: ej. EMP-001" required>
                    <input type="email" name="email" placeholder="ejemplo@email.com" required>
                    <input type="text" name="telefono" placeholder="Teléfono" >
                    
                    <select name="status" class="select-status">
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                    
                    <button type="submit" class="btn-registrar">Registrar</button>
                </div>
            </form>
        </div>
        
        <h3 class="titulo-lista">Empleados Registrados (<?php echo count($vendedores); ?>)</h3>
        <div class="tabla-empleados-responsive">
            <table class="tabla-empleados">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Código Empleado</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Status</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($vendedores)): ?>
                        <tr><td colspan="7">No hay empleados registrados.</td></tr>
                    <?php else: ?>
                        <?php foreach ($vendedores as $vendedor): ?>
                        <tr>
                            <td><?php echo $vendedor['id_vendedor']; ?></td>
                            <td><?php echo htmlspecialchars($vendedor['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($vendedor['codigo_empleado']); ?></td>
                            <td><?php echo htmlspecialchars($vendedor['email']); ?></td>
                            <td><?php echo htmlspecialchars($vendedor['telefono']); ?></td>
                            <td><?php echo htmlspecialchars($vendedor['status']); ?></td>
                            <td class="acciones">
                               <button class="btn-accion editar btn-editar-empleado" title="Editar Información" data-id="<?php echo $vendedor['id_vendedor']; ?>">&#9998;</button>
                                
                                <form action="empleados.php" method="POST" onsubmit="return confirm('¿Está seguro de eliminar a <?php echo htmlspecialchars($vendedor['nombre']); ?>?');" style="display:inline;">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id_vendedor" value="<?php echo $vendedor['id_vendedor']; ?>">
                                    <button type="submit" class="btn-accion eliminar" title="Eliminar Empleado">&#128465;</button>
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
<?php include 'modal_editar_empleado.php'; ?> <script src="js/main.js"></script>
</body>
</html>