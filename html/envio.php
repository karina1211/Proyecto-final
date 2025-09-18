<?php
$conexion = new mysqli("localhost", "root", "", "proyecto_final");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
 $nombre = $_POST['nombre'];
 $apellido = $_POST['apellido'];
 $email = $_POST['email'];
 $direccion1 = $_POST['direccion1'];
 $direccion2 = $_POST['direccion2'];
 $pais = $_POST['pais'];
 $municipio = $_POST['municipio'];
 $codigopostal = $_POST['codigopostal'];
 $nombretarjeta = $_POST['nombretarjeta'];
 $numerotarjeta = $_POST['numerotarjeta'];
 $expiracion = $_POST['expiracion'];
 $cvv = $_POST['cvv'];


 $sql = "INSERT INTO pago (nombre, apellido, email, direccion1, direccion2, pais, municipio, codigopostal,
 nombretarjeta, numerotarjeta, expiracion, cvv) VALUES ('$nombre','$apellido','$email','$direccion1','$direccion2','$pais',
 '$municipio','$codigopostal','$nombretarjeta','$numerotarjeta','$expiracion','$cvv')";
 if ($conexion->query($sql) === TRUE) {
    header("Location: pago.html");
} else {
    echo "Error: " . $sql . "<br>" . $conexion->error;
}

$conexion->close();
 ?>