<?php
session_start();
require_once(__DIR__ . "/backend/conexion.php");

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != "Administrador") {
    header("Location: login.php");
    exit();
}

/* ESTADÍSTICAS */
$totalUsuarios = $conexion->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
$totalAlumnos = $conexion->query("SELECT COUNT(*) as total FROM usuarios WHERE rol='Alumno'")->fetch_assoc()['total'];
$totalAsesores = $conexion->query("SELECT COUNT(*) as total FROM usuarios WHERE rol='Asesor'")->fetch_assoc()['total'];
$totalReportes = $conexion->query("SELECT COUNT(*) as total FROM reportes")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard Administrador</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body { background-color:#f8f9fc; }

.bienvenida-card {
    background: linear-gradient(135deg,#e74a3b,#c0392b);
    color:white;
    border-radius:15px;
}

.stat-card {
    border-radius:15px;
    transition:0.3s;
}

.stat-card:hover {
    transform:translateY(-5px);
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow">
<div class="container-fluid">
<span class="navbar-brand fw-bold">
<i class="fas fa-user-shield"></i> Panel Administrador
</span>

<a href="cerrar_sesion.php" class="btn btn-light ms-auto">
<i class="fas fa-sign-out-alt"></i> Cerrar sesión
</a>
</div>
</nav>

<div class="container mt-5">

<!-- BIENVENIDA -->
<div class="card bienvenida-card shadow-lg border-0 p-5 text-center mb-5">
<h1 class="fw-bold">Bienvenido, <?php echo $_SESSION['nombre']; ?></h1>
<p class="lead mt-2">Gestión general del sistema</p>
<p><i class="fas fa-calendar-alt"></i> Hoy es <?php echo date("d/m/Y"); ?></p>
</div>

<!-- ESTADÍSTICAS -->
<div class="row g-4">

<div class="col-md-3">
<div class="card stat-card shadow text-center p-4">
<i class="fas fa-users fa-2x text-primary mb-2"></i>
<h4><?php echo $totalUsuarios; ?></h4>
<p>Total Usuarios</p>
</div>
</div>

<div class="col-md-3">
<div class="card stat-card shadow text-center p-4">
<i class="fas fa-user-graduate fa-2x text-success mb-2"></i>
<h4><?php echo $totalAlumnos; ?></h4>
<p>Alumnos</p>
</div>
</div>

<div class="col-md-3">
<div class="card stat-card shadow text-center p-4">
<i class="fas fa-chalkboard-teacher fa-2x text-warning mb-2"></i>
<h4><?php echo $totalAsesores; ?></h4>
<p>Asesores</p>
</div>
</div>

<div class="col-md-3">
<div class="card stat-card shadow text-center p-4">
<i class="fas fa-file-alt fa-2x text-danger mb-2"></i>
<h4><?php echo $totalReportes; ?></h4>
<p>Reportes</p>
</div>
</div>

</div>

<!-- ACCESOS RÁPIDOS -->
<div class="row mt-5 g-4">

<div class="col-md-3">
<a href="dashboard_admin.php?modulo=usuarios" class="text-decoration-none">
<div class="card shadow p-4 text-center">
<h5>👥 Gestionar Usuarios</h5>
</div>
</a>
</div>



<div class="col-md-3">
<a href="dashboard_admin.php?modulo=reportes" class="text-decoration-none">
<div class="card shadow p-4 text-center">
<h5>📄 Ver Reportes</h5>
</div>
</a>
</div>


</div>


</body>
</html>
