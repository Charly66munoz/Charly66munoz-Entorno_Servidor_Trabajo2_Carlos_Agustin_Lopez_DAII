<?php
session_start(); //iniciamos sesion
require_once __DIR__ .'/../config/db.php';

$db = new DataBaseConexion();
$conexion = $db->getConexion(); //creamos la conexion.

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = $_POST['correo'] ?? '';
    $clave  = $_POST['clave'] ?? '';

    $sql = "SELECT usuario_id, nombres, clave, tipo_usuario 
            FROM usuario 
            WHERE correo = ? AND estado = 1";

    $sentencia = $conexion->prepare($sql);
    $sentencia->bind_param("s", $correo);
    $sentencia->execute();
    $resultado = $sentencia->get_result();

    if ($resultado->num_rows === 1) { //igualamos a uno ya que debe coincidir con un solo usario.
        $usuario = $resultado->fetch_assoc();//convertimos a un arreglo asociativo.

        if (password_verify($clave, $usuario['clave'])) {
            $_SESSION['usuario_id'] = $usuario['usuario_id'];
            $_SESSION['nombre'] = $usuario['nombres'];
            $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];
            

            header("Location: index.php");
            exit;
        }
    }

    $error = "Correo o contraseña incorrectos";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow">
                <div class="card-body">

                    <h3 class="text-center mb-4">Iniciar sesión</h3>

                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Correo</label>
                            <input type="email" name="correo" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="clave" class="form-control" required>
                        </div>

                        <button class="btn btn-primary w-100">Entrar</button>
                    </form>

                    <hr>

                    <div class="text-center">
                        <a href="register.php">¿No tienes cuenta? Regístrate</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>