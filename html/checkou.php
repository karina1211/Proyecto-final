<?php

require 'config/config.php';
require 'config/database.php';
$db =new Database();
$con = $db->conectar();

$productos = isset($_SESSION['carrito']['articulos']) ? $_SESSION['carrito']['articulos'] :null;

print_r($_SESSION);

$lista_carrito = array();

if($productos != null){
  foreach($productos as $clave => $cantidad){

     $sql = $con->prepare("SELECT id, nombre, precio, $cantidad AS cantidad FROM articulos WHERE 
     id=? AND activo=1");
$sql->execute([$clave]);
$lista_carrito[] = $sql->fetch(PDO::FETCH_ASSOC);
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
           <li>
           <a class="btn" href="./pagina web.html">INICIO</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</li>
           
        </nav>
       
             
    <main>
        
           

    </header>
    <main>
     <div class="container">
      <div class="table-responsive">
        <br><br><br>
        <table class="table">
          <thead>
            <tr>
              <th>Nombre</th>
              <th>Precio</th>
              <th>Cantidad</th>
              <th>Subtotal</th>
               <th>Eliminar</th>
            </tr>
    </thead>
    <tbody>
      <?php if($lista_carrito == null){
          echo '<tr><td colspan="5" class="text-center"><b>Lista vacia</b></td></tr>';
        }else{
          $total = 0;
          foreach($lista_carrito as $articulos){
          $_id= $articulos['id'];
          $nombre = $articulos['nombre'];
          $precio = $articulos['precio'];
          $cantidad = $articulos['cantidad'];
          $subtotal = $cantidad * $precio;
          $total += $subtotal;
          ?>
          <tr>
             
            <td><?php echo $nombre; ?></td>
           <td><?php echo MONEDA . number_format($precio,2,'.',','); ?></td>
           <td>
            <input type= "number" min="1" max="10" stop="1" value="<?php echo $cantidad; ?>"
          size="5" id="cantidad_<?php echo $_id; ?>" onchange="actualizaCantidad(this.value, <?php echo $_id; ?>)">
          </td>
            <td>
              <div id="subtotal_<?php echo $_id; ?>" name="subtotal[]"><?php echo MONEDA .
              number_format($subtotal,2,'.',','); ?></div>
          </td>
          <td><a id="elimina" class="btn btn-warning btn-sm" data-bs-id="<?php echo
          $_id; ?>" data-bs-toggle="modal" data-bs-target="#eliminarModal">Eliminar</a></td>

          </tr>
          <?php } ?>
        <tr>
          <td colspan="3"></td>
          <td colspan="2">
            <p class="h3" id="total"><?php echo MONEDA . number_format($total, 2,'.',','); ?></p>
            </td>
          </tr>
    </tbody>
<?php } ?>
    </table>
    </div>
   
      <div class="row">
        <div class="col-md-5 offset-md-7 d-grid gap-2">
         <a href="pago.html"  class="btn btn-info" role="button"> Pagar</button></a>


          </div>
        
          </main>

<!-- Modal -->
<div class="modal fade" id="eliminarModal" tabindex="-1" aria-labelledby="eliminarModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="eliminarModalLabel">Mensaje</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        ¿Eliminar producto?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button id="btn-elimina" type="button" class="btn btn-danger" onclick="eliminar()">Eliminar</button>
      </div>
    </div>
  </div>
</div>
    <script
      src="./bootstrap-5.3.8-examples/assets/dist/js/bootstrap.bundle.min.js" class="astro-vvvwv3sm">
    </script>
    <script>
       
let eliminarModal = document.getElementById('eliminarModal')
eliminarModal.addEventListener('show.bs.modal', function(event) {
  let button = event.relatedTarget
  let id = button.getAttribute('data-bs-id')
  let buttonElimina = eliminarModal.querySelector('.modal-footer #btn-elimina')
  buttonElimina.value = id
})



      function actualizaCantidad(cantidad, id){
        let url='clases/actualizar_carrito.php'
        let formData= new FormData()
        formData.append('action', 'agregar')
        formData.append('id', id)
        formData.append('cantidad', cantidad)

        fetch(url, {
          method:'POST',
          body: formData,
          mode: 'cors'
        }).then(response => response.json())
      .then(data =>{
        if(data.ok){
            
          let divsubtotal = document.getElementById('subtotal_' + id)
          divsubtotal.innerHTML = data.sub

          let total = 0.00
          let list =document.getElementsByName('subtotal[]')

          for(let i = 0; i < list.length; i++){
            total += parseFloat(list[i].innerHTML.replace(/[$,]/g, ''))
          }

          total = new Intl.NumberFormat('en-US', {
            minimumFractionDigits: 2
          }).format(total)
          document.getElementById('total').innerHTML = '<?php echo MONEDA; ?>' + total
        }

      })
      
      }

     function eliminar(){

      let botonElimina = document.getElementById('btn-elimina')
      let id = botonElimina.value
     
     

        let url='clases/actualizar_carrito.php'
        let formData= new FormData()
        formData.append('action', 'eliminar')
        formData.append('id', id)
      

        fetch(url, {
          method:'POST',
          body: formData,
          mode: 'cors'
        }).then(response => response.json())
      .then(data =>{
        if(data.ok){
          location.reload()
            
        }

      })
    
     }

      </script>
  </body>
</html>
