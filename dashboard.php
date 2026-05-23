<?php
session_start();
include("conexion.php");

// Seguridad: Si no existe la sesión, patearlo al login
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

// Cargar listas desde la base de datos
$productos = $conexion->query("SELECT * FROM productos");
$clientes = $conexion->query("SELECT * FROM clientes");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel de Gestión - Sesiones PHP</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="contenedor" style="width: 600px;">
    <h1>Sistema de Inventario (Rol: <?php echo strtoupper($_SESSION['rol']); ?>)</h1>
    <p style="text-align: center; margin-bottom: 15px;">Bienvenido, <strong><?php echo $_SESSION['usuario']; ?></strong></p>
    
    <div style="text-align: center; margin-bottom: 20px;">
        <a href="logout.php" style="color: #ff4d4d;">Cerrar sesión</a>
    </div>

    <?php if ($_SESSION['rol'] === 'admin'): ?>
        <div class="menu">
            <button onclick="mostrar('producto')">📦 Registrar Artículo</button>
            <button onclick="mostrar('cliente')">👥 Registrar Cliente</button>
        </div>

        <div id="producto" class="panel">
            <h3 style="margin-top:10px; color:#667eea;">Ingreso de Mercadería</h3>
            <form action="procesos.php" method="POST">
                <input name="codigo" placeholder="Código de barra (Ej: PROD-01)" required>
                <input name="nombre" placeholder="Nombre del artículo tecnológico" required>
                <input type="number" step="0.01" name="precio" placeholder="Precio de venta ($)" required>
                <button name="guardarProducto">Guardar en Inventario</button>
            </form>
        </div>

        <div id="cliente" class="panel">
            <h3 style="margin-top:10px; color:#667eea;">Registro de Cliente Nuevo</h3>
            <form action="procesos.php" method="POST">
                <input name="cedula" placeholder="Número de Cédula / DNI" required>
                <input name="nombreCliente" placeholder="Nombre completo del cliente" required>
                <button name="guardarCliente">Guardar Registro</button>
            </form>
        </div>
    <?php else: ?>
        <p style="background: #e6f0ff; color: #0044cc; padding: 12px; border-radius: 10px; text-align: center; font-weight: bold; border: 1px solid #b3d1ff;">
            ℹ️ Rol Vendedor: Tienes permisos de visualización. No puedes añadir stock ni registros.
        </p>
    <?php endif; ?>

    <hr style="margin: 30px 0; border: 1px solid #ddd;">

    <h2>📦 Stock de Artículos Disponibles</h2>
    <div style="margin-bottom: 25px;">
        <?php while($fila = $productos->fetch_assoc()): ?>
            <p style="padding: 10px; border-bottom: 1px solid #eee; background: #fafafa; margin-bottom: 5px; border-radius: 5px;">
                <strong>Cod:</strong> <?php echo $fila['codigo']; ?> — 
                <strong>Item:</strong> <?php echo $fila['nombre']; ?> — 
                <span style="color: #2b7a78; font-weight:bold;">$<?php echo number_format($fila['precio'], 2); ?></span>
            </p>
        <?php endwhile; ?>
    </div>

    <h2>👥 Cartera de Clientes Registrados</h2>
    <div>
        <?php while($fila = $clientes->fetch_assoc()): ?>
            <p style="padding: 8px; border-bottom: 1px solid #eee;">
                🔹 <strong>Cédula:</strong> <?php echo $fila['cedula']; ?> | <strong>Nombre:</strong> <?php echo $fila['nombre']; ?>
            </p>
        <?php endwhile; ?>
    </div>
</div>

<script src="js/script.js"></script>
</body>
</html>