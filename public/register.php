<?php

require_once __DIR__ .'/../config/db.php';

$db = new DataBaseConexion();
$conexion = $db->getConexion(); //creamos la conexion.

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $roll = $_POST['roll'] ?? 'comprador';
    $clave  = $_POST['clave'] ?? '';
    $clave2  = $_POST['clave1'] ?? '';

    
    
    if ($clave === $clave2){

        $hashedPassword = password_hash($clave, PASSWORD_DEFAULT);

        $estado = true;
        
        $sql = "SELECT *
            FROM usuario 
            WHERE correo = ?";

        $sentencia = $conexion->prepare($sql);
        $sentencia->bind_param("s", $correo);
        $sentencia->execute();
        if ($sentencia->get_result()->num_rows > 0){
            $error = "El correo ya existe";
        }else{
            
            $sql = "INSERT INTO usuario (nombres, correo, clave, tipo_usuario, estado) VALUES (?,?,?,?,?)";
            
            $sentencia = $conexion->prepare($sql);
            $sentencia->bind_param("ssssi", $nombre,$correo,$hashedPassword,$roll,$estado);
            if ($sentencia->execute()){
                
                header("Location: login.php");
                exit;
            };
        }

        

        
        
    }else {
        $error = "Las contraseñas no coinciden";
    }
    
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow">
                <div class="card-body">

                    <h3 class="text-center mb-4">Crear cuenta</h3>

                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nombre completo</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correo electrónico</label>
                            <input type="email" name="correo" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="clave" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Repetir contraseña</label>
                            <input type="password" name="clave1" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipo de usuario</label>
                            <select name="roll" class="form-select">
                                <option value="comprador">Comprador</option>
                                <option value="vendedor">Vendedor</option>
                            </select>
                        </div>

                        <button class="btn btn-success w-100">Registrarse</button>
                    </form>

                    <hr>

                    <div class="text-center">
                        <a href="login.php">Volver al login</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>