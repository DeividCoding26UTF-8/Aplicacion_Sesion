<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

// Guardar Producto
if (isset($_POST['guardarProducto'])) {
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];

    $sql = "INSERT INTO productos(codigo, nombre, precio) VALUES ('$codigo', '$nombre', '$precio')";
    $conexion->query($sql);

    header("Location: dashboard.php");
    exit();
}

// Guardar Cliente
if (isset($_POST['guardarCliente'])) {
    $cedula = $_POST['cedula'];
    $nombre = $_POST['nombreCliente'];

    $sql = "INSERT INTO clientes(cedula, nombre) VALUES ('$cedula', '$nombre')";
    $conexion->query($sql);

    header("Location: dashboard.php");
    exit();
}
?>