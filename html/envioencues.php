<?php

$conexion = new mysqli("localhost", "root", "", "proyecto_final");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
 $nombre = $_POST['nombre'];
 $pregunta1 = $_POST['facilmanejo'];
 $pregunta2 = $_POST['resolviosusdudas'];
 $pregunta3 = $_POST['calificatencion'];
 $pregunta4 = $_POST['tiempoentrega'];
 $pregunta5 = $_POST['aspecmejora'];
 $pregunta6 = $_POST['prodtagregar'];
$satisfaccion = $_POST['satisfaccion'];

var_dump($nombre);

 $sql = "INSERT INTO encuesta (nombre, facilmanejo, resolviosusdudas, calificatencion, tiempoentrega, aspecmejora, prodtagregar, satisfaccion) VALUES ('$nombre','$pregunta1','$pregunta2','$pregunta3','$pregunta4','$pregunta5',
 '$pregunta6','$satisfaccion')";
 if ($conexion->query($sql) === TRUE) {
    header("Location: encuesta.html");
} else {
    echo "Error: " . $sql . "<br>" . $conexion->error;
}

$conexion->close();
 ?>