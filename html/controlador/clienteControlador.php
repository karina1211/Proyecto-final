<?php
require_once "../modelo/Cliente.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    Cliente::agregar($_POST['cedula'], $_POST['nombre'], $_POST['telefono'], $_POST['direccion']);
    header("Location: ../vista/clientes.php");
    exit();
}
?>