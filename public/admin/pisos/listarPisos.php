<?php
session_start();
require_once __DIR__ . "/../../../config/db.php";
require_once __DIR__ . "/../../../middleware/adminSecurity.php";
AdminSecurity::darAcceso();

$db = new DataBaseConexion();
$conexion = $db->getConexion();

$sql = "
SELECT p.*, u.nombres 
FROM pisos p
LEFT JOIN usuario u ON p.usuario_id = u.usuario_id
";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Pisos admin</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-dark">
        
        <div class="container mt-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-light">Panel de Administración de pisos</h2>
                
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
                <?php if ($resultado && $resultado->num_rows > 0): ?>
                    <?php if (!empty($_SESSION['mensaje'])): ?>
                        <div class="alert alert-success text-center">
                            <?= $_SESSION['mensaje'] ?>
                        </div>
                        <?php unset($_SESSION['mensaje']); ?>
                    <?php endif; ?>
            <?php while ($piso = $resultado->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow h-100">
                        <img src="<?= htmlspecialchars($piso['imagen']) ?>" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">
                                <?= htmlspecialchars($piso['calle']) ?> Nº <?= $piso['numero'] ?>
                            </h5>
                            <p class="card-text">
                                Precio: <?= $piso['precio'] ?> €<br>
                                Estado: <?= $piso['estado'] ? 'Activo' : 'Inactivo' ?><br>
                                Vendedor: <?= htmlspecialchars($piso['nombres'] ?? 'Sin asignar') ?>
                            </p>
                        </div>
                        <div class="card-footer bg-transparent border-0 text-end">
                            <a href="editarPiso.php?id=<?= $piso['codigo_piso'] ?>" class="btn btn-warning btn-sm">Editar</a>
                            <?php if (!$piso['estado']== 0) :?>
                                <a href="eliminarPiso.php?id=<?= $piso['codigo_piso'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('¿Eliminar piso?')">Eliminar</a>
                               
                            <?php endif ?>
                           
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="alert alert-info text-center">No hay pisos</div>
        <?php endif; ?>
    
</div>
</body>
</html>


