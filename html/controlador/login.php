<?php
session_start();
require_once "../modelo/conexion.php";

$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

$sql = "SELECT * FROM usuarios WHERE usuario = ? AND clave = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ss", $usuario, $clave);
$stmt->execute();
$resultado = $stmt->get_result();
?>
<?php
// login.php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
    $clave   = isset($_POST['clave']) ? trim($_POST['clave']) : '';

    // Credenciales de prueba (NO usar así en producción)
    if ($usuario === 'karina' && $clave === '12345') {
        // Guardar datos de sesión si quieres usar la sesión en la página destino
        $_SESSION['usuario'] = $usuario;
        // Redireccionar a otra página
        header('Location: ../AdminLTE-4.0.0-rc4/dist/admin.php');
        //C:\xampp\htdocs\PROYECTO FINAL\html\AdminLTE-4.0.0-rc4\dist\admin.php
        exit;
    } else {
        $error = 'Usuario o clave incorrectos.';
    }
}


if ($resultado->num_rows > 0) {
    $_SESSION['usuario'] = $usuario;
header("Location: ../vista/clientes.php");
exit();
} else {
    header("Location: ../vista/login.php?error=1");
   exit();
}
?>