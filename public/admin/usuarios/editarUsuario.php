<?php
session_start();
require_once __DIR__ .'/../../../config/db.php';
require_once __DIR__.'/../../../middleware/adminSecurity.php';
AdminSecurity::darAcceso();

$db = new DataBaseConexion();
$conexion = $db->getConexion(); 

$error = "";

if (!isset($_GET['id'])) {
    header("Location: listarUsuarios.php");
    exit;
}

$idUsuario = (int) $_GET['id'];

$sql = "SELECT usuario_id, nombres, correo, estado
            FROM usuario
            WHERE usuario_id = ?";

$sentencia = $conexion->prepare($sql);
$sentencia->bind_param("s", $idUsuario);
$sentencia->execute();

$resultado = $sentencia->get_result();
$usuario = $resultado->fetch_assoc();

if (!$usuario) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $estado = (bool)$_POST['estado'] ?? 1;


    $sentencia = $conexion->prepare($sql);
    $sentencia->bind_param("s", $correo);
    $sentencia->execute();
    if ($sentencia->get_result()->num_rows > 0){
        $error = "El correo ya existe";
    }else{
             
        $sql = "UPDATE usuario
        SET nombres = ?, correo = ?, estado = ?
        WHERE usuario_id = ?";
            
        $sentencia = $conexion->prepare($sql);
        $sentencia->bind_param("ssii", $nombre,$correo,$estado,$idUsuario);
        if ($sentencia->execute()){
            $_SESSION['mensaje'] = "El usuario fue modificado correctamente";
            header("Location: listar.php");
            exit;
        };
    }
    
}
?>   

    
<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Editar usuario</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-dark">

    <div class="container mt-5">
        <div class="card shadow p-4">
            <h4 class="mb-4">Editar usuario</h4>

            <form method="POST">

                    <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input
                        type="text"
                        name="nombre"
                        class="form-control"
                        value="<?= htmlspecialchars($usuario['nombres']) ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Correo</label>
                    <input
                        type="email"
                        name="correo"
                        class="form-control"
                        value="<?= htmlspecialchars($usuario['correo']) ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Activar/Desactivar usario</label>
                    <select name="estado" class="form-select">
                        <option value="0" <?= $usuario['estado']== 0 ? 'selected' : '' ?>>Inactivo</option>
                        <option value="1" <?= $usuario['estado']== 1 ? 'selected' : '' ?>>Activo</option>
                    </select>
                </div>

                <button class="btn btn-success">Guardar cambios</button>
                <a href="listar.php" class="btn btn-secondary">Cancelar</a>

            </form>
        </div>
    </div>

    </body>
</html>