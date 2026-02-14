<?php
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != "Asesor") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Asesor</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background-color: #f8f9fc;
        }

        .bienvenida-card {
            background: linear-gradient(135deg, #36b9cc, #1cc88a);
            color: white;
            border-radius: 15px;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold">
            <i class="fas fa-user-tie"></i> Panel Asesor
        </span>

        <ul class="navbar-nav ms-4">
            <li class="nav-item">
                <a class="nav-link text-white" href="dashboard_asesor.php?vista=alumnos">
                    <i class="fas fa-users"></i> Mis Alumnos
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="dashboard_asesor.php?vista=reportes">
                    <i class="fas fa-file-alt"></i> Reportes
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="dashboard_asesor.php?vista=seguimiento">
                    <i class="fas fa-chart-line"></i> Seguimiento
                </a>
            </li>
        </ul>

        <a href="cerrar_sesion.php" class="btn btn-light ms-auto">
            <i class="fas fa-sign-out-alt"></i> Cerrar sesión
        </a>
    </div>
</nav>

<!-- CONTENIDO -->
<div class="container mt-5">

<?php

if (isset($_GET['vista'])) {

    switch ($_GET['vista']) {

        case "alumnos":
            include("modulos_asesor/alumnos.php");
            break;

        case "reportes":
            include("modulos_asesor/reportes.php");
            break;

        case "seguimiento":
            include("modulos_asesor/seguimiento.php");
            break;

        default:
            mostrarInicio();
            break;
    }

} else {
    mostrarInicio();
}

function mostrarInicio() {
    echo '
    <div class="card bienvenida-card shadow-lg border-0 p-5 text-center">
        <h1 class="display-5 fw-bold">
            Bienvenido, ' . $_SESSION['nombre'] . '
        </h1>
        <p class="lead mt-3">
            Gestión de alumnos y seguimiento académico
        </p>
        <hr class="bg-light">
        <p><i class="fas fa-calendar-alt"></i> Hoy es ' . date("d/m/Y") . '</p>
    </div>
    ';
}

?>

</div>

</body>
</html>
