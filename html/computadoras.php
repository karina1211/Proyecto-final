<?php

require 'config/config.php';
require 'config/database.php';
$db =new Database();
$con = $db->conectar();



$sql = $con->prepare("SELECT id, nombre, precio FROM computadora WHERE activo=1");
$sql->execute();
$resultado = $sql->fetchAll(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html>
<head>
	<title>computadoras</title>
  <link rel="stylesheet" href="./computadoras.css"/>
	<meta charset="utf-8">
</head>
<body>
   <div>  
    <header class="header">
        <nav>
          
            <ul class="nav-links">

                <li>
                  <a class="btn" href="./pagina web.html">INICIO</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  <a href="#">Contactos:018000-00001</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <a href="#">Correo:tiendaonline@.com</a></li>
            </ul>
        </nav>
        <ul class="btn">
        <a href="./iniciosesion.php" ><button>Mi cuenta</button></a>
           </ul>
             <ul class="btn">
        <a href="" ><button>Carrito</button></a>
           </ul>
           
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
            $imagen = "imagenes/computadora/"  .$id .  "/computadora.png";
           
            //if(!file_exists($imagen)){
              //  $imagen = "imagenes/computadora/image.png";
            //}
            ?>
         <a href="detallecomp.php?id=<?php echo $row['id']; ?>&token=<?php echo hash_hmac('sha1', $row['id'], KEY_TOKEN);?> "class="btn btn-primary">
          <img  src= "<?php echo $imagen; ?>" width="600" height="300" /> </a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;      
        </a>  
         <div class="col-md-6 order-md-2">
          <div class="card-body">
            <h3 class="card-title"><?php echo $row['nombre'];?></h3>
            <p class="card-text">$<?php echo number_format($row['precio'], 2, '.', ','); ?></p>
          
          </div>

      <?php } ?>
    </p></article>
    </main>

</body>
</html>