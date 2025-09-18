<?php

require 'config/config.php';
require 'config/database.php';
$db =new Database();
$con = $db->conectar();



$sql = $con->prepare("SELECT id, nombre, precio FROM articulos WHERE activo=1");
$sql->execute();
$resultado = $sql->fetchAll(PDO::FETCH_ASSOC);

?>




<!DOCTYPE html>
<html>
<head>
	<title>celulares</title>
  <link rel="stylesheet" href="./celulares.css"/>
	<meta charset="utf-8">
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
        
          
             
        <a href="carrito.php" class="btn btn-info" role="button">Carrito<span id="num_cart" class="badge bg-secondary">
    </span>
        </a>
  

           
    </header>
   </div>
 <!--encabezado: -->
  <main class="arreglo">
    
    <article class="parrafo1">
     
 </article>

  <!--parrafos: -->
   
  <article class="parrafo2">
  <p><h1><em> Categorías</em></h1>
         &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
        foreach($resultado as $row){ 
      
            $id = $row['id'];
            $imagen = "imagenes/articulos/"  .$id .  "/articulo.png";
           
            //if(!file_exists($imagen)){
              //  $imagen = "imagenes/articulos/image.png";
            //}
            ?>
             <div class="col-md-12 order-md-1">
         <a href="detallecel.php?id=<?php echo $row['id']; ?>&token=<?php echo hash_hmac('sha1', $row['id'], KEY_TOKEN);?> "class="btn btn-primary">
           <img  src= "<?php echo $imagen; ?>" width="600" height="300" /> </a>    
          </a> 
           <div class="col-md-12 order-md-2">
          <div class="card-body">
            <h3 class="card-title"><?php echo $row['nombre'];?></h3>
            <p class="card-text">$<?php echo number_format($row['precio'], 2, '.', ','); ?></p>
          
          </div>
      <?php } ?>
      
    </p></article>
    </main>

</body>
</html>