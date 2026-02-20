<?php 
session_start();
include_once __DIR__ ."../../../../config/db.php";
include_once __DIR__ ."../../../../middleware/adminSecurity.php";
AdminSecurity::darAccesoComprador();

$db = new DataBaseConexion();
$conexion = $db->getConexion();


if (!isset($_SESSION['usuario_id'])) {
    header("Location: /public/login.php");
    exit;
}


if (!isset($_GET['id'])) {
    header("Location: listarUsuarios.php");
    exit;
    }
    
$user = $_SESSION['usuario_id'];
$piso_id = $_GET['id'];

$sqlPrecio = "SELECT precio FROM pisos WHERE codigo_piso = ? AND estado = 1";
$stmt = $conexion->prepare($sqlPrecio);
$stmt->bind_param("i", $piso_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: /public/index.php");
    exit;
}

$piso = $result->fetch_assoc();
$precio = $piso['precio'];

$sqlCompra = "
INSERT INTO comprados (usuario_comprador, Codigo_piso, precio_final)
VALUES (?,?,?)
";
$stmt = $conexion->prepare($sqlCompra);
$stmt->bind_param("iid", $user, $piso_id, $precio);
$stmt->execute();

$sqlUpdate = "UPDATE pisos SET estado = 0 WHERE codigo_piso = ?";
$stmt = $conexion->prepare($sqlUpdate);
$stmt->bind_param("i", $piso_id);
$stmt->execute();

$_SESSION['mensaje'] = "Piso comprado correctamente";
header("Location: /index.php");
exit;
?>