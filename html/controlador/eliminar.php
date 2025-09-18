<?php
require_once "../modelo/Cliente.php";
Cliente::eliminar($_GET['id']);
header("Location: ../vista/clientes.php");
exit();
?>