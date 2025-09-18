<?php
require_once "conexion.php";
class Cliente {
      public static function listar() {
         global $conexion;
         return $conexion->query("SELECT * FROM clientes");
}
public static function agregar($cedula, $nombre, $telefono, $direccion) {
   global $conexion;
    $stmt = $conexion->prepare("INSERT INTO clientes (cedula, nombre, telefono, direccion) VALUES (?, ?, ?,
?)");

     $stmt->bind_param("ssss", $cedula, $nombre, $telefono, $direccion);
     return $stmt->execute();
}
public static function eliminar($id) {
      global $conexion;
      return $conexion->query("DELETE FROM clientes WHERE id = $id");
}
public static function obtener($id) {
global $conexion;
$resultado = $conexion->query("SELECT * FROM clientes WHERE id = $id");
return $resultado->fetch_assoc();
}
public static function actualizar($id, $cedula, $nombre, $telefono, $direccion) {
global $conexion;
$stmt = $conexion->prepare("UPDATE clientes SET cedula=?, nombre=?, telefono=?, direccion=? WHERE
id=?");
$stmt->bind_param("ssssi", $cedula, $nombre, $telefono, $direccion, $id);
return $stmt->execute();
}
}
?>