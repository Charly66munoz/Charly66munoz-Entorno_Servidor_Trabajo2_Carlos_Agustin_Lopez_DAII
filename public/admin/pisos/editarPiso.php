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

$sql = "SELECT * FROM pisos WHERE codigo_piso = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$piso = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "
    UPDATE pisos
    SET calle = ?, numero = ?, precio = ?, estado = ?
    WHERE codigo_piso = ?
    ";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param(
        "sidii",
        $_POST['calle'],
        $_POST['numero'],
        $_POST['precio'],
        $_POST['estado'],
        $id
    );
    $stmt->execute();
    $_SESSION['mensaje'] = "El piso fue modificado correctamente";

    header("Location: listarPisos.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar piso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-body">
            <form method="POST">
                <input class="form-control mb-2" name="calle" value="<?= $piso['calle'] ?>" required>
                <input class="form-control mb-2" name="numero" type="number" value="<?= $piso['numero'] ?>" required>
                <input class="form-control mb-2" name="precio" type="number" value="<?= $piso['precio'] ?>" required>
                <select name="estado" class="form-select mb-3">
                    <option value="1" <?= $piso['estado'] ? 'selected' : '' ?>>Activo</option>
                    <option value="0" <?= !$piso['estado'] ? 'selected' : '' ?>>Inactivo</option>
                </select>
                <button class="btn btn-success">Guardar cambios</button>
                <a href="listarPisos.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>