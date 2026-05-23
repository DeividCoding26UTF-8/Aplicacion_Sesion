<?php

$conexion = new mysqli(
    "localhost",
    "root",
    "",
    "sistema_sesion"
);

if($conexion->connect_error){

    die("Error de conexión");
}