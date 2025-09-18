
<?php
require_once "../modelo/Cliente.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    Cliente::actualizar($_POST['id'], $_POST['cedula'], $_POST['nombre'], $_POST['telefono'], $_POST['direc-
cion']);
   header("Location: ../vista/clientes.php");
    exit();
}
?>