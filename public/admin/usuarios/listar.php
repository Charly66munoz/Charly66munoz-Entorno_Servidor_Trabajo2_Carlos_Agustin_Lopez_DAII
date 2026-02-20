<?php
session_start();
require_once __DIR__ . "/../../../config/db.php"; #He optado trabajar con DIR ya que es una opcion mas segura a la hora de trabajar con rutas relativas.
require_once __DIR__.'/../../../middleware/adminSecurity.php';
AdminSecurity::darAcceso();






$db = new DataBaseConexion();
$conexion = $db->getConexion();


$sql = "
    SELECT usuario_id, nombres, correo, tipo_usuario, estado
    FROM usuario
    
";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark ">

<div class="container mt-4">

    
    <div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-light">Panel de Administración de usuarios</h2>

        <div class="d-flex align-items-center gap-2">
            <a href="../indexAdmin.php" class="btn btn-outline-light btn-sm">
                Volver atras
            </a>

            <a href="../logout.php" class="btn btn-outline-danger btn-sm">
                Cerrar sesión
            </a>
        </div>
    </div>

    
    <div class="row">
        <?php if (!empty($_SESSION['mensaje'])): ?>
            <div class="alert alert-success text-center">
                <?= $_SESSION['mensaje'] ?>
            </div>
            <?php unset($_SESSION['mensaje']); ?>
        <?php endif; ?>

        <?php if ($resultado && $resultado->num_rows > 0): ?>
            
            <?php while ($usuario = $resultado->fetch_assoc()): ?>
                <?php if ($usuario['tipo_usuario'] !== 'admin'): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Nombre: <?= htmlspecialchars($usuario['nombres']) ?>
                                </h5>

                                <p class="card-text">
                                    Email: <?= htmlspecialchars($usuario['correo']) ?><br>
                                    Tipo de usuario: <?= htmlspecialchars($usuario['tipo_usuario']) ?>
                                </p>
                            </div>

                            
                            <div class="card-footer bg-transparent border-0 text-end">
                                <a href="editarUsuario.php?id=<?= $usuario['usuario_id'] ?>"
                                class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <a href="eliminar.php?id=<?= $usuario['usuario_id'] ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Seguro que quieres eliminar este usuario?')">
                                    Eliminar
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endwhile; ?>
        <?php else: ?>
        
            <div class="col-12">
                <div class="alert alert-info text-center">
                    No hay usuarios disponibles en este momento.
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>


</body>
</html>