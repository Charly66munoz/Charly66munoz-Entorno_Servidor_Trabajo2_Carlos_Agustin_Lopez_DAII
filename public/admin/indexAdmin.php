<?php
require_once __DIR__.'/../../middleware/adminSecurity.php';
AdminSecurity::darAcceso();
?>

<!DOCTYPE html>
<html>
<head lang="es">
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-light">Panel de Administración</h2>

        <div class="d-flex align-items-center gap-2">
            <a href="../index.php" class="btn btn-outline-light btn-sm">
                Volver al sitio
            </a>

            <a href="../logout.php" class="btn btn-outline-danger btn-sm">
                Cerrar sesión
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">Gestión de Usuarios</h5>

                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Usuarios
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="usuarios/listar.php">
                                    Listar usuarios
                                </a>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">Gestión de Pisos</h5>

                    <div class="dropdown">
                        <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Pisos
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="pisos/listarPisos.php">
                                    Listar pisos
                                </a>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>