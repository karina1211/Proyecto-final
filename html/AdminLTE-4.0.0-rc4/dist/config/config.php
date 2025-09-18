<?php

define("KEY_TOKEN", "APR.wqc-354*");
define("MONEDA", "$");
session_start();

$resultado =0;
if(isset($_SESSION['articulos'])){
    $resultado= count($_SESSION['articulos']);
}

$informacion =0;
if(isset($_SESSION['encuesta'])){
    $informacion= count($_SESSION['encuesta']);
}
?>