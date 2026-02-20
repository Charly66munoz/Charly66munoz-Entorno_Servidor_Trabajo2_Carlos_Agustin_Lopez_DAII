<?php 
session_start();
include_once __DIR__ ."../../../../config/db.php";
include_once __DIR__ ."../../../../middleware/adminSecurity.php";
AdminSecurity::darAccesoVendedor();

$db = new DataBaseConexion();
$conexion = $db->getConexion();


if (!isset($_SESSION['usuario_id'])) {
    header("Location: /public/login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD']== 'POST'){
    $calle  = $_POST['calle'] ?? '';
    $numero = $_POST['numero'] ?? '';
    $piso   = $_POST['piso'] ?? '';
    $puerta = $_POST['puerta'] ?? '';
    $cp     = $_POST['cp'] ?? '';
    $metros = $_POST['metros'] ?? '';
    $precio = $_POST['precio'] ?? '';
    $imagen = $_POST['imagen'] ?? '';
    $estado = $_POST['estado'] ?? 1;
    $usuario_id = $_SESSION['usuario_id'];
    
    $sql = "INSERT INTO pisos (calle,numero,piso,puerta,cp,metros,precio,imagen,estado,usuario_id)value(?,?,?,?,?,?,?,?,?,?)";
    $sentencia = $conexion->prepare($sql);
    $sentencia->bind_param("siisiiisii", $calle, $numero, $piso, $puerta, $cp, $metros, $precio, $imagen, $estado, $usuario_id);
    $sentencia->execute();

    $_SESSION['mensaje'] = "Piso creado correctamente";
    header("Location: /Lopez_Carlos_Agustin_Practica2/public/index.php");
    exit;
}



?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear piso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-body">

                    <h3 class="text-center mb-4">Nuevo piso</h3>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Calle</label>
                            <input type="text" name="calle" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Número</label>
                            <input type="number" name="numero" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Piso</label>
                            <input type="number" name="piso" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Puerta</label>
                            <input type="text" name="puerta" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Código Postal</label>
                            <input type="number" name="cp" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Metros cuadrados</label>
                            <input type="number" name="metros" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Precio</label>
                            <input type="number" step="0.01" name="precio" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Imagen (URL)</label>
                            <input type="text" name="imagen" class="form-control" required>
                        </div>

                        <input type="hidden" name="estado" value="1">

                        <button class="btn btn-success w-100">
                            Crear piso
                        </button>

                    </form>

                    <hr>

                    <div class="text-center">
                        <a href="../../index.php" class="text-decoration-none">
                            Volver
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>