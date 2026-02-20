<?php
session_start();
require_once __DIR__ . '/../config/db.php'; #He optado trabajar con DIR ya que es una opcion mas segura a la hora de trabajar con rutas relativas.


$db = new DataBaseConexion();
$conexion = $db->getConexion();


$sql = "SELECT * FROM pisos WHERE estado = '1'";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inmobiliaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark ">

<div class="container mt-4">

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-light">Pisos disponibles</h2>

        <div>
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <span class="me-3">Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></span>
                
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Cerrar sesión</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-primary btn-sm">Login</a>
                <a href="register.php" class="btn btn-primary btn-sm">Registro</a>
            <?php endif; ?>
            <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'admin'): ?>
                <a href="./admin/indexAdmin.php" class="btn btn-success btn-sm">Admin panel</a>
            <?php endif; ?>
            <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'vendedor'): ?>
                <a href="./users/vendedores/crearPiso.php" class="btn btn-outline-success btn-sm">
                    Crear piso
                </a>
            <?php endif; ?>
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

            <?php while ($piso = $resultado->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">

                        <img src="<?= $piso['imagen'] ?? 'https://via.placeholder.com/300x200' ?>"
                             class="card-img-top"
                             alt="Piso">

                        <div class="card-body">
                            <h5 class="card-title">
                                <?= htmlspecialchars($piso['calle']) ?> Nº <?= $piso['numero'] ?>
                            </h5>

                            <p class="card-text">
                                Metros: <?= $piso['metros'] ?> m²<br>
                                Precio: <strong><?= $piso['precio'] ?> €</strong>
                            </p>

                            
                            <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'comprador'): ?>
                                <a href="./users/compradores/compraPiso.php?id=<?= $piso['codigo_piso'] ?>" class="btn btn-success btn-sm">Comprar</a>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

        <?php else: ?>
        
            <div class="col-12">
                <div class="alert alert-info text-center">
                    No hay pisos disponibles en este momento.
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

</body>
</html>