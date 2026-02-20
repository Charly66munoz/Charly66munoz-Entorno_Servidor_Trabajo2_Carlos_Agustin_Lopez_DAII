<?php
session_start();
require_once __DIR__ . "/../../../config/db.php";
require_once __DIR__ . "/../../../middleware/adminSecurity.php";
AdminSecurity::darAcceso();

$db = new DataBaseConexion();
$conexion = $db->getConexion();

if (!isset($_GET['id'])) {
    header("Location: listarPisos.php");
    exit;
}

$id = (int)$_GET['id'];

$sql = "DELETE FROM pisos WHERE codigo_piso = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$_SESSION['mensaje'] = "El piso fue eliminado correctamente";
header("Location: listarPisos.php");
exit;