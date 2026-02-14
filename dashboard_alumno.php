<?php
session_start();
require_once(__DIR__ . "/backend/conexion.php");
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$nombre = $_SESSION['nombre'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Alumno</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold">🎓 Panel Alumno</span>

        <div class="d-flex">
            <a href="dashboard_alumno.php?modulo=actividades" class="btn btn-light btn-sm me-2">Actividades</a>
            <a href="dashboard_alumno.php?modulo=perfil" class="btn btn-light btn-sm me-2">Perfil</a>
            <a href="dashboard_alumno.php?modulo=estado" class="btn btn-light btn-sm me-2">Estado</a>
            <a href="dashboard_alumno.php?modulo=practicas" class="btn btn-light btn-sm me-2">Prácticas</a>
            <a href="cerrar_sesion.php" class="btn btn-danger btn-sm">Cerrar sesión</a>
        </div>
    </div>
</nav>

<!-- CONTENIDO -->
<div class="container mt-4">

    <!-- TARJETA BIENVENIDA -->
    <div class="card shadow mb-4 bg-primary text-white">
        <div class="card-body text-center">
            <h2 class="fw-bold">Bienvenido, <?php echo htmlspecialchars($nombre); ?></h2>
            <p class="mb-1">Seguimiento de prácticas y servicio social</p>
            <p class="mb-0">📅 Hoy es <?php echo date("d/m/Y"); ?></p>
        </div>
    </div>

    <!-- CARGA DE MÓDULOS -->
    <?php
    $modulo = $_GET['modulo'] ?? 'actividades';

    $ruta = __DIR__ . "/modulos_alumno/" . $modulo . ".php";

    if (file_exists($ruta)) {
        include($ruta);
    } else {
        echo "<div class='alert alert-danger'>El módulo no existe.</div>";
    }
    ?>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
