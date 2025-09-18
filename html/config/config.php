<?php

define("KEY_TOKEN", "APR.wqc-354*");
define("MONEDA", "$");
session_start();

$num_car =0;
if(isset($_SESSION['carrito']['articulos'])){
    $num_car= count($_SESSION['carrito']['articulos']);
}
?>