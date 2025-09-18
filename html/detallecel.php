<?php

require 'config/config.php';
require 'config/database.php';
$db =new Database();
$con = $db->conectar();

$id = isset($_GET['id']) ? $_GET['id'] : '';
$token = isset($_GET['token']) ? $_GET['token'] : '';

if ($id == '' || $token == ''){
  echo 'Error al procesar la petición';
  exit;
}else {

  $token_tmp = hash_hmac('sha1', $id, KEY_TOKEN);

  if ($token == $token_tmp){

    $sql = $con->prepare("SELECT count(id) FROM articulos WHERE id=? AND activo=1");
$sql->execute([$id]);
if($sql->fetchColumn() >0){

 $sql = $con->prepare("SELECT nombre, descripcion, precio FROM articulos WHERE id=? AND activo=1");
$sql->execute([$id]);
$row = $sql->fetch(PDO::FETCH_ASSOC);
$nombre =$row['nombre'];
$descripcion =$row['descripcion'];
$precio =$row['precio'];
$dir_imagenes= 'imagenes/articulos/'.$id.'/';

$rutaimg=$dir_imagenes . 'articulo.png';



}
$imagenes= array();
$dir = dir($dir_imagenes);

while(($archivo = $dir->read()) != false){
  if($archivo != 'articulo.png' && (strpos($archivo, 'png') || strpos($archivo, 'png'))){
    $imagenes=$dir_imagenes . $archivo;
    
  }
}
$dir->close();

  }else{
    echo 'Error al procesar la petición';
    exit;

  }

}



?>

<!doctype html>
<html lang="en" data-bs-theme="auto">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="" />
   
    <meta name="generator" content="Astro v5.13.2" />
    <title>Album example · Bootstrap v5.3</title>
    <link
      rel="canonical"
      href="https://getbootstrap.com/docs/5.3/examples/album/"
    />
    <script src="../assets/js/color-modes.js"></script>
    <link href="./bootstrap-5.3.8-examples/assets/dist/css/bootstrap.min.css" rel="stylesheet" />
    <meta name="theme-color" content="#712cf9" />
    <link rel="stylesheet" href="estilos.css"/>
   
    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }
      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
      .b-example-divider {
        width: 100%;
        height: 3rem;
        background-color: #0000001a;
        border: solid rgba(0, 0, 0, 0.15);
        border-width: 1px 0;
        box-shadow:
          inset 0 0.5em 1.5em #0000001a,
          inset 0 0.125em 0.5em #00000026;
      }
      .b-example-vr {
        flex-shrink: 0;
        width: 1.5rem;
        height: 100vh;
      }
      .bi {
        vertical-align: -0.125em;
        fill: currentColor;
      }
      .nav-scroller {
        position: relative;
        z-index: 2;
        height: 2.75rem;
        overflow-y: hidden;
      }
      .nav-scroller .nav {
        display: flex;
        flex-wrap: nowrap;
        padding-bottom: 1rem;
        margin-top: -1px;
        overflow-x: auto;
        text-align: center;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
      }
      
      
      .bd-mode-toggle .bi {
        width: 1em;
        height: 1em;
      }
      .bd-mode-toggle .dropdown-menu .active .bi {
        display: block !important;
      }
    </style>
  </head>
  <body>
     <header class="header">
        <nav>
          
            <ul class="nav-links">

                <li>
                  <a class="btn" href="./pagina web.html">INICIO</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  <a href="#">Contactos:018000-00001</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <a href="#">Correo:tiendaonline@.com</a></li>
            </ul>
        </nav>
        
             
        <a href="checkou.php" class="btn btn-info" role="button">Carrito<span id="num_cart" class="badge bg-secondary">
    </span>
        </a>
        
           

    </header>
    <main>
     <div class="container">
      <div class="row">
        <div class="col-md-6 order-md-1"><br><br><br>
       
         <img src="<?php echo $rutaimg; ?>" width="500" height="300" > 
   </div>
      
       
      
       <div class="col-md-6 order-md-2"><br><br><br>
         <h2> <?php echo $nombre; ?> </h2> 
         <h2><?php echo MONEDA . number_format($precio, 2, '.', ','); ?></h2>
        <p class="lead">
          <?php echo $descripcion;?>
    </p>
<div class="d-grid gap-3 col-10 mx-auto">
 <button class="btn btn-primary" type="button"> Comprar ahora</button>
 <button class="btn btn-outline-primary" type="button" onclick="addProducto(<?php echo
 $id; ?>, '<?php echo $token_tmp; ?>')"> Agregar al carrito</button>

    </div>            
     
    <script
      src="../assets/dist/js/bootstrap.bundle.min.js"
      class="astro-vvvwv3sm"
    ></script>
    <script>
      function addProducto(id, token){
        let url='clases/carrito.php'
        let formData= new FormData()
        formData.append('id', id)
        formData.append('token', token)

        fetch(url, {
          method:'POST',
          body: formData,
          mode: 'cors'
        }).then(response => response.json())
      .then(data =>{
        if(data.ok){
          let elemento=document.getElementById("num_cart")
           elemento.innerHTML = data.numero
        }

      })
      
      }
      </script>
  </body>
</html>
