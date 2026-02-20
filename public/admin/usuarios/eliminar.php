<?php
include_once __DIR__ . "/../../../config/db.php";
require_once __DIR__.'/../../../middleware/adminSecurity.php';
AdminSecurity::darAcceso();

$db = new DataBaseConexion();
$conexion = $db->getConexion();

if (!isset($_GET['id'])) {
    header("Location: listarUsuarios.php");
    exit;
}

$idUser= (int) $_GET['id'];

#Aqui primero elimino los pisos asociado al cliente si es que tiene
$sqlPiso = "DELETE FROM pisos WHERE usuario_id= ?";
$sentencia = $conexion->prepare($sqlPiso);
$sentencia->bind_param("i",$idUser);
$sentencia->execute();


$sqlUser = "SELECT nombres FROM usuario where usuario_id= ?";
$sentencia = $conexion->prepare($sqlUser);
$sentencia->bind_param("i",$idUser);
$sentencia->execute();
$result = $sentencia->get_result();

if ($result->num_rows === 0) {
    $_SESSION['mensaje'] = "Usuario no encontrado";
    header("Location: listar.php");
    exit;
    }
    
$usuario = $result->fetch_assoc();
$nombre = $usuario['nombres'];

$sql = "DELETE FROM usuario  where usuario_id= ?";
$sentencia = $conexion->prepare($sql);
$sentencia->bind_param("i",$idUser);
$sentencia->execute();

$_SESSION['mensaje'] = "El piso fue eliminado correctamente";
header("Location: listar.php");
exit;
?>

